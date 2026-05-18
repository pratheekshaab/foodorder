<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

include '../includes/db.php';
$orders = mysqli_query($conn, "SELECT orders.*, users.name FROM orders 
JOIN users ON orders.user_id = users.id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar">
    <span>🍕 Admin Panel</span>
    <div>
        <a href="../index.php">View Site</a>
        <a href="../auth/logout.php">Logout</a>
    </div>
</nav>

<div class="cart-container">
    <h2>📦 All Orders</h2>
    <?php if(mysqli_num_rows($orders) > 0): ?>
        <?php while($order = mysqli_fetch_assoc($orders)): ?>
        <div class="cart-item">
            <span><b>Order #<?= $order['id'] ?></b></span>
            <span><?= $order['name'] ?></span>
            <span>₹<?= $order['total_price'] ?></span>
            <form action="update_status.php" method="POST" style="display:flex; gap:8px;">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <select name="status" style="padding:6px; border-radius:6px; border:1px solid #ddd;">
                    <option <?= $order['status']=='pending'?'selected':'' ?> value="pending">Pending</option>
                    <option <?= $order['status']=='confirmed'?'selected':'' ?> value="confirmed">Confirmed</option>
                    <option <?= $order['status']=='delivered'?'selected':'' ?> value="delivered">Delivered</option>
                </select>
                <button type="submit" style="padding:6px 12px; background:#ff4500; color:white; borde