<?php
session_start();
include "includes/db.php";

if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
header("Location:index.php");
exit;
}

foreach($_SESSION['cart'] as $id){

$query = "SELECT * FROM games WHERE id=$id";
$result = mysqli_query($conn,$query);
$game = mysqli_fetch_assoc($result);

$title = $game['title'];
$price = $game['price'];

$sql = "INSERT INTO orders (game_id,game_title,price)
VALUES ('$id','$title','$price')";

mysqli_query($conn,$sql);

}

unset($_SESSION['cart']);

header("Location:index.php?order=success");
exit;
?>
