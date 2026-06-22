<?php
session_start();
include "includes/db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_tickets.php");
    exit();
}

$ticket_id = intval($_GET['id']);
$user_id   = intval($_SESSION['user_id']);

$is_admin = false;

if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $is_admin = true;
} elseif (isset($_SESSION['username'])) {
    $u = mysqli_real_escape_string($conn, $_SESSION['username']);
    $res = mysqli_query($conn, "SELECT role FROM users WHERE username='$u' AND role='admin'");
    if ($res && mysqli_num_rows($res) > 0) {
        $is_admin = true;
    }
}

if ($is_admin) {
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
    $stmt->bind_param("i", $ticket_id);
} else {
    $stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $ticket_id, $user_id);
}

$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$ticket) {
    die("دسترسی غیرمجاز!");
}

$user_stmt = $conn->prepare("SELECT username, profile_image FROM users WHERE id = ?");
$user_stmt->bind_param("i", $ticket['user_id']);
$user_stmt->execute();
$user_data = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_message = trim($_POST["message"] ?? '');

    if ($new_message !== '') {
        $sender = $is_admin ? 'admin' : 'user';

        $stmt2 = $conn->prepare("
            INSERT INTO ticket_messages (ticket_id, sender, message)
            VALUES (?, ?, ?)
        ");
        $stmt2->bind_param("iss", $ticket_id, $sender, $new_message);
        $stmt2->execute();
        $stmt2->close();

        header("Location: view_ticket.php?id=" . $ticket_id);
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
$stmt3->close();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مشاهده تیکت | GameVerse</title>
    <link rel="stylesheet" href="css/view_ticket.css">
</head>
<body>

<div class="chat-box">
    <div class="ticket-head">
        <div>
            <h2>تیکت #<?php echo $ticket_id; ?></h2>
            <p class="ticket-subtitle">
                گفت‌وگو با <?php echo htmlspecialchars($user_data['username'] ?? 'کاربر'); ?>
            </p>
        </div>
    </div>

    <div class="messages-container">
        <?php while ($msg = $messages->fetch_assoc()): ?>
            <?php
            if ($msg['sender'] === 'user') {
                $display_name = $user_data['username'] ?? 'کاربر';
                $avatar = !empty($user_data['profile_image'])
                    ? "profile_images/" . $user_data['profile_image']
                    : "profile_images/default.png";
            } else {
                $display_name = "ادمین";
                $avatar = "profile_images/admin.jpg";
            }
            ?>
            
            <div class="message <?php echo htmlspecialchars($msg['sender']); ?>">
                <div class="message-header">
                    <img src="<?php echo htmlspecialchars($avatar); ?>" alt="avatar">
                    <strong><?php echo htmlspecialchars($display_name); ?></strong>
                </div>

                <div class="message-content">
                    <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                </div>

                <small class="message-time">
                    <?php echo htmlspecialchars($msg['created_at']); ?>
                </small>
            </div>
        <?php endwhile; ?>
    </div>

    <hr>

  <form method="POST" class="reply-form">

    <textarea
        name="message"
        placeholder="پیام خود را بنویسید..."
        required></textarea>

    <button type="submit">
        ارسال
    </button>

</form>
</div>
<script>
window.onload = () => {
    const box = document.querySelector('.messages-container');
    box.scrollTop = box.scrollHeight;
};
</script>
</body>
</html>