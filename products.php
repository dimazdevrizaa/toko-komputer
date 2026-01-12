<?php
include 'header.php';

$category_id = isset($_GET['category']) ? $_GET['category'] : null;
$search = isset($_GET['search']) ? $_GET['search'] : null;
$where_clause = "";
$params = [];

if ($category_id) {
    $where_clause = "WHERE category_id = ?";
    $params[] = $category_id;
} elseif ($search) {
    $where_clause = "WHERE name LIKE ?";
    $params[] = "%$search%";
}

// Fetch Categories for Sidebar
$stmt_cat = $pdo->query("SELECT * FROM categories");
$categories = $stmt_cat->fetchAll();

// Fetch Products
$sql = "SELECT * FROM products $where_clause ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<div style="display: flex; gap: 30px; margin-top: 20px;">
    <!-- Sidebar -->
    <aside style="width: 250px; flex-shrink: 0;">
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid var(--gray);">
            <h3 style="margin-bottom: 15px; border-bottom: 2px solid var(--secondary-color); padding-bottom: 5px;">Kategori</h3>
            <ul style="display: flex; flex-direction: column; gap: 10px;">
                <li><a href="products.php" style="font-weight: <?= !$category_id ? 'bold' : 'normal' ?>;">Semua Produk</a></li>
                <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="products.php?category=<?= $cat['id'] ?>" style="font-weight: <?= $category_id == $cat['id'] ? 'bold' : 'normal' ?>;">
                        <?= htmlspecialchars($cat['name']) ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <main style="flex-grow: 1;">
        <h2 style="margin-bottom: 20px;"><?= $search ? "Hasil Pencarian: '$search'" : "Daftar Produk" ?></h2>
        
        <?php if (count($products) > 0): ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
                    <h3 class="product-title"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="product-price"><?= formatRupiah($product['price']) ?></p>
                    <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-primary btn-block">Lihat Detail</a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Produk tidak ditemukan.</p>
        <?php endif; ?>
    </main>
</div>

<?php include 'footer.php'; ?>
