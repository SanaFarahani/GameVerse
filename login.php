<?php
session_start();
include "includes/db.php";

if (isset($_POST['submit'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) === 1) {

        $user = mysqli_fetch_assoc($result);

        if ($password === $user['password']) {

    $_SESSION['username'] = $user['username'];
    $_SESSION['user_id'] = $user['id'];   
			$_SESSION['role'] = $user['role'];


    if ($user['role'] == 'admin') {
        header("Location: index.php");
    } else {
        header("Location: index.php");
    }

    exit();
}
 else {
            $error = "رمز عبور اشتباه است";
        }

    } else {
        $error = "کاربری با این نام وجود ندارد";
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
<meta charset="UTF-8">
<title>ورود کاربر</title>
<link rel="stylesheet" href="css/login.css">
</head>

<body>

<div class="container">

<h2>فرم ورود</h2>

<?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post" action="">

<label>نام کاربری:</label>
<input type="text" name="username" required>

<label>رمز عبور:</label>
<input type="password" name="password" required>

<input type="submit" name="submit" value="ورود">
    <a href="index.php" class="back-btn">بازگشت به صفحه اصلی</a>
	<div class="auth-footer">
    <span>حساب کاربری ندارید ؟</span>
    <a href="register.php" class="login-link">ثبت نام</a>
</div>


</form>

</div>

</body>

</html>
