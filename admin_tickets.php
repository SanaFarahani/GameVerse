<?php
session_start();
include "includes/db.php";


if (!isset($_SESSION['username'])) {
    die("ابتدا وارد شوید");
}

$u = mysqli_real_escape_string($conn, $_SESSION['username']);

$res = mysqli_query($conn, "SELECT role FROM users WHERE username='$u' AND role='admin'");

if (mysqli_num_rows($res) == 0) {
    die("دسترسی فقط برای ادمین است");
}

$query = "
SELECT tickets.*, users.username
FROM tickets
JOIN users ON tickets.user_id = users.id
ORDER BY tickets.created_at DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>مدیریت تیکت ها</title>

<style>
:root {
    --bg-color: #05070a;
    --card-bg: rgba(255, 255, 255, 0.05);
    --primary-grad: linear-gradient(135deg, #4f46e5, #ec4899);
    --accent-purple: #8b5cf6;
    --text-main: #f8fafc;
    --text-dim: #94a3b8;
    --danger: #f97373;
    --success: #4ade80;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

body {
    background-color: var(--bg-color);
    color: var(--text-main);
    overflow-x: hidden;
    line-height: 1.6;
}

body::before,
body::after {
    content:"";
    position:fixed;
    width:600px;
    height:600px;
    filter:blur(120px);
    z-index:-1;
}
body::before{
    top:-200px;
    left:-200px;
    background:radial-gradient(circle,rgba(79,70,229,0.25),transparent 70%);
}
body::after{
    bottom:-200px;
    right:-200px;
    background:radial-gradient(circle,rgba(236,72,153,0.25),transparent 70%);
}

.admin-header {
    position: sticky;
    top: 0;
    z-index: 10;
    padding: 18px 8%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(5,7,10,0.92);
    backdrop-filter: blur(14px);
    border-bottom: 1px solid rgba(148,163,184,0.2);
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
    animation: slideDown .6s ease;
}

.admin-logo {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: 1.5px;
    cursor:pointer;
    transition:.4s;
}
.admin-logo span {
    background: var(--primary-grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.admin-logo:hover{
    text-shadow:0 0 15px rgba(236,72,153,0.7);
}

.admin-actions {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 14px;
    color: var(--text-dim);
}

.admin-badge {
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(148,163,184,0.12);
    border:1px solid rgba(148,163,184,0.4);
    display:flex;
    align-items:center;
    gap:8px;
}
.admin-badge span{
    width:8px;
    height:8px;
    border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 10px rgba(34,197,94,0.8);
}

.logout-btn {
    padding: 8px 18px;
    border-radius: 12px;
    background: var(--primary-grad);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: .3s;
    box-shadow: 0 0 15px rgba(79,70,229,0.4);
}
.logout-btn:hover{
    box-shadow: 0 0 25px rgba(236,72,153,0.6);
    transform: translateY(-2px);
}


.page-wrapper {
    padding: 40px 8% 60px;
    min-height: 100vh;
}

.page-title {
    font-size: 26px;
    margin-bottom: 10px;
    animation: fadeIn .8s ease;
}
.page-subtitle {
    font-size: 14px;
    color: var(--text-dim);
    margin-bottom: 25px;
}

.tickets-card {
    background: var(--card-bg);
    border-radius: 20px;
    padding: 24px 24px 10px;
    border: 1px solid rgba(148,163,184,0.25);
    box-shadow: 0 18px 45px rgba(0,0,0,0.65);
    backdrop-filter: blur(18px);
    animation: slideUp .7s ease-out;
    position:relative;
    overflow:hidden;
}
.tickets-card::before{
    content:"";
    position:absolute;
    inset:0;
    border-radius:inherit;
    border:1px solid transparent;
    background:linear-gradient(135deg,rgba(79,70,229,0.35),rgba(236,72,153,0.35));
    mix-blend-mode:soft-light;
    opacity:0;
    transition:.4s;
    pointer-events:none;
}
.tickets-card:hover::before{
    opacity:0.5;
}

.card-header {
    display:flex;
    align-items:center;
    justify-content:center;
    margin-bottom:18px;
}

.stats-chip {
    font-size: 13px;
    color: var(--text-dim);
}
.stats-chip span {
    color: #4ade80;
}


.tickets-table-wrapper{
    overflow-x:auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

thead {
    background: radial-gradient(circle at top left, rgba(79,70,229,0.5), transparent),
                radial-gradient(circle at top right, rgba(236,72,153,0.4), transparent);
}

th, td {
    padding: 12px 10px;
    text-align: center;
    font-size: 13px;
}

th {
    color: var(--text-dim);
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 11px;
    border-bottom: 1px solid rgba(148,163,184,0.35);
}

tbody tr {
    transition: all .3s ease;
    border-bottom: 1px solid rgba(15,23,42,0.9);
}

tbody tr:nth-child(even){
    background: rgba(15,23,42,0.7);
}
tbody tr:nth-child(odd){
    background: rgba(15,23,42,0.4);
}

tbody tr:hover {
    background: rgba(30,64,175,0.65);
    transform: translateY(-2px);
    box-shadow:0 10px 25px rgba(30,64,175,0.6);
}

td:nth-child(1) { 
    font-weight:600;
    color:#e5e7eb;
}
td:nth-child(2) { 
    color:#e0f2fe;
}
td:nth-child(3) { 
    text-align:right;
    padding-inline:16px;
}
td:nth-child(4) { 
    color:var(--text-dim);
    font-size:12px;
}

.view-link {
    position: relative;
    display: inline-flex;
    align-items:center;
    gap:6px;
    padding:7px 14px;
    border-radius:999px;
    font-size:12px;
    text-decoration:none;
    color:#e5e7eb;
    background:rgba(15,23,42,0.95);
    border:1px solid rgba(129,140,248,0.7);
    overflow:hidden;
    transition:.35s;
}
.view-link span.icon{
    font-size:14px;
}
.view-link::before{
    content:"";
    position:absolute;
    top:0;
    left:-30%;
    width:30%;
    height:100%;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,0.4),transparent);
    transform:skewX(-20deg);
    opacity:0;
}
.view-link:hover::before{
    animation: shine 0.9s linear;
    opacity:1;
}
.view-link:hover {
    background: var(--primary-grad);
    border-color: transparent;
    box-shadow:0 12px 30px rgba(129,140,248,0.6);
    transform: translateY(-2px) scale(1.02);
}

.table-footer {
    margin-top: 10px;
    font-size: 12px;
    color: var(--text-dim);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

@keyframes fadeIn {
    from { opacity: 0; transform:translateY(8px); }
    to { opacity: 1; transform:translateY(0); }
}
@keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
@keyframes shine{
    from{ transform:translateX(-100%) skewX(-20deg); }
    to{ transform:translateX(300%) skewX(-20deg); }
}

::-webkit-scrollbar{
    width:8px;
    height:8px;
}
::-webkit-scrollbar-track{
    background:#020617;
}
::-webkit-scrollbar-thumb{
    background:linear-gradient(#4f46e5,#ec4899);
    border-radius:20px;
}
</style>


</head>

<body>

<div class="admin-header">
    <div class="admin-logo">
        Game<span>Verse</span> • Admin
    </div>
    <div class="admin-actions">
        <div class="admin-badge">
            <span></span>
            <div>ادمین فعال</div>
        </div>
<a href="index.php" class="logout-btn">
     بازگشت به صفحه اصلی
</a>
    </div>
</div>

<div class="page-wrapper">
    <h1 class="page-title">مدیریت تیکت‌ها</h1>
    <p class="page-subtitle">در این بخش می‌توانید تمام تیکت‌های ارسال‌شده توسط کاربران را مشاهده و مدیریت کنید.</p>

    <div class="tickets-card">
        <div class="card-header">
            <div class="stats-chip">
                مجموع تیکت‌ها: 
                <span>
                    <?php echo $result->num_rows; ?>
                </span>
            </div>

           
        </div>

        <div class="tickets-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>شماره</th>
                        <th>کاربر</th>
                        <th>موضوع</th>
                        <th>تاریخ</th>
                        <th>مشاهده</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['subject']); ?></td>
                            <td><?php echo $row['created_at']; ?></td>
                            <td>
                                <a class="view-link" href="admin_view_ticket.php?id=<?php echo $row['id']; ?>">
                                    <span class="icon">👁</span>
                                    <span>مشاهده</span>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span></span>
            <span>GameVerse Ticket Center</span>
        </div>
    </div>
</div>

</body>

</html>
