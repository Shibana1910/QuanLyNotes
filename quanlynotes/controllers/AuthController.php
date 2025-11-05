<?php

require_once __DIR__ . '/../models/UserModel.php';

class AuthController {

    // tra ve user assoc neu login thanh cong, nguoc lai tra ve false
    public static function handleLogin($email, $pwd) {
        // NOTE: hien luu password plaintext (de giup tuan tu voi bai mau)
        $user = UserModel::getUserByEmail($email);
        if($user && $user['password'] === $pwd) {
            // luu session
            $_SESSION['userInfo'] = $user;
            return $user;
        }
        return false;
    }

    // dang ky: tra ve true neu thanh cong, false neu email da ton tai
    public static function handleRegister($fullname, $email, $pwd, $birthday, $address) {
        $exists = UserModel::getUserByEmail($email);
        if($exists) return false;
        return UserModel::insertUser($fullname, $email, $pwd, $birthday, $address);
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }
}

