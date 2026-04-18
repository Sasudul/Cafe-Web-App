<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Cancer</title>
    <link rel="stylesheet" href="assets/css/shop.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <?php if(isset($_SESSION['user'])): ?>
            <h1>Welcome <?= htmlspecialchars($_SESSION['user']['name'] ?? 'User') ?> to Cafe Cancer</h1>
        <?php else: ?>
            <h1>Welcome to Cafe Cancer</h1>
        <?php endif; ?>
    </header>
    <nav>
        <ul>
            <li><a href="shop.php" class="text-decoration-none">Home</a></li>
            <li><a href="shop.php#about" class="text-decoration-none">About</a></li>
            <li><a href="shop.php#products" class="text-decoration-none">Products</a></li>
            <li><a href="cart.php">Cart</a></li>
            <li><a href="checkout.php" class="text-decoration-none">Checkout</a></li>
            
            <?php if(isset($_SESSION['user'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <main>
