<?php
session_start();
include 'includes/db.php';
$result = mysqli_query($conn, "SELECT * FROM menu_items");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FoodOrder - Menu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <span>🍕 FoodOrder</span>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="cart.php">🛒 Cart</a>
            <a href="orders.php">My Orders</a>
            <a href="auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<p class="page-title">Our Menu 🍽️</p>

<div class="menu-grid">
    <?php while($item = mysqli_fetch_assoc($result)): ?>
    <div class="menu-card">
        <img src="<?= $item['image_url'] ?>" alt="<?= $item['name'] ?>" onerror="this.src='images/default.jpg'">
        <h3><?= $item['name'] ?></h3>
        <p><?= $item['description'] ?></p>
        <p class="price">₹<?= $item['price'] ?></p>
        <?php if(isset($_SESSION['user_id'])): ?>
        <form action="cart.php" method="POST">
            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
            <input type="hidden" name="item_name" value="<?= $item['name'] ?>">
            <input type="hidden" name="item_price" value="<?= $item['price'] ?>">
            <button type="submit" name="add_to_cart">Add to Cart 🛒</button>
        </form>
        <?php else: ?>
            <a href="login.php"><button>Login to Order</button></a>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
</div>

</body>
</html>