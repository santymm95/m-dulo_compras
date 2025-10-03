<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: /compras/public/index.php');
    exit;
}

$nombre = $_SESSION['user_name'] ?? 'Nombre';
$apellido = $_SESSION['user_lastname'] ?? 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = $_SESSION['user_role'] ?? '';
$current_action = isset($_GET['action']) ? $_GET['action'] : 'all_requests';

$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
$solicitudes = [];
if (!$mysqli->connect_error) {
    $sql = "SELECT 
                r.id, r.numero_requerimiento, r.fecha, r.created_at, 
                CONCAT(su.first_name, ' ', su.last_name1, ' ', su.last_name2) AS solicitante,
                p.name AS project_name,
                CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                a.estado_aprobacion,
                a.fecha_director, a.fecha_gerente_proyecto, a.fecha_gerente_general, a.fecha_rechazo, a.fecha_aprobacion
            FROM requests r
            LEFT JOIN users su ON r.requester_id = su.id
            LEFT JOIN projects p ON r.project_id = p.id
            LEFT JOIN users u ON p.director_id = u.id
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
    <title>Todas las Solicitudes | ACEMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
     
    <link rel="stylesheet" href="../../public/css/all_requests.css">
    <link rel="stylesheet" href="../../public/css/dashboard.css">
    

   
</head>

<body>
    <?php include __DIR__ . './partials/layout_nav_sidebar.php'; ?>

    <main>
        <h2>Todas las Solicitudes</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 36px;"></th>
                        <th>N° Req.</th>
                        <th>Solicitante</th>
                        <th>Proyecto</th>
                        <th>Fecha</th>
                        <th>Director</th>
                        <th>Estado</th>
                        <th>F. Director</th>
                        <th>F. Gerente Proy.</th>
                        <th>F. Gerente Gral.</th>
                        <th>F. Rechazo</th>
                        <th>F. Aprobación</th>
                        <!-- <th>Acción</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudes as $s): ?>
                        <tr class="clickable-row" data-id="<?= $s['id']; ?>">
                            <td><span class="arrow">&#9654;</span></td>
                            <td><?= htmlspecialchars($s['numero_requerimiento']) ?></td>
                            <td><?= htmlspecialchars($s['solicitante']) ?></td>
                            <td><?= htmlspecialchars($s['project_name']) ?></td>
                            <td><?= htmlspecialchars($s['fecha']) ?></td>
                            <td><?= htmlspecialchars($s['director']) ?></td>
                            <td class="estado"><?= htmlspecialchars($s['estado_aprobacion']) ?></td>
                            <td><?= htmlspecialchars($s['fecha_director'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_gerente_proyecto'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_gerente_general'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_rechazo'] ?? '') ?></td>
                            <td><?= htmlspecialchars($s['fecha_aprobacion'] ?? '') ?></td>
                            <!-- <td>
            <a href="view_request.php?id=<?= $s['id'] ?>" class="btn"><i class="fas fa-eye"></i> Ver</a>
          </td> -->
                        </tr>
                        <tr>
                            <td colspan="13" style="padding: 0;">
                                <div class="details-wrapper" id="details-<?= $s['id']; ?>"
                                    style="max-height:0;overflow:hidden;transition:max-height 0.4s;">
                                    <div class="details-content">
                                        <div style="display:flex;flex-wrap:wrap;gap:24px 40px;">
                                            <div>
                                                <strong>N° Requerimiento:</strong>
                                                <?= htmlspecialchars($s['numero_requerimiento']) ?><br>
                                                <strong>Solicitante:</strong> <?= htmlspecialchars($s['solicitante']) ?><br>
                                                <strong>Proyecto:</strong> <?= htmlspecialchars($s['project_name']) ?><br>
                                                <strong>Fecha:</strong> <?= htmlspecialchars($s['fecha']) ?><br>
                                                <strong>Creado:</strong> <?= htmlspecialchars($s['created_at'] ?? '') ?><br>
                                            </div>
                                            <div>
                                                <strong>Estado:</strong>
                                                <?= htmlspecialchars($s['estado_aprobacion']) ?><br>
                                                <strong>Director:</strong> <?= htmlspecialchars($s['director']) ?><br>
                                                <strong>Fecha Director:</strong>
                                                <?= htmlspecialchars($s['fecha_director'] ?? '') ?><br>
                                                <strong>Fecha Gerente Proyecto:</strong>
                                                <?= htmlspecialchars($s['fecha_gerente_proyecto'] ?? '') ?><br>
                                                <strong>Fecha Gerente General:</strong>
                                                <?= htmlspecialchars($s['fecha_gerente_general'] ?? '') ?><br>
                                            </div>
                                        </div>
                                        <?php
                                        // Mostrar ítems de la solicitud
                                        $items = [];
                                        $sql_items = "SELECT * FROM request_items WHERE request_id = ?";
                                        if ($stmt_items = $mysqli->prepare($sql_items)) {
                                            $stmt_items->bind_param('i', $s['id']);
                                            $stmt_items->execute();
                                            $result_items = $stmt_items->get_result();
                                            while ($item = $result_items->fetch_assoc()) {
                                                $items[] = $item;
                                            }
                                        }
                                        if (!empty($items)) {
                                            echo '<hr><strong>Ítems de la solicitud:</strong><table class="items-table"><thead><tr>';
                                            foreach (array_keys($items[0]) as $col) {
                                                if (strtolower($col) === 'id' || strtolower($col) === 'request_id')
                                                    continue;
                                                echo '<th>' . htmlspecialchars(ucwords(str_replace('_', ' ', $col))) . '</th>';
                                            }
                                            echo '</tr></thead><tbody>';
                                            foreach ($items as $item) {
                                                echo '<tr>';
                                                foreach ($item as $col => $valor) {
                                                    if (strtolower($col) === 'id' || strtolower($col) === 'request_id')
                                                        continue;
                                                    echo '<td>' . htmlspecialchars($valor) . '</td>';
                                                }
                                                echo '</tr>';
                                            }
                                            echo '</tbody></table>';
                                        } else {
                                            echo '<hr><em>No hay ítems registrados para esta solicitud.</em>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($solicitudes)): ?>
                        <tr>
                            <td colspan="13" style="text-align:center; color:#999;">No hay solicitudes registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        // Ocultar detalles al inicio
        document.querySelectorAll('.details-wrapper').forEach(el => {
            el.classList.remove('open');
            el.style.maxHeight = '0';
        });

        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', function () {
                const id = this.dataset.id;
                const wrapper = document.getElementById('details-' + id);
                const arrow = this.querySelector('.arrow');
                // Ocultar otros abiertos
                document.querySelectorAll('.details-wrapper').forEach(el => {
                    if (el !== wrapper) {
                        el.classList.remove('open');
                        el.style.maxHeight = '0';
                    }
                });
                document.querySelectorAll('.arrow').forEach(a => {
                    if (a !== arrow) a.classList.remove('rotate');
                });
                if (wrapper.classList.contains('open')) {
                    wrapper.classList.remove('open');
                    wrapper.style.maxHeight = '0';
                } else {
                    wrapper.classList.add('open');
                    wrapper.style.maxHeight = wrapper.scrollHeight + 'px';
                }
                arrow.classList.toggle('rotate');
            });
        });
    </script>
</body>

</html>