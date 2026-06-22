<?php
session_start();
include "includes/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تیکت های من | GameVerse</title>
<link rel="stylesheet" href="css/my_tickets.css">
</head>

<body>

<header class="navbar">
    <div class="logo">GAME<span>VERSE</span></div>
    <ul class="nav-links">
        <li><a href="index.php">صفحه اصلی</a></li>
        <li><a href="contact.php">پشتیبانی</a></li>
    </ul>
</header>

<main class="page">
    <section class="hero">
        <h1>تیکت‌های من <span>GameVerse</span></h1>
        <p>در اینجا می‌توانید وضعیت و پیام‌های تیکت‌های پشتیبانی را مشاهده کنید.</p>

        <div class="chips">
            <div class="chip">
                <span class="dot"></span>
                تعداد تیکت‌ها: <b><?php echo $result->num_rows; ?></b>
            </div>
        </div>
    </section>

    <section class="card">
        <div class="card-head">
            <h2>لیست تیکت‌ها</h2>
            <a class="btn" href="contact.php">ساخت تیکت جدید</a>
        </div>

        <div class="table-wrap">
            <table class="tickets">
                <thead>
                    <tr>
                        <th>شماره</th>
                        <th>موضوع</th>
                        <th>تاریخ</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr class="row-anim">
                        <td class="mono">#<?php echo $row['id']; ?></td>
                        <td>
                            <span class="subject"><?php echo htmlspecialchars($row['subject']); ?></span>
                        </td>
                        <td class="dim"><?php echo $row['created_at']; ?></td>
                        <td>
                            <a class="view" href="view_ticket.php?id=<?php echo $row['id']; ?>">مشاهده</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>

</html>
