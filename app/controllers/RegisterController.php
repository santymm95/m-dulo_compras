<?php
require_once __DIR__ . '/../models/User.php';

class RegisterController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function register() {
        $error = null;
        $success = null;

        // Verifica que la conexión sea PDO
        if (!($this->db instanceof PDO)) {
            die("Error: La conexión a la base de datos no es PDO.");
        }

        // Obtener roles y cargos de la base de datos
        try {
            $rolesStmt = $this->db->query("SELECT id, name FROM roles");
            $roles = $rolesStmt ? $rolesStmt->fetchAll(PDO::FETCH_ASSOC) : [];
            $positionsStmt = $this->db->query("SELECT id, name FROM positions");
            $positions = $positionsStmt ? $positionsStmt->fetchAll(PDO::FETCH_ASSOC) : [];
        } catch (Exception $e) {
            $roles = [];
            $positions = [];
            $error = "Error al obtener roles o cargos: " . $e->getMessage();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'] ?? '';
            $last_name1 = $_POST['last_name1'] ?? '';
            $last_name2 = $_POST['last_name2'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $id_number = $_POST['id_number'] ?? '';
            $role_id = $_POST['role_id'] ?? '';
            $position_id = $_POST['position_id'] ?? '';

            $userModel = new User($this->db);
            $result = $userModel->register($first_name, $last_name1, $last_name2, $email, $password, $id_number, $role_id, $position_id);
            if ($result) {
                $success = "Usuario registrado correctamente.";
            } else {
                $error = "Error al registrar usuario. ¿El email ya existe?";
            }
        }
        include __DIR__ . '/../views/register.php';
    }
}

