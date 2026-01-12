<?php
// auth.php
require_once 'config.php';

// Handle Register
if (isset($_POST['register'])) {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $fullname = htmlspecialchars($_POST['full_name']);
    $address = htmlspecialchars($_POST['address']);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$username, $email, $password, $fullname, $address]);
        header("Location: login.php?success=registered");
        exit();
    } catch (PDOException $e) {
        $error = "Registrasi gagal: " . $e->getMessage();
    }
}

// Handle Login
if (isset($_POST['login'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Email atau password salah!";
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>
