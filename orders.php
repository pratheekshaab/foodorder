<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$user_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders - FoodOrder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <span>🍕 FoodOrder</span>
    <div>
        <a href="index.php">Menu</a>
        <a href="cart.php">🛒 Cart</a>
        <a href="auth/logout.php">Logout</a>
    </div>
</nav>

<div class="cart-container">
    <h2>📋 My Orders</h2>

    <?php if(isset($_GET['success'])): ?>
        <p class="success">🎉 Order placed successfully!</p>
    <?php endif; ?>

    <?php if(mysqli_num_rows($orders) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($orders)): ?>
        <div class="cart-item">
            <span><b>Order #<?= $order['id'] ?></b></span>
            <span>₹<?= $order['total_price'] ?></span>
            <span style="color:#ff4500; font-weight:bold;"><?= ucfirst($order['status']) ?></span>
            <span style="color:#999; font-size:13px;"><?= $order['created_at'] ?></span>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; margin-start-block:30px; color:#777;">
            No orders yet. <a href="index.php" style="color:#ff4500;">Order something!</a>
        </p>
    <?php endif; ?>
</div>

</body>
</html>