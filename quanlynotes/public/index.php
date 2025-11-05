<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/NoteController.php';

// xu ly delete neu co action=delete
if(isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // kiem tra user co dang login va note thuoc ve user do
    if(isset($_SESSION['userInfo'])) {
        $note = NoteController::getNote($id);
        if($note && $note['user_id'] == $_SESSION['userInfo']['id']) {
            NoteController::removeNote($id);
        }
    }
    header('Location: ../views/notes.php');
    exit;
}

if(!isset($_SESSION['userInfo'])) {
    header('Location: ../views/login.php');
} else {
    header('Location: ../views/notes.php');
}
exit;
?>