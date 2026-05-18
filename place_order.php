<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$order_query = "INSERT INTO orders (user_id, total_price) VALUES ('$user_id', '$total')";
mysqli_query($conn, $order_query);
$order_id = mysqli_insert_id($conn);

foreach ($_SESSION['cart'] as $item_id => $item) {
    $qty = $item['quantity'];
    mysqli_query($conn, "INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES ('$order_id', '$item_id', '$qty')");
}

$_SESSION['cart'] = [];
header("Location: orders.php?success=1");
exit();
?>