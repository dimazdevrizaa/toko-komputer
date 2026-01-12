<?php include 'header.php'; ?>

<!-- Hero Section -->
<div class="hero">
    <div class="hero-content">
        <h1>Upgrade PC Impianmu Sekarang!</h1>
        <p>Dapatkan komponen komputer terbaik dengan harga bersaing. Garansi resmi dan pengiriman cepat ke seluruh Indonesia.</p>
        <a href="products.php" class="btn btn-primary" style="font-size: 1.2rem; padding: 15px 30px;">Belanja Sekarang</a>
    </div>
    <div class="hero-image">
        <!-- Placeholder for a hero image -->
        <img src="https://placehold.co/500x300/f78d1f/0b1c36?text=Rakit+PC+Murah" alt="Rakitan PC" style="border-radius: 8px;">
    </div>
</div>

<!-- Featured Categories -->
<h2 style="margin-bottom: 20px; border-bottom: 2px solid var(--secondary-color); padding-bottom: 10px; display:inline-block;">Produk Terbaru</h2>

<div class="products-grid">
    <?php
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
    while ($product = $stmt->fetch()):
    ?>
    <div class="product-card">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
        <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
        <p class="product-price"><?= formatRupiah($product['price']) ?></p>
        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-primary btn-block">Lihat Detail</a>
    </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>
