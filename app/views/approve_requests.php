<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$nombre = $_SESSION['user_name'] ?? 'Nombre';
$apellido = $_SESSION['user_lastname'] ?? 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = $_SESSION['user_role'] ?? '';
$solicitante = $nombre . ' ' . $apellido;

// Incluir archivo de configuración de base de datos
require_once __DIR__ . '/../../config/database.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$aprobaciones = [];
if (!$mysqli->connect_error) {
    if (strtolower($role) === 'auxiliar de compras' || strtolower($role) === 'compras') {
        // Mostrar requerimientos en estado 'creado' para Compras
        $stmt = $mysqli->prepare(
            "SELECT r.*, p.name AS project_name, 
                    CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                    a.estado_aprobacion, a.id AS approval_id
             FROM approvals a
             INNER JOIN requests r ON a.request_id = r.id
             LEFT JOIN projects p ON r.project_id = p.id
             LEFT JOIN users u ON p.director_id = u.id
             WHERE (a.estado_aprobacion = 'creado' OR r.state_id = 1)
             ORDER BY r.fecha DESC"
        );
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $aprobaciones[] = $row;
        }
    }
    else if (strtolower($role) === 'gerente de proyecto' || strtolower($role) === 'jefe de proyecto') {
        // Mostrar requerimientos pendientes para el gerente de proyecto
        $stmt = $mysqli->prepare(
            "SELECT r.*, p.name AS project_name, 
                    CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                    a.estado_aprobacion, a.id AS approval_id
             FROM approvals a
             INNER JOIN requests r ON a.request_id = r.id
             LEFT JOIN projects p ON r.project_id = p.id
             LEFT JOIN users u ON p.director_id = u.id
             WHERE a.project_manager_id = ? 
               AND a.estado_aprobacion = 'pendiente_gerente_proyecto'
               AND r.estado = 'pendiente_gerente_proyecto'
             ORDER BY r.fecha DESC"
        );
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $aprobaciones[] = $row;
        }
    }
    // Mostrar requerimientos pendientes para el gerente general
    elseif (strtolower($role) === 'gerente general') {
        $stmt = $mysqli->prepare(
            "SELECT r.*, p.name AS project_name, 
                    CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                    a.estado_aprobacion, a.id AS approval_id
             FROM approvals a
             INNER JOIN requests r ON a.request_id = r.id
             LEFT JOIN projects p ON r.project_id = p.id
             LEFT JOIN users u ON p.director_id = u.id
             WHERE a.general_manager_id = ? 
               AND a.estado_aprobacion = 'pendiente_gerente_general'
               AND r.estado = 'pendiente_gerente_general'
             ORDER BY r.fecha DESC"
        );
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $aprobaciones[] = $row;
        }
    } else {
        $stmt = $mysqli->prepare(
            "SELECT r.*, p.name AS project_name, 
                    CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                    a.estado_aprobacion, a.id AS approval_id
             FROM approvals a
             INNER JOIN requests r ON a.request_id = r.id
             LEFT JOIN projects p ON r.project_id = p.id
             LEFT JOIN users u ON p.director_id = u.id
             WHERE a.director_id = ? AND a.estado_aprobacion = 'pendiente_director'
             ORDER BY r.fecha DESC"
        );
        $stmt->bind_param('i', $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $aprobaciones[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Solicitudes para Aprobar (Director) | ACEMA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/dashboard.css">
    <link rel="stylesheet" href="../../public/css/approve_requests.css">

</head>

<body>
    <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>

    <main>
        <h2>Solicitudes Pendientes para tu Aprobación</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th style="width: 36px;"></th>
                        <th>N° Requerimiento</th>
                        <th>Proyecto</th>
                        <th>Fecha</th>
                        <th>Director</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aprobaciones as $req): ?>
                        <tr class="clickable-row" data-id="<?= $req['id']; ?>">
                            <td><span class="arrow">&#9654;</span></td>
                            <td><?= htmlspecialchars($req['numero_requerimiento']); ?></td>
                            <td><?= htmlspecialchars($req['project_name']); ?></td>
                            <td><?= htmlspecialchars($req['fecha']); ?></td>
                            <td><?= htmlspecialchars($req['director']); ?></td>
                            <td><?= htmlspecialchars($req['estado_aprobacion']); ?></td>
                            <td>
                                <form method="post" action="/compras/public/index.php?action=approve_requests_action"
                                    class="approval-form" style="display:inline;">
                                    <input type="hidden" name="request_id" value="<?= $req['id']; ?>">
                                    <input type="hidden" name="approval_id" value="<?= $req['approval_id']; ?>">
                                    <?php if (
                                        (strtolower($role) === 'auxiliar de compras' || strtolower($role) === 'compras')
                                        && $req['estado_aprobacion'] === 'creado'
                                    ): ?>
                                        <button type="submit" name="approve" class="btn btn-approve">
                                            <i class="fas fa-check"></i> Pasar a Cotización
                                        </button>
                                    <?php elseif (
                                        (strtolower($role) === 'auxiliar de compras' || strtolower($role) === 'compras')
                                        && $req['estado_aprobacion'] === 'cotizacion'
                                    ): ?>
                                        <!-- Formulario para subir PDFs por ítem -->
                                        <form method="post" action="/compras/public/index.php?action=upload_cotizacion" enctype="multipart/form-data" style="display:inline;">
                                            <input type="hidden" name="request_id" value="<?= $req['id']; ?>">
                                            <?php
                                            // Obtener los ítems de la solicitud
                                            $items = [];
                                            $sql_items = "SELECT id, descripcion FROM request_items WHERE request_id = ?";
                                            if ($stmt_items = $mysqli->prepare($sql_items)) {
                                                $stmt_items->bind_param('i', $req['id']);
                                                $stmt_items->execute();
                                                $result_items = $stmt_items->get_result();
                                                while ($item = $result_items->fetch_assoc()) {
                                                    $items[] = $item;
                                                }
                                            }
                                            foreach ($items as $item): ?>
                                                <div style="margin-bottom:8px;">
                                                    <label>
                                                        <?= htmlspecialchars($item['descripcion']) ?>:
                                                        <input type="file" name="pdf_item_<?= $item['id'] ?>" accept="application/pdf" required>
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                            <button type="submit" name="enviar_cotizacion" class="btn btn-approve">
                                                <i class="fas fa-paper-plane"></i> Enviar Cotización
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <!-- Otros botones de aprobar/rechazar para otros roles y estados -->
                                        <?php if ($req['estado_aprobacion'] !== 'creado' && $req['estado_aprobacion'] !== 'cotizacion'): ?>
                                            <button type="submit" name="approve" class="btn btn-approve">
                                                <i class="fas fa-check"></i> Aprobar
                                            </button>
                                            <button type="submit" name="reject" class="btn btn-reject">
                                                <i class="fas fa-times"></i> Rechazar
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="7" style="padding: 0;">
                                <div class="details-wrapper" id="details-<?= $req['id']; ?>">
                                    <div class="details-content">
                                        <div style="display:flex;gap:24px 40px;">
                                            <div>
                                                <strong>N° Requerimiento:</strong>
                                                <?= htmlspecialchars($req['numero_requerimiento']) ?><br>
                                                <strong>Proyecto:</strong> <?= htmlspecialchars($req['project_name']) ?><br>
                                                <strong>Solicitante:</strong>
                                                <?php
                                                    // Obtener nombre del solicitante
                                                    $solicitante_nombre = '';
                                                    if (!empty($req['requester_id'])) {
                                                        $sql_user = "SELECT first_name, last_name1, last_name2 FROM users WHERE id = ?";
                                                        if ($stmt_user = $mysqli->prepare($sql_user)) {
                                                            $stmt_user->bind_param('i', $req['requester_id']);
                                                            $stmt_user->execute();
                                                            $stmt_user->bind_result($fn, $ln1, $ln2);
                                                            if ($stmt_user->fetch()) {
                                                                $solicitante_nombre = trim($fn . ' ' . $ln1 . ' ' . $ln2);
                                                            }
                                                            $stmt_user->close();
                                                        }
                                                    }
                                                    echo htmlspecialchars($solicitante_nombre);
                                                ?><br>
                                            </div>
                                            <div>
                                                <strong>Director:</strong> <?= htmlspecialchars($req['director']) ?><br>
                                                <strong>Creado:</strong>
                                                <?= htmlspecialchars($req['created_at'] ?? '') ?><br>
                                                <strong>Estado:</strong>
                                                <?= htmlspecialchars($req['estado_aprobacion']) ?><br>
                                            </div>
                                            <div>
                                                <strong>Fecha Director:</strong>
                                                <?= htmlspecialchars($req['fecha_director'] ?? '') ?><br>
                                                <strong>Fecha Gerente Proyecto:</strong>
                                                <?= htmlspecialchars($req['fecha_gerente_proyecto'] ?? '') ?><br>
                                                <strong>Fecha Gerente General:</strong>
                                                <?= htmlspecialchars($req['fecha_gerente_general'] ?? '') ?><br>
                                            </div>
                                        </div>
                                        <?php
                                        $items = [];
                                        $sql_items = "SELECT * FROM request_items WHERE request_id = ?";
                                        if ($stmt_items = $mysqli->prepare($sql_items)) {
                                            $stmt_items->bind_param('i', $req['id']);
                                            $stmt_items->execute();
                                            $result_items = $stmt_items->get_result();
                                            while ($item = $result_items->fetch_assoc()) {
                                                $items[] = $item;
                                            }
                                        }

                                        if (!empty($items)) {
                                            echo '<strong>Ítems de la solicitud:</strong><table class="items-table"><thead><tr>';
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

                                        <?php
                                        // Barra de estado de aprobaciones
                                        $approval = null;
                                        $sql_approval = "SELECT * FROM approvals WHERE request_id = ?";
                                        if ($stmt_approval = $mysqli->prepare($sql_approval)) {
                                            $stmt_approval->bind_param('i', $req['id']);
                                            $stmt_approval->execute();
                                            $result_approval = $stmt_approval->get_result();
                                            $approval = $result_approval->fetch_assoc();
                                        }

                                        $approval_steps = [
                                            1 => ['label' => 'Solicitante', 'key' => 'requester'],
                                            2 => ['label' => 'Director de proyecto', 'key' => 'director'],
                                            3 => ['label' => 'Gerente de proyecto', 'key' => 'project_manager'],
                                            4 => ['label' => 'Gerente general', 'key' => 'general_manager'],
                                        ];

                                        $estado = $approval['estado_aprobacion'] ?? 'pendiente_director';

                                        $step_status = [
                                            'pendiente_director' => 2,
                                            'pendiente_gerente_proyecto' => 3,
                                            'pendiente_gerente_general' => 4,
                                            'aprobado' => 4,
                                            'rechazado' => 0
                                        ];

                                        $current_step = $step_status[$estado] ?? 1;

                                        $fechas = [
                                            2 => $approval['fecha_director'] ?? null,
                                            3 => $approval['fecha_gerente_proyecto'] ?? null,
                                            4 => $approval['fecha_gerente_general'] ?? null,
                                            'rechazo' => $approval['fecha_rechazo'] ?? null,
                                            'aprobacion' => $approval['fecha_aprobacion'] ?? null,
                                        ];
                                        ?>

                                        <div style="margin:18px 0;">
                                            <div style="display:flex;gap:10px;align-items:center;">
                                                <?php foreach ($approval_steps as $role_id => $step): ?>
                                                    <?php
                                                    $active = ($role_id == $current_step && $estado != 'rechazado') ? 'background:#2563eb;color:#fff;' : 'background:#e5e7eb;color:#222;';
                                                    $done = ($role_id < $current_step && $estado != 'rechazado') ? 'background:#22c55e;color:#fff;' : $active;
                                                    $isRejected = ($estado == 'rechazado' && $role_id == $current_step);
                                                    $tooltip = '';
                                                    if ($isRejected && !empty($fechas['rechazo'])) {
                                                        $tooltip = 'title="Rechazado el ' . htmlspecialchars($fechas['rechazo']) . '"';
                                                    } elseif ($role_id < $current_step && !empty($fechas[$role_id])) {
                                                        $tooltip = 'title="Aprobado el ' . htmlspecialchars($fechas[$role_id]) . '"';
                                                    }
                                                    ?>
                                                    <div style="padding:7px 14px;border-radius:18px;<?= $done ?>font-weight:600;min-width:120px;text-align:center;position:relative;cursor:pointer;"
                                                        <?= $tooltip ?>>
                                                        <?= $step['label'] ?>
                                                        <?php if ($isRejected): ?>
                                                            <span style="color:#ef4444;font-weight:bold;">&#10006;</span>
                                                        <?php elseif ($role_id < $current_step && $estado != 'rechazado'): ?>
                                                            <span style="color:#fff;font-weight:bold;">&#10003;</span>
                                                        <?php endif; ?>
                                                        <?php
                                                        // Mostrar debajo la fecha/hora de cada paso en formato colombiano (zona horaria Colombia)
                                                        if (!function_exists('formatColDate')) {
                                                            function formatColDate($fecha) {
                                                                if (!$fecha) return '';
                                                                $dt = new DateTime($fecha, new DateTimeZone('America/Bogota'));
                                                                return $dt->format('d/m/Y h:i A');
                                                            }
                                                        }
                                                        // Usar las fechas del array $fechas para asegurar consistencia
                                                        if ($role_id == 1 && !empty($req['created_at'])) {
                                                            // Usar el campo created_at de la tabla requests
                                                            echo '<div style="font-size:12px;color:#555;">' . formatColDate($req['created_at']) . '</div>';
                                                        } elseif ($role_id == 2 && !empty($fechas[2])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . formatColDate($fechas[2]) . '</div>';
                                                        } elseif ($role_id == 3 && !empty($fechas[3])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . formatColDate($fechas[3]) . '</div>';
                                                        } elseif ($role_id == 4 && !empty($fechas[4])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . formatColDate($fechas[4]) . '</div>';
                                                        }
                                                        if ($isRejected && !empty($fechas['rechazo'])) {
                                                            echo '<div style="font-size:12px;color:#ef4444;">' . formatColDate($fechas['rechazo']) . '</div>';
                                                        }
                                                        // Mostrar fecha/hora de aprobación final si aplica
                                                        if ($estado == 'aprobado' && $role_id == 4 && !empty($fechas['aprobacion'])) {
                                                            echo '<div style="font-size:12px;color:#22c55e;">' . formatColDate($fechas['aprobacion']) . '</div>';
                                                        }
                                                        ?>
                                                    </div>
                                                    <?php if ($role_id !== array_key_last($approval_steps)): ?>
                                                        <span style="font-size:1.5em;color:#888;">&#8594;</span>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                            <!-- Eliminar el bloque de Estado actual -->
                                            <!--
                                            <div style="margin-top:7px;font-size:0.95em;color:#666;">
                                                Estado actual:
                                                <strong style="<?= $estado == 'rechazado' ? 'color:#ef4444;' : '' ?>">
                                                    <?= htmlspecialchars(ucwords(str_replace('_', ' ', $estado))) ?>
                                                </strong>
                                                <?php if ($estado == 'rechazado' && !empty($fechas['rechazo'])): ?>
                                                    <span
                                                        style="color:#ef4444;">(<?= htmlspecialchars($fechas['rechazo']) ?>)</span>
                                                <?php elseif ($estado == 'aprobado' && !empty($fechas['aprobacion'])): ?>
                                                    <span
                                                        style="color:#22c55e;">(<?= htmlspecialchars($fechas['aprobacion']) ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                            -->
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($aprobaciones)): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#999;">No tienes solicitudes registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
        document.querySelectorAll('.clickable-row').forEach(row => {
            row.addEventListener('click', function () {
                const id = this.dataset.id;
                const wrapper = document.getElementById('details-' + id);
                const arrow = this.querySelector('.arrow');
                document.querySelectorAll('.details-wrapper').forEach(el => {
                    if (el !== wrapper) el.classList.remove('open');
                });
                document.querySelectorAll('.arrow').forEach(a => {
                    if (a !== arrow) a.classList.remove('rotate');
                });
                wrapper.classList.toggle('open');
                arrow.classList.toggle('rotate');
            });
        });
    </script>
</body>

</html>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['approve']) || isset($_POST['reject'])) && isset($_POST['approval_id'], $_POST['request_id'])) {
    $approval_id = intval($_POST['approval_id']);
    $request_id = intval($_POST['request_id']);

    // Usar la hora del navegador si viene por POST
    if (!empty($_POST['hora_navegador'])) {
        $now = $_POST['hora_navegador'];
    } else {
        date_default_timezone_set('America/Bogota');
        $now = date('Y-m-d H:i:s');
    }

    // Obtener estado actual de la aprobación
    $check = $mysqli->prepare("SELECT estado_aprobacion FROM approvals WHERE id = ?");
    if ($check === false) {
        die('Error en la consulta: ' . $mysqli->error);
    }
    $check->bind_param('i', $approval_id);
    $check->execute();
    $check->bind_result($estado_actual);
    $check->fetch();
    $check->close();

    // Director aprueba: pasa a gerente de proyecto
    if ($estado_actual === 'pendiente_director' || $estado_actual === 'pendiente_gerencia') {
        $nuevo_estado_aprobacion = 'pendiente_gerente_proyecto';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_director = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('ssi', $nuevo_estado_aprobacion, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'pendiente_gerente_proyecto';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para director
        echo "<script>alert('Solicitud aprobada y enviada al gerente de proyecto.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
    // Gerente de proyecto aprueba: pasa a gerente general
    elseif ($estado_actual === 'pendiente_gerente_proyecto') {
        $nuevo_estado_aprobacion = 'pendiente_gerente_general';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_gerente_proyecto = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('ssi', $nuevo_estado_aprobacion, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'pendiente_gerente_general';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para gerente de proyecto
        echo "<script>alert('Solicitud aprobada y enviada al gerente general.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
    // Gerente general aprueba: estado final aprobado
    elseif ($estado_actual === 'pendiente_gerente_general') {
        $nuevo_estado_aprobacion = 'aprobado';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_gerente_general = ?, fecha_aprobacion = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('sssi', $nuevo_estado_aprobacion, $now, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'aprobado';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para gerente general
        echo "<script>alert('Solicitud aprobada.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
    // Director rechaza
    if (isset($_POST['reject']) && $estado_actual === 'pendiente_director') {
        $nuevo_estado_aprobacion = 'rechazado';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_rechazo = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('ssi', $nuevo_estado_aprobacion, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'rechazado';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para director
        echo "<script>alert('Solicitud rechazada.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
    // Gerente de proyecto rechaza
    elseif (isset($_POST['reject']) && $estado_actual === 'pendiente_gerente_proyecto') {
        $nuevo_estado_aprobacion = 'rechazado';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_rechazo = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('ssi', $nuevo_estado_aprobacion, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'rechazado';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para gerente de proyecto
        echo "<script>alert('Solicitud rechazada.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
    // Gerente general rechaza
    elseif (isset($_POST['reject']) && $estado_actual === 'pendiente_gerente_general') {
        $nuevo_estado_aprobacion = 'rechazado';
        $update_approval = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_rechazo = ?
             WHERE id = ?"
        );
        $update_approval->bind_param('ssi', $nuevo_estado_aprobacion, $now, $approval_id);
        $update_approval->execute();

        $nuevo_estado_request = 'rechazado';
        $update_request = $mysqli->prepare(
            "UPDATE requests SET estado = ? WHERE id = ?"
        );
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Alerta para gerente general
        echo "<script>alert('Solicitud rechazada.');window.location.href='" . $_SERVER['PHP_SELF'] . "';</script>";
        exit;
    }
}
?>
<script>
document.querySelectorAll('.approval-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        // Obtener la hora local del navegador en zona Colombia (America/Bogota)
        // Usar Intl.DateTimeFormat para obtener la hora real de Colombia
        try {
            const colombiaDate = new Date(
                new Date().toLocaleString("en-US", { timeZone: "America/Bogota" })
            );
            const yyyy = colombiaDate.getFullYear();
            const mm = String(colombiaDate.getMonth() + 1).padStart(2, '0');
            const dd = String(colombiaDate.getDate()).padStart(2, '0');
            const hh = String(colombiaDate.getHours()).padStart(2, '0');
            const min = String(colombiaDate.getMinutes()).padStart(2, '0');
            const ss = String(colombiaDate.getSeconds()).padStart(2, '0');
            let input = form.querySelector('input[name="hora_navegador"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'hora_navegador';
                form.appendChild(input);
            }
            input.value = `${yyyy}-${mm}-${dd} ${hh}:${min}:${ss}`;
        } catch (err) {
            // Fallback a UTC-5 si Intl no está disponible
            const now = new Date();
            const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
            const colombiaOffset = -5; // UTC-5
            const colombiaDate = new Date(utc + 3600000 * colombiaOffset);
            const yyyy = colombiaDate.getFullYear();
            const mm = String(colombiaDate.getMonth() + 1).padStart(2, '0');
            const dd = String(colombiaDate.getDate()).padStart(2, '0');
            const hh = String(colombiaDate.getHours()).padStart(2, '0');
            const min = String(colombiaDate.getMinutes()).padStart(2, '0');
            const ss = String(colombiaDate.getSeconds()).padStart(2, '0');
            let input = form.querySelector('input[name="hora_navegador"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'hora_navegador';
                form.appendChild(input);
            }
            input.value = `${yyyy}-${mm}-${dd} ${hh}:${min}:${ss}`;
        }
    });
});
</script>