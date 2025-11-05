<?php
// init.php
// tao database + 2 bang va them 1 user mau
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/db.php';

$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // tao db neu chua co
        $connInit = Database::getConnectionInit();
        $connInit->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $connInit = null;

        // tao bang
        $conn = Database::getConnection();

        $sqlUser = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fullname VARCHAR(150),
            email VARCHAR(250) UNIQUE,
            password VARCHAR(250),
            birthday DATE,
            address VARCHAR(250)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $sqlNote = "CREATE TABLE IF NOT EXISTS notes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            title VARCHAR(150),
            content LONGTEXT,
            created_at DATETIME,
            updated_at DATETIME,
            INDEX (user_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $conn->exec($sqlUser);
        $conn->exec($sqlNote);

        // them user mau neu chua ton tai
        $adminEmail = 'admin@gmail.com';
        $admin = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $admin->bindParam(':email', $adminEmail);
        $admin->execute();
        if($admin->fetch() === false) {
            $pwd = '123456'; 
            $stmt = $conn->prepare("INSERT INTO users (fullname,email,password,birthday,address) VALUES (:fullname,:email,:password,:birthday,:address)");
            $fn = 'Admin';
            $bd = null;
            $addr = 'Hanoi';
            $stmt->bindParam(':fullname',$fn);
            $stmt->bindParam(':email',$adminEmail);
            $stmt->bindParam(':password',$pwd);
            $stmt->bindParam(':birthday',$bd);
            $stmt->bindParam(':address',$addr);
            $stmt->execute();
        }

        $message = "Init done. DB & tables created, admin user added (admin@gmail.com / 123456)";

    } catch (Exception $e) {
        $message = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Init</title></head>
<body>
    <h2>Init Database</h2>
    <?php if($message): ?><div><?=htmlspecialchars($message)?></div><?php endif; ?>
    <form method="post">
        <button type="submit">Init Database + sample user</button>
    </form>
    <p><a href="index.php">Go to app</a></p>
</body>
</html>
