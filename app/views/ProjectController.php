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
        include __DIR__ . '/../views/create_project.php';
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            // No guardar director_id
            if ($name) {
                $projectModel = new Project($this->db);
                $projectModel->create([
                    'name' => $name,
                    'description' => $description
                ]);
                header('Location: index.php?action=users&success=1');
                exit;
            } else {
                header('Location: index.php?action=create_project&error=1');
                exit;
            }
        }
    }
}

   
