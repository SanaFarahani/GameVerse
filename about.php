<?php
session_start();
include "includes/db.php";


$count_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM games");
$count_data  = mysqli_fetch_assoc($count_query);
$total_games = $count_data['total'];
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>درباره ما | GameVerse</title>
    <link rel="stylesheet" href="css/about.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700;800&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
<div class="logo">Game<span>Verse</span></div>

    <ul class="nav-links">
        <li><a href="index.php">صفحه اصلی</a></li>
    </ul>
</nav>

<main class="about-container">
    <section class="about-hero">
        <h1 class="about-title">درباره <span>GameVerse</span></h1>
        <p class="about-subtitle">
            GameVerse یک فروشگاه مدرن برای علاقه‌مندان به بازی است؛
            جایی برای پیدا کردن بازی‌های جدید، تجربه خرید ساده و لذت بردن از فضای گیمینگ.
        </p>

        <div class="about-cta">
            <a href="index.php#shop" class="about-btn primary">مشاهده بازی‌ها</a>
            <a href="contact.php" class="about-btn secondary">تماس با ما</a>
        </div>
    </section>

    <section class="about-section">
        <h2>چرا GameVerse؟</h2>
        <p>
            ما تلاش می‌کنیم یک تجربه سریع، ساده و جذاب برای خرید بازی فراهم کنیم.
            طراحی سایت، انتخاب بازی‌ها و مسیر خرید همگی با تمرکز بر راحتی کاربر انجام شده‌اند.
        </p>
    </section>

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-number">
                <?php echo $total_games; ?>+
            </div>
            <div class="stat-label">بازی موجود</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">24/7</div>
            <div class="stat-label">پشتیبانی</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">100%</div>
            <div class="stat-label">تجربه گیمینگ</div>
        </div>
    </section>
</main>

</body>
</html>
