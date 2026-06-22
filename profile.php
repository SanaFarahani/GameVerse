<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

if(isset($_POST['upload'])){

    $image = $_FILES['profile_image']['name'];
    $tmp = $_FILES['profile_image']['tmp_name'];

    $path = "profile_images/".$image;

    move_uploaded_file($tmp,$path);

    mysqli_query($conn,"UPDATE users SET profile_image='$image' WHERE username='$username'");
}

$query = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn,$query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="fa">
<head>
<meta charset="UTF-8">
<title>پروفایل کاربر</title>
<link rel="stylesheet" href="css/profile.css">
</head>
<body style="direction: rtl">

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <div class="profile-avatar">
                <?php if($user['profile_image']){ ?>
                    <img src="profile_images/<?php echo $user['profile_image']; ?>" alt="Avatar">
                <?php } else { ?>
                    <img src="profile_images/default.png" alt="Default Avatar">
                <?php } ?>
                <div class="avatar-glow"></div>
            </div>
            <h2><?php echo $user['username']; ?></h2>
            <span class="user-badge">کاربر ویژه</span>
        </div>

        <form method="post" enctype="multipart/form-data" class="upload-section">
            <label for="file-upload" class="custom-file-upload">
                تغییر تصویر پروفایل
            </label>
            <input id="file-upload" type="file" name="profile_image" onchange="this.form.submit()"/>
            <input type="hidden" name="upload" value="1">
        </form>

        <div class="profile-details">
            <div class="info-row">
                <span class="label">نام کاربری</span>
                <span class="value"><?php echo $user['username']; ?></span>
            </div>
            <div class="info-row">
                <span class="label">ایمیل</span>
                <span class="value"><?php echo $user['email']; ?></span>
            </div>
        </div>

        <div class="profile-footer">
            <a href="index.php" class="btn-secondary">بازگشت به فروشگاه</a>
            <a href="logout.php" class="btn-danger">خروج از حساب</a>
        </div>
    </div>
</div>


</body>
</html>
