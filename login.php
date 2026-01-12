<?php include 'header.php'; ?>

<div style="max-width: 400px; margin: 40px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 20px;">Login</h2>
    
    <?php if (isset($_GET['success'])): ?>
        <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
            Registrasi berhasil! Silakan login.
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-block">Masuk</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">Belum punya akun? <a href="register.php" style="color: var(--secondary-color);">Daftar disini</a></p>
</div>

<?php include 'footer.php'; ?>
