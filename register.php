<?php include 'header.php'; ?>

<div style="max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 20px;">Daftar Akun Baru</h2>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="full_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
        </div>
        <button type="submit" name="register" class="btn btn-primary btn-block">Daftar Sekarang</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">Sudah punya akun? <a href="login.php" style="color: var(--secondary-color);">Login disini</a></p>
</div>

<?php include 'footer.php'; ?>
