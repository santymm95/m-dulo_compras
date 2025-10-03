<?php
require_once __DIR__ . '/../models/User.php';
class AuthController {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function login($email, $password) {
        $userModel = new User($this->conn);
        $user = $userModel->getByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['last_login'] = date('Y-m-d H:i:s');
            header("Location: ../public/index.php");
        } else {
            echo "Invalid credentials.";
        }
    }
}
?>