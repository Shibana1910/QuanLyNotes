<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/NoteController.php';

if(!isset($_SESSION['userInfo'])) {
    header('Location: login.php');
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if($title === '') {
        $error = 'Title khong duoc de trong';
    } else {
        NoteController::addNote($_SESSION['userInfo']['id'], $title, $content);
        header('Location: notes.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>Add note</h2>
    <?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Title</label>
            <input class="form-control" name="title" required>
        </div>
        <div class="mb-3">
            <label>Content</label>
            <textarea class="form-control" name="content" rows="6"></textarea>
        </div>
        <button class="btn btn-success" type="submit">Save</button>
        <a class="btn btn-secondary" href="notes.php">Cancel</a>
    </form>
</div>
</body>
</html>
