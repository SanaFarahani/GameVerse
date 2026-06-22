<?php
session_start();


$conn = new mysqli("localhost", "root", "", "gamestore");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$gameId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($gameId <= 0) {
    die("آی دی بازی نامعتبر است");
}

$stmt = $conn->prepare("SELECT * FROM games WHERE id = ?");
$stmt->bind_param("i", $gameId);
$stmt->execute();
$gameRes = $stmt->get_result();

if ($gameRes->num_rows === 0) {
    die("این بازی پیدا نشد");
}

$game = $gameRes->fetch_assoc();
$stmt->close();

$commentError = "";
$commentSuccess = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_comment"])) {
    if (!isset($_SESSION["user_id"])) {
        $commentError = "برای ثبت نظر باید وارد حساب بشی";
    } else {
                $userId = intval($_SESSION["user_id"]);
        $text = isset($_POST["comment_text"]) ? trim($_POST["comment_text"]) : "";

        if (mb_strlen($text) < 3) {
            $commentError = "متن نظر خیلی کوتاهه";
        } else {
            $ins = $conn->prepare("INSERT INTO comments (game_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
            $ins->bind_param("iis", $gameId, $userId, $text);

            if ($ins->execute()) {
                $commentSuccess = "نظرت ثبت شد";
            } else {
                $commentError = "ثبت نظر انجام نشد";
            }
            $ins->close();
        }
    }
}

$commentsSql = "
    SELECT c.comment, c.created_at, u.username, u.profile_image
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.game_id = ?
    ORDER BY c.created_at DESC
";
$cstmt = $conn->prepare($commentsSql);
$cstmt->bind_param("i", $gameId);
$cstmt->execute();
$commentsRes = $cstmt->get_result();

$screenshots = [];
for ($i = 1; $i <= 3; $i++) {
    $key = "screenshot" . $i;
    if (!empty($game[$key])) {
        $screenshots[] = "screenshots/" . $game[$key];
    }
}

$posterPath  = !empty($game["image"])   ? "images/" . $game["image"] : "";
$trailerPath = !empty($game["trailer"]) ? "videos/" . $game["trailer"] : "";
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($game["title"] ?? "جزئیات بازی"); ?></title>
    <link rel="stylesheet" href="css/game.css" />
</head>

<body>

<div class="page">
    <div class="container">
<a href="index.php" class="btn-back">
    <span>←</span> بازگشت به فروشگاه
</a>


        <div class="top-grid">

<aside class="poster-card">

    <?php if ($posterPath): ?>
        <img class="poster" src="<?php echo htmlspecialchars($posterPath); ?>" alt="poster">
    <?php else: ?>
        <div class="poster placeholder">پوستر موجود نیست</div>
    <?php endif; ?>
    
    ...


                <div class="meta">
                    <h1 class="title"><?php echo htmlspecialchars($game["title"]); ?></h1>
                    <div class="chips">
                        <span class="chip">ژانر <?php echo htmlspecialchars($game["genre"] ?? "-"); ?></span>
                        <span class="chip">قیمت <?php echo htmlspecialchars($game["price"] ?? "-"); ?> تومان</span>
                    </div>

                   <div class="actions">
    <form method="post" action="cart.php" style="display:inline;">
        <input type="hidden" name="game_id" value="<?php echo (int)$gameId; ?>">
        <button class="btn primary" type="submit">خرید</button>
    </form>

 <form method="post" action="favorites.php" style="display:inline;">
        <input type="hidden" name="game_id" value="<?php echo (int)$gameId; ?>">
        <button class="btn ghost" type="submit" name="add_fav">علاقه مندی</button>
    </form></div>

            </aside>

            <section class="media-card">

                <div class="media-main" id="mainMedia">
                    <?php if ($trailerPath): ?>
                        <video id="mainVideo" controls preload="metadata">
                            <source src="<?php echo htmlspecialchars($trailerPath); ?>" type="video/mp4">
                            مرورگر شما از ویدیو پشتیبانی نمی‌کند
                        </video>
                    <?php else: ?>
                        <div class="media-placeholder">تریلر موجود نیست</div>
                    <?php endif; ?>
                </div>

                <?php if (count($screenshots) > 0): ?>
                    <div class="gallery">
                        <?php foreach ($screenshots as $src): ?>
                            <img src="<?php echo htmlspecialchars($src); ?>" alt="screenshot"
                                 onclick="showImage('<?php echo htmlspecialchars($src); ?>')">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

            </section>
        </div>

        <section class="description-card">
            <h2>معرفی بازی</h2>
            <p>
                <?php echo nl2br(htmlspecialchars($game["description"] ?? "توضیحاتی برای این بازی ثبت نشده")); ?>
            </p>
        </section>

        <section class="comments-card">
            <h2>نظرات کاربران</h2>

            <?php if ($commentError): ?>
                <div class="alert error"><?php echo htmlspecialchars($commentError); ?></div>
            <?php endif; ?>

            <?php if ($commentSuccess): ?>
                <div class="alert success"><?php echo htmlspecialchars($commentSuccess); ?></div>
            <?php endif; ?>

            <div class="comments-list">
                <?php if ($commentsRes->num_rows === 0): ?>
                    <div class="empty">هنوز کسی نظری نداده</div>
                <?php else: ?>
                    <?php while($row = $commentsRes->fetch_assoc()): ?>
                        <div class="comment">
                            <div class="avatar">
    <?php
    $img = $row["profile_image"] ?? "";

    if (!empty($img)) {
        echo "<img src='profile_images/" . htmlspecialchars($img) . "' alt='avatar'>";
    } else {
        echo "<div class='avatar-fallback'>U</div>";
    }
    ?>
</div>

                            <div class="comment-body">
                                <div class="comment-head">
                                    <span class="username"><?php echo htmlspecialchars($row["username"]); ?></span>
                                    <span class="date"><?php echo htmlspecialchars($row["created_at"]); ?></span>
                                </div>
                                <div class="comment-text">
                                    <?php 
                                    echo nl2br(htmlspecialchars($row["comment"])); 
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>

            <div class="add-comment">
                <h3>نظر خودت رو بنویس</h3>

			<?php if (!isset($_SESSION["username"])): ?>
                    <div class="hint">
                        برای ثبت نظر باید وارد حساب بشی
                        <a href="login.php">ورود</a>
                    </div>
                <?php else: ?>
                    <form method="post">
                        <textarea name="comment_text" placeholder="نظرت رو بنویس" required></textarea>
                        <button class="btn primary" type="submit" name="add_comment">ثبت نظر</button>
                    </form>
                <?php endif; ?>
            </div>

        </section>

    </div>
		
</div>

<script>
function showImage(src){
    const main = document.getElementById("mainMedia");
    main.innerHTML = "<img class='main-image' src='"+src+"' alt='main image'>";
}
</script>

</body>
</html>
