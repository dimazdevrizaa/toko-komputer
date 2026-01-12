<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

// Count cart items
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Komputer - Solusi Part PC Anda</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="navbar">
            <a href="index.php" class="logo">Toko<span>Komputer</span></a>
            
            <form action="products.php" method="GET" class="search-bar">
                <input type="text" name="search" placeholder="Cari komponen impianmu...">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>

            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="products.php">Produk</a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" style="font-size: 0.9em;">Halo, <?= htmlspecialchars($_SESSION['username']) ?></a>
                    <a href="logout.php">Logout</a> <!-- Temporary simplified logout link -->
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary" style="padding: 5px 15px; border-radius: 20px; color: #0b1c36;">Daftar</a>
                <?php endif; ?>

                <a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                    <?php if ($cart_count > 0): ?>
                        <span class="cart-count"><?= $cart_count ?></span>
                    <?php endif; ?>
                </a>
            </nav>
        </div>
    </header>
    <div class="container">
