<?php
// Modelo User: maneja la autenticación de usuarios contra la base de datos
class User {
    private $db;

    // Recibe la conexión PDO en el constructor
    public function __construct($db) {
        $this->db = $db;
    }

    // Autentica un usuario por email y password, incluyendo el nombre del rol
    public function authenticate($email, $password) {
        // Busca el usuario junto con el nombre del rol
        $stmt = $this->db->prepare("
            SELECT u.*, r.name AS role_name
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE u.email = ?
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica si el usuario está activo
        if ($user && isset($user['active']) && $user['active'] == 0) {
            return false;
        }

        // Verifica el password usando password_verify
        if ($user && password_verify($password, $user['password'])) {
            return $user; // ← Incluye ahora 'role_name'
        }

        return false;
    }

    // Registra un nuevo usuario de forma segura
    public function register($first_name, $last_name1, $last_name2, $email, $password, $id_number, $role_id) {
        $first_name = trim($first_name);
        $last_name1 = trim($last_name1);
        $last_name2 = trim($last_name2);
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);
        $id_number = trim($id_number);
        $role_id = (int)$role_id;

        if (!$first_name || !$last_name1 || !$email || !$password || !$id_number || !$role_id) {
            return false;
        }

        // Verificar si el email ya existe
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO users (first_name, last_name1, last_name2, email, password, id_number, role_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            htmlspecialchars($first_name),
            htmlspecialchars($last_name1),
            htmlspecialchars($last_name2),
            $email,
            $hash,
            htmlspecialchars($id_number),
            $role_id
        ]);
    }

    // Obtiene todos los usuarios con sus roles
    public function getAll() {
        $stmt = $this->db->query(
            "SELECT u.id, u.first_name, u.last_name1, u.last_name2, u.email, u.id_number, r.name AS role, u.active
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $first_name, $last_name1, $last_name2, $email, $id_number, $role_id) {
        $stmt = $this->db->prepare(
            "UPDATE users SET first_name=?, last_name1=?, last_name2=?, email=?, id_number=?, role_id=? WHERE id=?"
        );
        return $stmt->execute([
            $first_name, $last_name1, $last_name2, $email, $id_number, $role_id, $id
        ]);
    }

    public function resetPassword($id, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password=? WHERE id=?");
        return $stmt->execute([$hash, $id]);
    }

    public function setActive($id, $active) {
        $stmt = $this->db->prepare("UPDATE users SET active=? WHERE id=?");
        return $stmt->execute([$active, $id]);
    }
}
?>
