<?php
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<h2>Produk tidak ditemukan!</h2>";
    include 'footer.php';
    exit();
}
?>

<div style="background: white; padding: 30px; border-radius: 8px; margin-top: 20px; display: flex; gap: 40px; border: 1px solid var(--gray);">
    <div style="width: 40%; flex-shrink: 0;">
        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 100%; border-radius: 8px;">
    </div>
    
    <div style="flex-grow: 1;">
        <h1 style="font-size: 2rem; margin-bottom: 10px;"><?= htmlspecialchars($product['name']) ?></h1>
        <p style="color: #666; margin-bottom: 20px;">Kategori: <?= htmlspecialchars($product['category_name']) ?></p>
        
        <h2 style="color: var(--primary-color); font-size: 2.5rem; margin-bottom: 20px;"><?= formatRupiah($product['price']) ?></h2>
        
        <p style="line-height: 1.6; margin-bottom: 30px; font-size: 1.1rem; color: #444;">
            <?= nl2br(htmlspecialchars($product['description'])) ?>
        </p>
        
        <div style="display: flex; gap: 20px; align-items: center; margin-bottom: 20px;">
            <p>Stok: <strong><?= $product['stock'] ?> unit</strong></p>
        </div>

        <form action="cart_action.php" method="POST" style="display: flex; gap: 15px;">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="number" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" class="form-control" style="width: 80px;">
            <button type="submit" name="add" class="btn btn-primary" style="padding: 10px 40px; font-size: 1.1rem;">
                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
            </button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
