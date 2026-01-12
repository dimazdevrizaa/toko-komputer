<?php
include 'header.php';

if (!isLoggedIn()) {
    header("Location: login.php?redirect=checkout");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user = getCurrentUser($pdo);
$total_price = 0;
$cart_details = [];

// Recalculate total
$ids = implode(',', array_keys($_SESSION['cart']));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();
foreach ($products as $p) {
    $qty = $_SESSION['cart'][$p['id']];
    $total_price += $p['price'] * $qty;
    $p['qty'] = $qty;
    $cart_details[] = $p;
}

// Handle Order Submission
if (isset($_POST['place_order'])) {
    $shipping_address = htmlspecialchars($_POST['shipping_address']);
    $payment_method = htmlspecialchars($_POST['payment_method']); // Not stored in DB for now, just for show

    try {
        $pdo->beginTransaction();

        // 1. Insert Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address) VALUES (?, ?, 'pending', ?)");
        $stmt->execute([$_SESSION['user_id'], $total_price, $shipping_address]);
        $order_id = $pdo->lastInsertId();

        // 2. Insert Order Items
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

        foreach ($cart_details as $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['qty'], $item['price']]);
            $stmt_stock->execute([$item['qty'], $item['id']]);
        }

        // 3. Clear Cart
        unset($_SESSION['cart']);

        $pdo->commit();
        header("Location: transaction_success.php?id=$order_id");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Terjadi kesalahan saat memproses pesanan: " . $e->getMessage();
    }
}
?>

<div style="display: flex; gap: 30px; margin-top: 20px;">
    <div style="flex: 1; background: white; padding: 30px; border-radius: 8px;">
        <h2 style="margin-bottom: 20px;">Checkout</h2>
        
        <?php if (isset($error)): ?>
            <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Penerima</label>
                <input type="text" value="<?= htmlspecialchars($user['full_name']) ?>" class="form-control" readonly style="background: #e9ecef;">
            </div>
            
            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea name="shipping_address" class="form-control" rows="3" required><?= htmlspecialchars($user['address']) ?></textarea>
            </div>

            <div class="form-group">
                <label>Metode Pembayaran</label>
                <select name="payment_method" class="form-control">
                    <option value="transfer">Transfer Bank (BCA)</option>
                    <option value="cod">Cash on Delivery (COD)</option>
                    <option value="qris">QRIS</option>
                </select>
            </div>

            <h3 style="margin-top: 30px;">Ringkasan Pesanan</h3>
            <ul style="margin: 15px 0; border-top: 1px solid var(--gray);">
                <?php foreach ($cart_details as $item): ?>
                <li style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid var(--gray);">
                    <span><?= htmlspecialchars($item['name']) ?> x <?= $item['qty'] ?></span>
                    <span><?= formatRupiah($item['price'] * $item['qty']) ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
            
            <div style="display: flex; justify-content: space-between; font-weight: bold; font-size: 1.2rem; margin: 20px 0;">
                <span>Total Bayar</span>
                <span style="color: var(--secondary-color);"><?= formatRupiah($total_price) ?></span>
            </div>

            <button type="submit" name="place_order" class="btn btn-primary btn-block" style="padding: 15px;">Buat Pesanan</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
