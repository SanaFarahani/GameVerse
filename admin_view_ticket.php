<?php
session_start();
include "includes/db.php";


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("دسترسی فقط برای ادمین است");
}

if (!isset($_GET['id'])) {
    die("تیکت مشخص نشده");
}

$ticket_id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT tickets.*, users.username, users.profile_image
    FROM tickets
    JOIN users ON tickets.user_id = users.id
    WHERE tickets.id = ?
");

$stmt->bind_param("i", $ticket_id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $message = trim($_POST["message"]);

    if (!empty($message)) {

        $stmt2 = $conn->prepare("
            INSERT INTO ticket_messages (ticket_id, sender, message)
            VALUES (?, 'admin', ?)
        ");
        $stmt2->bind_param("is", $ticket_id, $message);
        $stmt2->execute();

        header("Location: admin_view_ticket.php?id=" . $ticket_id);
        exit();
    }
}

$stmt3 = $conn->prepare("
    SELECT * FROM ticket_messages
    WHERE ticket_id = ?
    ORDER BY created_at ASC
");
$stmt3->bind_param("i", $ticket_id);
$stmt3->execute();
$messages = $stmt3->get_result();

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>مشاهده تیکت</title>
<style>
body{background:#111;color:white;font-family:sans-serif}
.chat{
  max-width:800px;
  margin:30px auto;
  background:#1a1a1a;
  padding:20px;
  border-radius:10px;
}
.message{
  padding:10px 15px;
  margin:10px 0;
  border-radius:10px;
  max-width:70%;
}
.user{
  background:#00bcd4;
  margin-left:auto;
}
.admin{
  background:#444;
  margin-right:auto;
}
textarea{
  width:100%;
  height:80px;
  border-radius:8px;
  border:none;
  padding:10px;
}
button{
  margin-top:10px;
  padding:10px 20px;
  border:none;
  background:#00bcd4;
  color:white;
  border-radius:8px;
  cursor:pointer;
}
</style>
</head>
<body>
<div class="chat">
  <h3>تیکت #<?php echo $ticket_id; ?></h3>
  <p>کاربر: <?php echo htmlspecialchars($ticket['username']); ?></p>
  <hr>
  <?php while($msg = $messages->fetch_assoc()): ?>

<?php
if($msg['sender'] == 'user'){
    $display_name = $ticket['username'];

    $avatar = !empty($ticket['profile_image'])
        ? "profile_images/".$ticket['profile_image']
        : "profile_images/default.png";
}else{
    $display_name = "ادمین";
    $avatar = "profile_images/admin.jpg";
}
?>

<div class="message <?php echo $msg['sender']; ?>">

    <div style="display:flex;align-items:center;gap:10px;margin-bottom:5px;">
        <img src="<?php echo $avatar; ?>" 
             style="width:35px;height:35px;border-radius:50%;">
        <strong><?php echo htmlspecialchars($display_name); ?></strong>
    </div>

    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
    <br>
    <small><?php echo $msg['created_at']; ?></small>

</div>

<?php endwhile; ?>

  <hr>
  <form method="POST">
    <textarea name="message" placeholder="پاسخ به کاربر..." required></textarea>
    <button type="submit">ارسال پاسخ</button>
  </form>
</div>
</body>
</html>
