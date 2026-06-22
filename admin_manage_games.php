<?php
session_start();
include "includes/db.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$u = $_SESSION['username'];
$u = mysqli_real_escape_string($conn, $u);

$admin_check = mysqli_query($conn, "SELECT role FROM users WHERE username='$u' AND role='admin'");
if (mysqli_num_rows($admin_check) == 0) {
    die("دسترسی غیرمجاز! شما ادمین نیستید.");
}

if (isset($_POST['update_game'])) {
    $game_id = (int) $_POST['game_id'];
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
$genre = mysqli_real_escape_string($conn, trim($_POST['genre']));
$price = (int) $_POST['price'];

   if (!empty($title) && !empty($genre) && $price >= 0) {

    $update_query = "
        UPDATE games
        SET title='$title',
            genre='$genre',
            price='$price'
        WHERE id=$game_id
    ";
        if (mysqli_query($conn, $update_query)) {
            header("Location: admin_manage_games.php?msg=updated");
            exit();
        } else {
            $error_msg = "خطا در ویرایش بازی!";
        }
    } else {
        $error_msg = "نام بازی و ژانر نباید خالی باشند.";
    }
}

if (isset($_GET['delete_id'])) {
    $id_to_delete = (int) $_GET['delete_id'];

    $get_img = mysqli_query($conn, "SELECT image FROM games WHERE id = $id_to_delete");
    $img_data = mysqli_fetch_assoc($get_img);

    $delete_query = "DELETE FROM games WHERE id = $id_to_delete";
    if (mysqli_query($conn, $delete_query)) {
        header("Location: admin_manage_games.php?msg=deleted");
        exit();
    }
}

$games = mysqli_query($conn, "SELECT * FROM games ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت بازی‌ها | پنل ادمین</title>
    <link rel="stylesheet" href="css/admin_manage.css">
</head>
<body>

<div class="admin-container">
    <header class="admin-header">
        <h1>مدیریت <span>بازی‌ها</span></h1>
        <a href="index.php" class="back-btn">برگشت به سایت</a>
    </header>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated') { ?>
        <div class="success-msg">اطلاعات بازی با موفقیت ویرایش شد.</div>
    <?php } ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') { ?>
        <div class="success-msg">بازی با موفقیت حذف شد.</div>
    <?php } ?>

    <?php if (!empty($error_msg)) { ?>
        <div class="error-msg"><?php echo $error_msg; ?></div>
    <?php } ?>

    <div class="manage-list">
        <!-- هدر لیست -->
        <div class="manage-item header-row" style="background: transparent; border: none; font-size: 13px; color: var(--text-dim); animation: none; opacity: 1;">
            <div>تصویر</div>
            <div>نام بازی</div>
            <div>ژانر</div>
            <div>قیمت</div>
            <div>عملیات</div>
        </div>

        <?php while($game = mysqli_fetch_assoc($games)) { ?>
            <form method="POST" class="manage-item">
                <input type="hidden" name="game_id" value="<?php echo $game['id']; ?>">

                <img src="images/<?php echo htmlspecialchars($game['image']); ?>" alt="game-image">

                <div class="edit-field">
                    <input type="text" name="title" value="<?php echo htmlspecialchars($game['title']); ?>" required>
                </div>

                <div class="edit-field">
                    <input type="text" name="genre" value="<?php echo htmlspecialchars($game['genre']); ?>" required>
                </div>

<div class="edit-field">
    <input
        type="number"
        name="price"
        value="<?php echo $game['price']; ?>"
        min="0"
        required
    >
</div>
                <div class="action-buttons">
                    <button type="submit" name="update_game" class="btn-edit">ذخیره</button>
                    <a href="admin_manage_games.php?delete_id=<?php echo $game['id']; ?>" 
                       class="btn-delete" 
                       onclick="return confirm('آیا از حذف این بازی مطمئن هستید؟')">حذف</a>
                </div>
            </form>
        <?php } ?>
    </div>
</div>

</body>
</html>
