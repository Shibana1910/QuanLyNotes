<?php

require_once __DIR__ . '/config.php';

class Database {
    public static function getConnection() {
        try {
            $dsn = "mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=utf8mb4";
            $conn = new PDO($dsn, DB_USER, DB_PASS);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
        }
    }

    // ket noi khi DB chua ton tai (dung cho init.php)
    public static function getConnectionInit() {
        try {
            $dsn = "mysql:host=".DB_HOST.";port=".DB_PORT;
            $conn = new PDO($dsn, DB_USER, DB_PASS);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conn;
        } catch (PDOException $e) {
            die("DB Connection init failed: " . $e->getMessage());
        }
    }
}
?>
