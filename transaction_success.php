<?php
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = htmlspecialchars($_GET['id']);
?>

<div style="max-width: 600px; margin: 50px auto; background: white; padding: 40px; border-radius: 8px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <i class="fas fa-check-circle" style="font-size: 4rem; color: #28a745; margin-bottom: 20px;"></i>
    <h1 style="color: var(--primary-color);">Transaksi Berhasil!</h1>
    <p style="font-size: 1.2rem; margin: 15px 0;">Terima kasih telah berbelanja.</p>
    <p>ID Pesanan Anda: <strong>#<?= $order_id ?></strong></p>
    <p style="color: #666; margin-bottom: 30px;">Silakan cek email Anda untuk detail pembayaran dan pengiriman.</p>
    
    <div style="display: flex; gap: 15px; justify-content: center;">
        <a href="index.php" class="btn btn-secondary">Kembali ke Home</a>
        <a href="products.php" class="btn btn-primary">Belanja Lagi</a>
    </div>
</div>

<?php include 'footer.php'; ?>
