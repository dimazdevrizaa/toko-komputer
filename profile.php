<?php
include 'header.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user = getCurrentUser($pdo);
$success_msg = "";
$error_msg = "";

// Handle Profile Update
if (isset($_POST['update_profile'])) {
    $full_name = htmlspecialchars($_POST['full_name']);
    $address = htmlspecialchars($_POST['address']);
    $password = $_POST['password'];
    
    try {
        if (!empty($password)) {
            // Update with password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, address = ?, password = ? WHERE id = ?");
            $stmt->execute([$full_name, $address, $hashed_password, $_SESSION['user_id']]);
        } else {
            // Update without password
            $stmt = $pdo->prepare("UPDATE users SET full_name = ?, address = ? WHERE id = ?");
            $stmt->execute([$full_name, $address, $_SESSION['user_id']]);
        }
        
        // Refresh user data
        $user = getCurrentUser($pdo);
        $_SESSION['full_name'] = $user['full_name']; // Update session
        $success_msg = "Profil berhasil diperbarui!";
    } catch (PDOException $e) {
        $error_msg = "Gagal memperbarui profil: " . $e->getMessage();
    }
}

// Fetch Order History
$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt_orders->execute([$_SESSION['user_id']]);
$orders = $stmt_orders->fetchAll();
?>

<div style="display: flex; gap: 30px; margin-top: 20px;">
    <!-- Profile Sidebar/Menu -->
    <aside style="width: 250px; flex-shrink: 0;">
        <div style="background: white; padding: 20px; border-radius: 8px; border: 1px solid var(--gray);">
            <div style="text-align: center; margin-bottom: 20px;">
                <i class="fas fa-user-circle" style="font-size: 4rem; color: var(--primary-color);"></i>
                <h3 style="margin-top: 10px;"><?= htmlspecialchars($user['username']) ?></h3>
                <p style="color: #666; font-size: 0.9rem;"><?= htmlspecialchars($user['email']) ?></p>
            </div>
            <ul style="border-top: 1px solid var(--gray); pt-3;">
                <li style="padding: 10px 0;"><a href="profile.php" style="font-weight: bold; color: var(--secondary-color);">Edit Profil</a></li>
                <li style="padding: 10px 0;"><a href="logout.php" style="color: red;">Logout</a></li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <div style="flex-grow: 1;">
        <!-- Edit Profile Section -->
        <div style="background: white; padding: 30px; border-radius: 8px; margin-bottom: 30px; border: 1px solid var(--gray);">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid var(--secondary-color); padding-bottom: 10px; display: inline-block;">Perbarui Profil</h2>
            
            <?php if ($success_msg): ?>
                <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                    <?= $success_msg ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_msg): ?>
                <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;">
                    <?= $error_msg ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="3" required><?= htmlspecialchars($user['address']) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Password Baru (Kosongkan jika tidak ingin mengganti)</label>
                    <input type="password" name="password" class="form-control" placeholder="******">
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>

        <!-- Order History Section -->
        <div style="background: white; padding: 30px; border-radius: 8px; border: 1px solid var(--gray);">
            <h2 style="margin-bottom: 20px; border-bottom: 2px solid var(--secondary-color); padding-bottom: 10px; display: inline-block;">Riwayat Pesanan</h2>
            
            <?php if (count($orders) > 0): ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--gray); text-align: left;">
                            <th style="padding: 10px;">ID Pesanan</th>
                            <th style="padding: 10px;">Tanggal</th>
                            <th style="padding: 10px;">Total</th>
                            <th style="padding: 10px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr style="border-bottom: 1px solid var(--gray);">
                            <td style="padding: 10px;">#<?= $order['id'] ?></td>
                            <td style="padding: 10px;"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                            <td style="padding: 10px; font-weight: bold;"><?= formatRupiah($order['total_amount']) ?></td>
                            <td style="padding: 10px;">
                                <span style="padding: 5px 10px; border-radius: 4px; font-size: 0.9em; 
                                    background: <?= $order['status'] == 'completed' ? '#d4edda' : ($order['status'] == 'pending' ? '#fff3cd' : '#e2e3e5') ?>;
                                    color: <?= $order['status'] == 'completed' ? '#155724' : ($order['status'] == 'pending' ? '#856404' : '#383d41') ?>;">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>Belum ada riwayat pesanan.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
