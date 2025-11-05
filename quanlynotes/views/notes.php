<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/NoteController.php';

if(!isset($_SESSION['userInfo'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['userInfo'];
$search = trim($_GET['q'] ?? '');
$notes = NoteController::listNotes($user['id'], $search);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><?= htmlspecialchars($user['fullname']) ?>'s Notes</h2>
        <div>
            <a class="btn btn-success" href="add-note.php">Add note</a>
            <a class="btn btn-outline-secondary" href="../public/logout.php">Logout</a>
        </div>
    </div>

    <form method="get" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search by title" value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-outline-primary" type="submit">Search</button>
            <a class="btn btn-outline-secondary" href="notes.php">Clear</a>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr><th>No</th><th>Title</th><th>Updated At</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if(empty($notes)): ?>
                <tr><td colspan="4" class="text-center">No notes</td></tr>
            <?php else: ?>
                <?php foreach($notes as $i => $n): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($n['title']) ?></td>
                        <td><?= htmlspecialchars($n['updated_at']) ?></td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="edit-note.php?id=<?= $n['id'] ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="../public/index.php?action=delete&id=<?= $n['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
