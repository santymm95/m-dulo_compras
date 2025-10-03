<?php
class Project
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO projects (name, director_id, project_manager_id, general_manager_id) VALUES (:name, :director_id, :project_manager_id, :general_manager_id)";
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':name' => $data['name'],
            ':director_id' => $data['director_id'],
            ':project_manager_id' => $data['project_manager_id'],
            ':general_manager_id' => $data['general_manager_id']
        ]);
        return $result;
    }
}
// SUGERENCIA: Para evitar duplicados al refrescar, usa PRG (Post/Redirect/Get) en el controlador después de guardar.
// Ejemplo en el controlador después de guardar exitosamente:
// header('Location: index.php?action=create_project&success=1'); exit;

