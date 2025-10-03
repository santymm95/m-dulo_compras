<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        $userModel = new User($this->db);
        $users = $userModel->getAll();
        include __DIR__ . '/../views/users.php';
    }

    public function add() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        $error = null;
        $success = null;

        // Solo obtenemos los roles
        $roles = $this->db->query("SELECT id, name FROM roles")->fetchAll(PDO::FETCH_ASSOC);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'] ?? '';
            $last_name1 = $_POST['last_name1'] ?? '';
            $last_name2 = $_POST['last_name2'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $id_number = $_POST['id_number'] ?? '';
            $role_id = $_POST['role_id'] ?? '';

            $userModel = new User($this->db);
            $result = $userModel->register($first_name, $last_name1, $last_name2, $email, $password, $id_number, $role_id);
            
            if ($result) {
                $success = "Usuario creado correctamente.";
            } else {
                $error = "Error al crear usuario. ¿El email ya existe?";
            }
        }

        include __DIR__ . '/../views/add_user.php';
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        $error = null;
        $success = null;
        $userModel = new User($this->db);
        $roles = $this->db->query("SELECT id, name FROM roles")->fetchAll(PDO::FETCH_ASSOC);

        $id = $_GET['id'] ?? null;
        if (!$id) {
            $error = "Usuario no encontrado.";
            include __DIR__ . '/../views/edit_user.php';
            return;
        }

        $user = $userModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'] ?? '';
            $last_name1 = $_POST['last_name1'] ?? '';
            $last_name2 = $_POST['last_name2'] ?? '';
            $email = $_POST['email'] ?? '';
            $id_number = $_POST['id_number'] ?? '';
            $role_id = $_POST['role_id'] ?? '';

            $result = $userModel->update($id, $first_name, $last_name1, $last_name2, $email, $id_number, $role_id);
            if ($result) {
                $success = "Usuario actualizado correctamente.";
                $user = $userModel->getById($id);
            } else {
                $error = "Error al actualizar usuario.";
            }
        }

        include __DIR__ . '/../views/edit_user.php';
    }

    public function resetPassword() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        $error = null;
        $success = null;
        $userModel = new User($this->db);
        $id = $_GET['id'] ?? null;

        if (!$id) {
            $error = "Usuario no encontrado.";
            include __DIR__ . '/../views/reset_password.php';
            return;
        }

        $user = $userModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = $_POST['password'] ?? '';
            $result = $userModel->resetPassword($id, $password);
            if ($result) {
                $success = "Contraseña restablecida correctamente.";
            } else {
                $error = "Error al restablecer la contraseña.";
            }
        }

        include __DIR__ . '/../views/reset_password.php';
    }

    public function toggle() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }

        $id = $_GET['id'] ?? null;
        $active = isset($_GET['active']) ? (int)$_GET['active'] : null;

        if ($id !== null && $active !== null) {
            $userModel = new User($this->db);
            $userModel->setActive($id, $active);
        }

        header('Location: index.php?action=users');
        exit;
    }
}
