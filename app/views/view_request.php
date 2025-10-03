<?php
session_start();
$nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
$apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
$request = null;
$items = [];
if ($id && !$mysqli->connect_error) {
    $stmt = $mysqli->prepare("SELECT * FROM requests WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $request = $result->fetch_assoc();

    $stmt2 = $mysqli->prepare("SELECT * FROM request_items WHERE request_id = ?");
    $stmt2->bind_param('i', $id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    while ($row = $result2->fetch_assoc()) {
        $items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalle de Solicitud | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/view_request.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
<div class="dashboard-container">
  <main>
    <h2>Detalle de Solicitud</h2>
    <?php if ($request): ?>
        <table style="width:100%;max-width:700px;margin-bottom:20px;border:none;">
            <tr>
                <td style="width:33%;padding:8px 10px;">
                    <strong>N° Requerimiento:</strong><br>
                    <?php echo htmlspecialchars($request['numero_requerimiento']); ?>
                </td>
                <td style="width:33%;padding:8px 10px;">
                    <strong>Solicitante:</strong><br>
                    <?php echo htmlspecialchars($request['solicitante']); ?>
                </td>
                <td style="width:33%;padding:8px 10px;">
                    <strong>Proyecto:</strong><br>
                    <?php echo htmlspecialchars($request['project_name']); ?>
                </td>
            </tr>
            <tr>
                <td style="width:33%;padding:8px 10px;">
                    <strong>Fecha:</strong><br>
                    <?php echo htmlspecialchars($request['fecha']); ?>
                </td>
                <td style="width:33%;padding:8px 10px;">
                    <strong>Director:</strong><br>
                    <?php echo htmlspecialchars($request['director']); ?>
                </td>
                <td style="width:33%;padding:8px 10px;">
                    <strong>Creado:</strong><br>
                    <?php echo htmlspecialchars($request['created_at']); ?>
                </td>
            </tr>
        </table>
        <h3>Ítems de la Solicitud</h3>
        <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:#fff;">
            <thead>
                <tr style="background:#f4f6f8;">
                    <th>Descripción</th>
                    <th>Unidad</th>
                    <th>Cantidad</th>
                    <th>Tipo gasto</th>
                    <th>F. llegada</th>
                    <th>Resp. técnico</th>
                    <th>Líder téc.</th>
                    <th>Proveedor</th>
                    <th>Documentación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['descripcion']); ?></td>
                    <td><?php echo htmlspecialchars($item['unidad_metrica']); ?></td>
                    <td><?php echo htmlspecialchars($item['cantidad']); ?></td>
                    <td><?php echo htmlspecialchars($item['tipo_gasto']); ?></td>
                    <td><?php echo htmlspecialchars($item['fecha_llegada']); ?></td>
                    <td><?php echo htmlspecialchars($item['responsable_tecnico']); ?></td>
                    <td><?php echo htmlspecialchars($item['lider_tecnico']); ?></td>
                    <td><?php echo htmlspecialchars($item['proveedor']); ?></td>
                    <td><?php echo htmlspecialchars($item['documentacion_requerida']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($items)): ?>
                <tr>
                    <td colspan="9" style="text-align:center;color:#888;">No hay ítems registrados.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    <?php else: ?>
        <div style="color:#ef4444;">Solicitud no encontrada.</div>
    <?php endif; ?>
    <div style="margin-top:20px;">
        <a href="index.php?action=my_requests" class="btn back-btn"><i class="fas fa-arrow-left"></i> Volver a Mis Solicitudes</a>
    </div>
    <style>
    .back-btn {
        display: inline-block;
        text-decoration: none;
        color: #215ba0 !important;
        padding: 10px 22px;
        font-weight: 600;
    
    }
    .back-btn i {
        margin-right: 7px;
    }
    .back-btn:hover {
         text-decoration: underline;
    }
    .back-btn:hover {
        text-decoration: underline;
    }
    </style>
  </main>
</div>
</body>
</html>