<?php


require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AuthController.php';

$error = '';
$ok = false;

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $birthday = $_POST['birthday'] ?? null;
    $address = trim($_POST['address'] ?? '');
    $pwd = $_POST['pwd'] ?? '';

    if($fullname=='' || $email=='' || $pwd=='') {
        $error = 'Fullname, email va password la bat buoc';
    } else {
        $res = AuthController::handleRegister($fullname, $email, $pwd, $birthday, $address);
        if($res) {
            $ok = true;
            header('Location: login.php');
            exit;
        } else {
            $error = 'Email da ton tai';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sign up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Sign up</h2>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Fullname</label>
            <input class="form-control" name="fullname" type="text" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input class="form-control" name="email" type="email" required>
        </div>
        <div class="mb-3">
            <label>Birthday</label>
            <input class="form-control" name="birthday" type="date">
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input class="form-control" name="address" type="text">
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input class="form-control" name="pwd" type="password" required>
        </div>
        <button class="btn btn-success" type="submit">Register</button>
        <a class="btn btn-link" href="login.php">Have account</a>
    </form>
</div>
</body>
</html>
