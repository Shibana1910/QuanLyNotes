<?php
require_once __DIR__ . '/../config/db.php';

class NoteModel {

    // lay tat ca note cua user, ho tro tim kiem theo title (optional)
    public static function getNotesByUser($user_id, $searchTitle = null) {
        $conn = Database::getConnection();

        if($searchTitle !== null && trim($searchTitle) !== '') {
            $sql = "SELECT * FROM notes WHERE user_id = :user_id AND title LIKE :title ORDER BY updated_at DESC";
            $stmt = $conn->prepare($sql);
            $like = '%'.$searchTitle.'%';
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':title', $like);
        } else {
            $sql = "SELECT * FROM notes WHERE user_id = :user_id ORDER BY updated_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':user_id', $user_id);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getNoteById($id) {
        $conn = Database::getConnection();
        $sql = "SELECT * FROM notes WHERE id = :id LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function insertNote($user_id, $title, $content, $now) {
        $conn = Database::getConnection();
        $sql = "INSERT INTO notes (user_id, title, content, created_at, updated_at)
                VALUES (:user_id, :title, :content, :created_at, :updated_at)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':created_at', $now);
        $stmt->bindParam(':updated_at', $now);
        return $stmt->execute();
    }

    public static function updateNote($id, $title, $content, $now) {
        $conn = Database::getConnection();
        $sql = "UPDATE notes SET title = :title, content = :content, updated_at = :updated_at WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':updated_at', $now);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public static function deleteNote($id) {
        $conn = Database::getConnection();
        $sql = "DELETE FROM notes WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
