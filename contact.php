<?php
session_start();
include "includes/db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_SESSION['user_id'])) {
        $error = "برای ارسال پیام باید وارد حساب کاربری شوید.";
    } else {

        $message = trim($_POST["message"]);

        if (!empty($message)) {

$subject = $_POST['subject'];


            $stmt = $conn->prepare("INSERT INTO tickets (user_id, subject) VALUES (?, ?)");
            $stmt->bind_param("is", $_SESSION['user_id'], $subject);
            $stmt->execute();

            $ticket_id = $stmt->insert_id;
            $stmt->close();

            $stmt2 = $conn->prepare("INSERT INTO ticket_messages (ticket_id, sender, message) VALUES (?, 'user', ?)");
            $stmt2->bind_param("is", $ticket_id, $message);

            if ($stmt2->execute()) {

                header("Location: view_ticket.php?id=" . $ticket_id);
                exit();

            } else {
                $error = "خطا در ارسال پیام!";
            }

            $stmt2->close();

        } else {
            $error = "لطفاً پیام خود را بنویسید.";
        }
    }
}
?>




<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تماس با ما | GameVerse</title>
    <link rel="stylesheet" href="css/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">GAME<span>VERSE</span></div>
    <ul class="nav-links">
        <li><a href="index.php">صفحه اصلی</a></li>
        <li><a href="about.php">درباره ما</a></li>
    </ul>
</nav>

<section class="contact-hero">
    <h1>ارتباط با <span>GameVerse</span></h1>
    <p>سوالی دارید؟ تیم پشتیبانی ما ۲۴ ساعته در دنیای گیمرها بیدار است!</p>
</section>

<div class="main-container">
    <section class="contact-grid">
        
        <div class="contact-info">
            <div class="info-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h3>آدرس مرکز عملیات</h3>
                    <p>تهران، پونک، مجتمع تجاری بوستان، واحد ۷۴۲</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h3>شماره مستقیم</h3>
                    <p>۰۲۱-۴۴۵۵۶۶۷۷</p>
                    <p>۰۹۱۲-۳۴۵۶۷۸۹</p>
                </div>
            </div>

            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h3>پشتیبانی ایمیلی</h3>
                    <p>Support@GameVerse.com</p>
                </div>
            </div>

            <div class="social-box">
                <h3>شبکه‌های اجتماعی</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-telegram"></i></a>
                    <a href="#"><i class="fab fa-discord"></i></a>
                </div>
            </div>
        </div>


        <div class="contact-card">
            <?php if($success): ?>
                <div class="success-msg"><?php echo $success; ?></div>
            <?php endif; ?>

            <?php if($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" class="contact-form">
                <div class="input-group">
                    <input type="text" name="name" required>
                    <label>نام و نام خانوادگی</label>
                </div>

                <div class="input-group">
                    <input type="email" name="email" required dir="ltr">
                    <label>پست الکترونیک</label>
                </div>
<div class="input-group">
    <select name="subject" required onchange="this.setAttribute('value', this.value);" value="">
        <option value="" disabled selected hidden></option>
        <option value="مشکل پرداخت">مشکل پرداخت</option>
        <option value="گزارش باگ">گزارش باگ</option>
        <option value="سوال درباره بازی">سوال درباره بازی</option>
        <option value="سایر موارد">سایر موارد</option>
    </select>
    <label>موضوع تیکت</label>
</div>


                <div class="input-group">
                    <textarea name="message" required></textarea>
                    <label>پیام یا سوال شما...</label>
                </div>

                <button type="submit" class="send-btn">
                    <span>ارسال پیام</span>
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

    </section>
</div>

</body>
</html>
