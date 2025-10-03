<?php
// Incluir archivo de configuración de base de datos
require_once __DIR__ . '/../../config/database.php';

class RequestController
{
    private $db;
    public function __construct($db)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php');
            exit;
        }
        $this->db = $db;
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Asegúrate que los nombres de los campos coincidan con los del formulario HTML
            $request_number = $_POST['numero_requerimiento'] ?? $_POST['request_number'] ?? '';
            $requester_id = $_SESSION['user_id'];
            $project_id = (int)($_POST['project_id'] ?? 0);
            $request_date = $_POST['fecha'] ?? $_POST['request_date'] ?? date('Y-m-d');
            $state_id = isset($_POST['state_id']) ? (int)$_POST['state_id'] : 1;

            // Campos múltiples (detalles del request)
            $description = $_POST['description'] ?? [];
            $unit = $_POST['unit'] ?? [];
            $quantity = $_POST['quantity'] ?? [];
            $expense_type = $_POST['expense_type'] ?? [];
            $delivery_date = $_POST['delivery_date'] ?? [];
            $technical_responsible = $_POST['technical_responsible'] ?? [];
            $technical_lead = $_POST['technical_lead'] ?? [];
            $supplier = $_POST['supplier'] ?? [];
            $required_documentation = $_POST['required_documentation'] ?? [];

            // Guardar cabecera
            $stmt = $this->db->prepare("INSERT INTO requests 
                (request_number, requester_id, project_id, request_date, state_id) 
                VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $request_number,
                $requester_id,
                $project_id,
                $request_date,
                $state_id
            ]);
            $request_id = $this->db->lastInsertId();

            // Guardar historial de estado inicial
            $stmtHist = $this->db->prepare("INSERT INTO state_history 
                (request_id, previous_state_id, new_state_id, changed_by_user_id, changed_at) 
                VALUES (?, NULL, ?, ?, NOW())");
            $stmtHist->execute([
                $request_id,
                $state_id,
                $requester_id
            ]);

            // Obtener responsables del proyecto
            $stmt = $this->db->prepare("SELECT director_id, project_manager_id, general_manager_id 
                                        FROM projects WHERE id = ?");
            $stmt->execute([$project_id]);
            $project = $stmt->fetch(PDO::FETCH_ASSOC);
            $director_id = $project['director_id'] ?? null;
            $project_manager_id = $project['project_manager_id'] ?? null;
            $general_manager_id = $project['general_manager_id'] ?? null;

            // Insertar en approvals con estado inicial
            $approval_status = 'Created';
            $stmt = $this->db->prepare(
                "INSERT INTO approvals 
                (request_id, director_id, project_manager_id, general_manager_id, approval_status) 
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $request_id,
                $director_id,
                $project_manager_id,
                $general_manager_id,
                $approval_status
            ]);

            // Guardar detalles
            $stmtDetail = $this->db->prepare("INSERT INTO request_items 
                (request_id, description, unit, quantity, expense_type, delivery_date, 
                 technical_responsible, technical_lead, supplier, required_documentation)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            for ($i = 0; $i < count($description); $i++) {
                $stmtDetail->execute([
                    $request_id,
                    $description[$i],
                    $unit[$i],
                    $quantity[$i],
                    $expense_type[$i],
                    $delivery_date[$i],
                    $technical_responsible[$i],
                    $technical_lead[$i],
                    $supplier[$i],
                    $required_documentation[$i]
                ]);
            }

            header('Location: index.php?action=create_request&success=1');
            exit;
        }
    }
}
