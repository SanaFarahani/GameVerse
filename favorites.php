<?php
session_start();


$conn = new mysqli("localhost", "root", "", "gamestore");
if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

if (!isset($_SESSION["user_id"])) {
    $_SESSION['redirect_after_login'] = 'favorites';
    echo "<script>alert('برای استفاده از علاقه‌مندی‌ها باید وارد حساب بشی'); window.location='login.php';</script>";
    exit;
}

$userId = (int)$_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_fav"])) {
    $gameId = isset($_POST["game_id"]) ? (int)$_POST["game_id"] : 0;

    if ($gameId > 0) {
        $check = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND game_id = ?");
        $check->bind_param("ii", $userId, $gameId);
        $check->execute();
        $res = $check->get_result();

        if ($res->num_rows === 0) {
            $ins = $conn->prepare("INSERT INTO favorites (user_id, game_id) VALUES (?, ?)");
            $ins->bind_param("ii", $userId, $gameId);
            $ins->execute();
            $ins->close();

            $message = "با موفقیت به لیست علاقه‌مندی‌های شما اضافه شد";
        } else {
            $message = "این بازی قبلاً در لیست علاقه‌مندی‌های شما بوده";
        }
        $check->close();
    } else {
        $message = "بازی نامعتبر است";
    }
} else {
    $message = "";
}

if (isset($_GET['remove']) && (int)$_GET['remove'] > 0) {
    $gameIdToRemove = (int)$_GET['remove'];
    $del = $conn->prepare("DELETE FROM favorites WHERE user_id = ? AND game_id = ?");
    $del->bind_param("ii", $userId, $gameIdToRemove);
    $del->execute();
    $del->close();
    $message = "از علاقه‌مندی‌ها حذف شد";
}

$sql = "
    SELECT g.id, g.title, g.image
    FROM favorites f
    JOIN games g ON f.game_id = g.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$favRes = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لیست علاقه‌مندی‌ها</title>
    <link rel="stylesheet" href="css/favorites.css">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
	</head>

<body>

<div class="fav-page">
    <div class="fav-glow-layer"></div>

    <?php if (!empty($message)): ?>
        <div class="fav-message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="fav-content">
        <div class="fav-topbar">
            <div>
                <h1 class="fav-title">لیست علاقه‌مندی‌های شما</h1>
                <p class="fav-subtitle">
                    بازی‌هایی که دوست داشتی اینجا ذخیره شدن؛ هر وقت خواستی سریع برگرد، ببین، یا از لیست حذفشون کن.
                </p>
            </div>

            <a href="index.php" class="fav-back">بازگشت به صفحه اصلی</a>
        </div>

        <?php if ($favRes->num_rows === 0): ?>
            <div class="fav-empty">
                <div class="fav-empty-icon">♡</div>
                <h3>هنوز چیزی اینجا نیست</h3>
                <p>هنوز هیچ بازی‌ای به لیست علاقه‌مندی‌ها اضافه نکرده‌ای. برو داخل فروشگاه و بازی‌های محبوبت را ذخیره کن.</p>
                <a href="index.php" class="fav-back fav-empty-cta">برو فروشگاه</a>
            </div>
        <?php else: ?>
            <div class="fav-grid">
                <?php $i = 0; while($row = $favRes->fetch_assoc()): $i++; ?>
                    <div class="fav-card" style="animation-delay: <?php echo $i * 0.06; ?>s;">
                        <div class="fav-hover-overlay"></div>

                        <div class="fav-image-wrapper">
                            <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>">
                            <div class="fav-image-glow"></div>
                        </div>

                        <div class="fav-badge"><span>❤</span> ذخیره شده</div>

                        <div class="fav-info">
                            <h3 class="fav-title-text"><?php echo htmlspecialchars($row['title']); ?></h3>

                            <div class="fav-actions">
                                <a class="fav-link" href="game.php?id=<?php echo (int)$row['id']; ?>">مشاهده بازی</a>
                                <a class="fav-remove" href="favorites.php?remove=<?php echo (int)$row['id']; ?>" onclick="return confirm('حذف از علاقه‌مندی‌ها؟');">حذف</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>