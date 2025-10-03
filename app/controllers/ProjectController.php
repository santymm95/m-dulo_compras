<?php
require_once __DIR__ . '/../models/Project.php';

class ProjectController
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create()
    {
        // Obtener usuarios activos para los selects
        $users = [];
        $sql = "SELECT id, CONCAT(first_name, ' ', last_name1, ' ', last_name2) AS full_name FROM users WHERE active = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($result as $row) {
            $users[] = $row;
        }
        // Variables para mantener los datos del formulario y mensajes
        $formData = [];
        $errorMsg = '';
        $successMsg = '';
        include __DIR__ . '/../views/create_project.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $director_id = isset($_POST['director_id']) && is_numeric($_POST['director_id']) ? (int) $_POST['director_id'] : null;
            $project_manager_id = isset($_POST['project_manager_id']) && is_numeric($_POST['project_manager_id']) ? (int) $_POST['project_manager_id'] : null;
            $general_manager_id = isset($_POST['general_manager_id']) && is_numeric($_POST['general_manager_id']) ? (int) $_POST['general_manager_id'] : null;

            $formData = [
                'name' => $name,
                'director_id' => $director_id,
                'project_manager_id' => $project_manager_id,
                'general_manager_id' => $general_manager_id
            ];

            if ($name && $director_id && $project_manager_id && $general_manager_id) {
                $projectModel = new Project($this->db);
                $success = $projectModel->create([
                    'name' => $name,
                    'director_id' => $director_id,
                    'project_manager_id' => $project_manager_id,
                    'general_manager_id' => $general_manager_id
                ]);

                if ($success) {
                    // PRG: Redirigir tras guardar para evitar duplicados al refrescar
                    header('Location: index.php?action=create_project&success=1');
                    exit;
                } else {
                    $errorMsg = "Error al guardar el proyecto en la base de datos.";
                    $successMsg = '';
                }
            } else {
                $errorMsg = "Por favor, complete todos los campos requeridos.";
                $successMsg = '';
            }

            // Obtener usuarios activos para los selects
            $users = [];
            $sql = "SELECT id, CONCAT(first_name, ' ', last_name1, ' ', last_name2) AS full_name FROM users WHERE active = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row) {
                $users[] = $row;
            }
            include __DIR__ . '/../views/create_project.php';
        }
    }
}

