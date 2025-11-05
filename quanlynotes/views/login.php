<?php


require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['pwd'] ?? '';

    if($email === '' || $pwd === '') {
        $error = 'Vui long nhap email va password';
    } else {
        $user = AuthController::handleLogin($email, $pwd);
        if($user) {
            // neu project public la document root, redirect sang ../public/index.php hoac /public/index.php
            header('Location: ../public/index.php');
            exit;
        } else {
            $error = 'Email hoac password khong dung';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Login</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Email</label>
            <input class="form-control" name="email" type="email" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input class="form-control" name="pwd" type="password" required>
        </div>
        <button class="btn btn-primary" type="submit">Login</button>
        <a class="btn btn-link" href="signup.php">Create account</a>
    </form>
</div>
</body>
</html>
