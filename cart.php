<?php
include 'header.php';

$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();

    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $subtotal = $p['price'] * $qty;
        $total_price += $subtotal;
        $p['qty'] = $qty;
        $p['subtotal'] = $subtotal;
        $cart_items[] = $p;
    }
}
?>

<div style="background: white; padding: 30px; border-radius: 8px; margin-top: 20px;">
    <h2 style="margin-bottom: 20px;">Keranjang Belanja</h2>

    <?php if (empty($cart_items)): ?>
        <p>Keranjang belanja Anda kosong. <a href="products.php">Belanja sekarang!</a></p>
    <?php else: ?>
        <form action="cart_action.php" method="POST">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="border-bottom: 2px solid var(--gray); text-align: left;">
                        <th style="padding: 10px;">Produk</th>
                        <th style="padding: 10px;">Harga</th>
                        <th style="padding: 10px;">Jumlah</th>
                        <th style="padding: 10px;">Subtotal</th>
                        <th style="padding: 10px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr style="border-bottom: 1px solid var(--gray);">
                        <td style="padding: 15px 10px; display: flex; align-items: center; gap: 15px;">
                            <img src="<?= htmlspecialchars($item['image_url']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            <span><?= htmlspecialchars($item['name']) ?></span>
                        </td>
                        <td style="padding: 10px;"><?= formatRupiah($item['price']) ?></td>
                        <td style="padding: 10px;">
                            <input type="number" name="qty[<?= $item['id'] ?>]" value="<?= $item['qty'] ?>" min="1" style="width: 60px; padding: 5px;">
                        </td>
                        <td style="padding: 10px; font-weight: bold;"><?= formatRupiah($item['subtotal']) ?></td>
                        <td style="padding: 10px;">
                            <a href="cart_action.php?remove=<?= $item['id'] ?>" style="color: red;"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                <button type="submit" name="update" class="btn btn-secondary">Update Keranjang</button>
                <div style="text-align: right;">
                    <h3>Total: <span style="color: var(--secondary-color);"><?= formatRupiah($total_price) ?></span></h3>
                    <a href="checkout.php" class="btn btn-primary" style="margin-top: 10px; display: inline-block;">Lanjut ke Pembayaran</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
