<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

if(isset($_POST['game_id'])){
    $_SESSION['cart'][] = $_POST['game_id'];
}

if(isset($_GET['remove'])){
    $index = $_GET['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

$total = 0;
?>


<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>سبد خرید</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="cart-container">

<h1 class="cart-title">🛒 سبد خرید شما</h1>

<?php

foreach($_SESSION['cart'] as $index => $id){

$query = "SELECT * FROM games WHERE id=$id";
$result = mysqli_query($conn,$query);
$game = mysqli_fetch_assoc($result);

$total += $game['price'];
?>

<div class="cart-item">

<img src="images/<?php echo $game['image']; ?>">

<div class="cart-info">

<h3><?php echo $game['title']; ?></h3>

<p class="cart-price">
<?php echo number_format($game['price']); ?> تومان
</p>

<a href="cart.php?remove=<?php echo $index; ?>" class="remove-btn">
حذف
</a>

</div>

</div>

<?php } ?>


<div class="cart-total">

<p>مجموع خرید:</p>

<h2>
<?php echo number_format($total); ?> تومان
</h2>

<a href="checkout.php" class="checkout-btn">
پرداخت
</a>



</div>
<a href="index.php" class="back-shop-btn">
بازگشت به فروشگاه
</a>

</div>

</body>
</html>
