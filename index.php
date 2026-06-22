<?php 
session_start();
$cart_count = 0;

if(isset($_SESSION['cart'])){
    $cart_count = count($_SESSION['cart']);
}

include "includes/db.php"; 
$is_admin = false;
if (isset($_SESSION['username'])) {
    $u = $_SESSION['username'];
    $res = mysqli_query($conn, "SELECT role FROM users WHERE username='$u' AND role='admin'");
    if (mysqli_num_rows($res) > 0) { $is_admin = true; }
}

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GameVerse | فروشگاه بازی</title>
    <link rel="stylesheet" href="css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;500;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<nav class="navbar">

<div class="logo">Game<span>Verse</span></div>

    <ul class="nav-links">

        <li><a href="#">صفحه اصلی</a></li>
        <li><a href="#shop">بازی‌ها</a></li>

        <?php if(isset($_SESSION['username'])){ ?>
<?php if($is_admin) { ?>
    <li><a href="admin_add_game.php" style="color:  #E0B0FF; font-weight: bold;">افزودن بازی</a></li>

    <li><a href="admin_manage_games.php" style="color: #ff4ef0; font-weight: bold;">مدیریت بازی‌ها</a></li>
		<li>
<a href="admin_tickets.php" 
style="color:#b93eef; font-weight:bold;">
مدیریت تیکت‌ها
</a>
</li>


<?php } ?>


            <li><a href="profile.php">پروفایل</a></li>
<?php if(!$is_admin) { ?>
    <li><a href="my_tickets.php">تیکت‌های من</a></li>
<?php } ?>
            <li><a href="favorites.php">علاقه‌مندی‌ها</a></li>

        <?php } else { ?>

            <li><a href="login.php">ورود</a></li>
            <li><a href="register.php" class="btn-register">عضویت</a></li>

        <?php } ?>
<li><a href="about.php">درباره ما</a></li>
       <li class="search-toggle">
    <i class="fas fa-magnifying-glass search-icon"></i>
    <input type="text" name="search" id="searchInput" placeholder="جستجو..." />
</li>


       <li class="cart-icon">
    <a href="cart.php">
        <i class="fa-solid fa-cart-shopping"></i>
        <span class="cart-count"><?php echo $cart_count; ?></span>
    </a>
</li>



    </ul>

</nav>


<header class="hero">

    <div class="hero-content">

        <h1>
            تجربه بازی‌های
            <span class="text-gradient">نسل جدید</span>
        </h1>

        <p>
            مجموعه‌ای از برترین بازی‌های جهان با قیمت استثنایی
        </p>

        <a href="#shop" class="cta-button">
            مشاهده فروشگاه
        </a>

    </div>

</header>

<main id="shop" class="container">

    <h2 class="section-title">
        برترین بازی‌ها
    </h2>

    <div class="games-grid">

        <?php

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if($search != ""){
    $query = "SELECT * FROM games 
              WHERE title LIKE '%$search%' 
              OR genre LIKE '%$search%'";
} else {
    $query = "SELECT * FROM games";
}

$result = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($result)){
?>


       <a href="game.php?id=<?php echo $row['id']; ?>" class="game-link">

<div class="game-card">

    <div class="card-image">

        <img src="images/<?php echo $row['image']; ?>" alt="">

        <div class="category-tag">
            <?php echo $row['genre']; ?>
        </div>

    </div>

    <div class="card-body">

        <h3>
            <?php echo $row['title']; ?>
        </h3>

        <div class="card-footer">

            <span class="price">
                <?php echo number_format($row['price']); ?> تومان

<p style="margin-top:12px; color:#cfcfcf; font-size:14px; line-height:1.9; font-weight:300; background:rgba(255,255,255,0.04); padding:10px 12px; border-radius:10px; border-right:3px solid #8b5cf6;">
<?php echo $row['description']; ?>
</p>

            </span>

            <form method="post" action="cart.php">

                <input 
                    type="hidden" 
                    name="game_id" 
                    value="<?php echo $row['id']; ?>"
                >

                <button type="submit" class="buy-link">
                    خرید
                </button>

            </form>

        </div>

    </div>

</div>

</a>


        <?php } ?>

    </div>

</main>
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const searchToggle = document.querySelector(".search-toggle");
    const input = document.querySelector("#searchInput");

    searchToggle.addEventListener("click", () => {
      searchToggle.classList.toggle("active");
      input.focus();
    });

    input.addEventListener("keydown", function(e) {
      if (e.key === "Enter") {
        const searchValue = input.value.trim();
        if(searchValue !== ""){
          window.location.href = "index.php?search=" + encodeURIComponent(searchValue);
        }
      }
    });
  });
</script>

</body>
</html>
