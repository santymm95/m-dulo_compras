<?php
require_once __DIR__ . '/../models/User.php';

class LoginController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $userModel = new User($this->db);
            $user = $userModel->authenticate($email, $password);
            if ($user) {
                session_start();
                $_SESSION['user_id'] = $user['id'];
                header('Location: ../public/index.php?action=dashboard');
                exit;
            } else {
                $error = "Credenciales incorrectas";
                include __DIR__ . '/../views/login.php';
            }
        } else {
            include __DIR__ . '/../views/login.php';
        }
    }
}
