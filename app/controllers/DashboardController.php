<?php
class DashboardController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            echo "Access denied";
            exit;
        }
        // Obtener el nombre, apellido y rol del usuario autenticado
        $stmt = $this->db->prepare(
            "SELECT u.first_name, u.last_name1, r.name AS role FROM users u JOIN roles r ON u.role_id = r.id WHERE u.id = ?"
        );
        $stmt->execute([$_SESSION['user_id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $role = $row ? $row['role'] : '';
        $_SESSION['user_name'] = $row ? $row['first_name'] : '';
        $_SESSION['user_lastname'] = $row ? $row['last_name1'] : '';
        include __DIR__ . '/../views/dashboard.php';
    }
}
