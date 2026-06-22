<?php
session_start();
include "includes/db.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$query = "SELECT role FROM users WHERE username='$username' LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user['role'] != 'admin') {
    echo "شما دسترسی به این صفحه ندارید.";
    exit();
}

$msg = "";

if (isset($_POST['submit'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $genre = mysqli_real_escape_string($conn, $_POST['genre']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    function uploadFile($file, $folder) {
        if (isset($file) && $file['error'] === 0) {
            $fileName = time() . "_" . basename($file['name']);
            $targetPath = $folder . "/" . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                return $fileName;
            }
        }
        return "";
    }

    $imageName = uploadFile($_FILES['image'], "images");

    $trailerName = uploadFile($_FILES['trailer'], "videos");

    $screenshot1 = uploadFile($_FILES['screenshot1'], "screenshots");
    $screenshot2 = uploadFile($_FILES['screenshot2'], "screenshots");
    $screenshot3 = uploadFile($_FILES['screenshot3'], "screenshots");

    $insert = "INSERT INTO games 
        (title, genre, price, description, image, trailer, screenshot1, screenshot2, screenshot3)
        VALUES 
        ('$title', '$genre', '$price', '$description', '$imageName', '$trailerName', '$screenshot1', '$screenshot2', '$screenshot3')";

    if (mysqli_query($conn, $insert)) {
        $msg = "بازی با موفقیت اضافه شد";
    } else {
        $msg = "خطا در ثبت بازی: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>افزودن بازی</title>
<link rel="stylesheet" href="css/admin_add_game.css">
</head>

<body>

<div class="container">

<h2>افزودن بازی جدید</h2>

<?php if ($msg != "") echo "<p>$msg</p>"; ?>

<form method="post" enctype="multipart/form-data">

<label>نام بازی:</label>
<input type="text" name="title" required>

<label>ژانر:</label>
<input type="text" name="genre" required>

<label>قیمت:</label>
<input type="number" name="price" required>

<label>توضیحات:</label>
<textarea name="description" rows="5"></textarea>

<label>تصویر بازی:</label>
<input type="file" name="image" required>
<label>تریلر بازی (MP4):</label>
<input type="file" name="trailer" accept="video/mp4">

<label>اسکرین‌شات ۱:</label>
<input type="file" name="screenshot1">

<label>اسکرین‌شات ۲:</label>
<input type="file" name="screenshot2">

<label>اسکرین‌شات ۳:</label>
<input type="file" name="screenshot3">

<br><br>
<input type="submit" name="submit" value="افزودن بازی">
<a href="index.php" class="btn-home-back">بازگشت به صفحه اصلی</a>

</form>

</div>

</body>
</html>
