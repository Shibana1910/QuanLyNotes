<?php

require_once __DIR__ . '/../models/NoteModel.php';

class NoteController {

    public static function listNotes($user_id, $searchTitle = null) {
        return NoteModel::getNotesByUser($user_id, $searchTitle);
    }

    public static function addNote($user_id, $title, $content) {
        $now = date('Y-m-d H:i:s');
        return NoteModel::insertNote($user_id, $title, $content, $now);
    }

    public static function editNote($id, $title, $content) {
        $now = date('Y-m-d H:i:s');
        return NoteModel::updateNote($id, $title, $content, $now);
    }

    public static function removeNote($id) {
        return NoteModel::deleteNote($id);
    }

    public static function getNote($id) {
        return NoteModel::getNoteById($id);
    }
}
