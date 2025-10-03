<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: /compras/public/index.php');
    exit;
}

$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
$solicitudes = [];
if (!$mysqli->connect_error) {
    $sql = "SELECT 
                r.id, r.numero_requerimiento, r.fecha, r.created_at, 
                CONCAT(su.first_name, ' ', su.last_name1, ' ', su.last_name2) AS solicitante,
                p.name AS project_name,
                a.estado_aprobacion,
                a.fecha_solicitud, a.fecha_cotizacion, a.fecha_aprobacion_ingenieria, a.fecha_director, a.fecha_gerente_proyecto, a.fecha_gerente_general, a.fecha_aprobacion
            FROM requests r
            LEFT JOIN users su ON r.requester_id = su.id
            LEFT JOIN projects p ON r.project_id = p.id
            LEFT JOIN approvals a ON a.request_id = r.id
            ORDER BY r.fecha DESC";
    $result = $mysqli->query($sql);
    while ($row = $result->fetch_assoc()) {
        $solicitudes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado del Requerimiento | ACEMA</title>
    <link rel="stylesheet" href="../../public/css/all_requests.css">
    <link rel="stylesheet" href="../../public/css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
    <main>
        <h2>Estado del Requerimiento</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>N° Req.</th>
                        <th>Solicitante</th>
                        <th>Proyecto</th>
                        <th>Creado</th>
                        <th>Estado</th>
                        <th>F. Creación</th>
                        <th>F. Cotización</th>
                        <th>F. Aprob. Ingeniería</th>
                        <th>F. Director</th>
                        <th>F. Gerente Proy.</th>
                        <th>F. Gerente Gral.</th>
                        <th>F. Aprobación Final</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudes as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['numero_requerimiento']) ?></td>
                            <td><?= htmlspecialchars($s['solicitante']) ?></td>
                            <td><?= htmlspecialchars($s['project_name']) ?></td>
                            <td><?= htmlspecialchars($s['created_at']) ?></td>
                            <td><?= htmlspecialchars($s['estado_aprobacion']) ?></td>
                            <td><?= htmlspecialchars($s['fecha_solicitud'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_cotizacion'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_aprobacion_ingenieria'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_director'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_gerente_proyecto'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_gerente_general'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_aprobacion'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($solicitudes)): ?>
                        <tr>
                            <td colspan="12" style="text-align:center; color:#999;">No hay requerimientos registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
