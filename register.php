<?php

include "includes/db.php";

$msg = "";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($username !== "" && $email !== "" && $password !== "") {
        $query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            $msg = "ثبت نام با موفقیت انجام شد";
        } else {
            $msg = "خطا در ثبت نام، دوباره تلاش کنید";
        }
    } else {
        $msg = "لطفا همه فیلدها را پر کنید";
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت نام</title>
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>

<div class="auth-wrapper">

    <div class="auth-box">

        <h2>ثبت نام کاربر</h2>

        <?php if($msg != ""): ?>
            <p class="msg"><?= $msg ?></p>
        <?php endif; ?>

        <form method="post">

            <label>نام کاربری</label>
            <input type="text" name="username" required>

            <label>ایمیل</label>
            <input type="email" name="email" required>

            <label>رمز عبور</label>
            <input type="password" name="password" required>

            <button type="submit" name="submit">ساخت حساب</button>



			    <a href="index.php" class="back-btn">بازگشت به صفحه اصلی</a>
<div class="auth-footer">
    <span>قبلاً عضو شده‌اید؟</span>
    <a href="login.php" class="login-link">وارد شوید</a>
</div>

        </form>

    </div>

</div>

</body>
</html>
