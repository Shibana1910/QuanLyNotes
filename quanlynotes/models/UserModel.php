<?php
require_once __DIR__ . '/../config/db.php';

class UserModel {

    // lay 1 user theo email (tra ve assoc array hoac false neu khong tim thay)
    public static function getUserByEmail($email) {
        $conn = Database::getConnection();
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // chen user moi
    public static function insertUser($fullname, $email, $password, $birthday, $address) {
        $conn = Database::getConnection();
        $sql = "INSERT INTO users (fullname, email, password, birthday, address)
                VALUES (:fullname, :email, :password, :birthday, :address)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':fullname', $fullname);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $password); // NOTE: hien dang luu plaintext
        $stmt->bindParam(':birthday', $birthday);
        $stmt->bindParam(':address', $address);
        return $stmt->execute();
    }
}
