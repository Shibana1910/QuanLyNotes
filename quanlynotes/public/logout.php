<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/AuthController.php';

AuthController::logout();
header("Location: ../views/login.php");
exit;

?>