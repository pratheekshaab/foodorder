<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_to_cart'])) {
    $id = $_POST['item_id'];
    $name = $_POST['item_name'];
    $price = $_POST['item_price'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'quantity' => 1
        ];
    }
    header("Location: index.php");
    exit();
}

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart - FoodOrder</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <span>🍕 FoodOrder</span>
    <div>
        <a href="index.php">Menu</a>
        <a href="orders.php">My Orders</a>
        <a href="auth/logout.php">Logout</a>
    </div>
</nav>

<div class="cart-container">
    <h2>🛒 Your Cart</h2>
    <?php
    $total = 0;
    if (!empty($_SESSION['cart'])):
        foreach ($_SESSION['cart'] as $id => $item):
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
    ?>
    <div class="cart-item">
        <span><?= $item['name'] ?></span>
        <span>x<?= $item['quantity'] ?></span>
        <span>₹<?= $subtotal ?></span>
        <a href="cart.php?remove=<?= $id ?>" style="color:red; text-decoration:none;">❌ Remove</a>
    </div>
    <?php endforeach; ?>

    <div class="cart-total">Total: ₹<?= $total ?></div>
    <form action="place_order.php" method="POST">
        <button class="place-order-btn" type="submit">✅ Place Order</button>
    </form>

    <?php else: ?>
    <p style="text-align:center; margin-block-start:30px; color:#777;">
        Your cart is empty. <a href="index.php" style="color:#ff4500;">Browse Menu</a>
    </p>
    <?php endif; ?>
</div>

</body>
</html>