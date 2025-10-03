<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'Directora de compras') {
    header('Location: index.php');
    exit;
}

$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
$solicitudes = [];
if (!$mysqli->connect_error) {
    // Mostrar solicitudes en estado 'aprobado' para la directora de compras
    $sql = "SELECT r.*, p.name AS project_name, 
                   CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                   a.estado_aprobacion, a.fecha_gerente_general, a.fecha_aprobacion
            FROM approvals a
            INNER JOIN requests r ON a.request_id = r.id
            LEFT JOIN projects p ON r.project_id = p.id
            LEFT JOIN users u ON p.director_id = u.id
            WHERE r.estado = 'aprobado'
            ORDER BY a.fecha_aprobacion DESC";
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
    <title>Solicitudes para Finalizar | Directora de Compras</title>
    <link rel="stylesheet" href="/compras/public/css/dashboard.css">
    <link rel="stylesheet" href="/compras/public/css/approve_requests.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<style>

</style>

<body>
    <?php include __DIR__ . '/partials/navlogin.php'; ?>
    <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
    <main>
        <h2>Solicitudes habilitadas para la Directora de Compras</h2>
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
                    <?php foreach ($solicitudes as $req): ?>
                        <tr class="clickable-row" data-id="<?= $req['id']; ?>">
                            <td><span class="arrow">&#9654;</span></td>
                            <td><?= htmlspecialchars($req['numero_requerimiento']); ?></td>
                            <td><?= htmlspecialchars($req['project_name']); ?></td>
                            <td><?= htmlspecialchars($req['created_at']); ?></td>
                            <td><?= htmlspecialchars($req['director']); ?></td>
                            <td><?= htmlspecialchars($req['estado']); ?></td>
                            <td>
                                <form method="post" action="" style="display:inline;">
                                    <input type="hidden" name="request_id" value="<?= $req['id']; ?>">
                                    <button type="submit" name="to_cotizacion" class="btn btn-approve">
                                        <i class="fas fa-check"></i> Pasar a Cotización
                                    </button>
                                </form>
                                <!-- Mostrar siempre la opción de subir cotizaciones PDF -->
                                <button type="button" class="btn btn-info" onclick="toggleUpload('upload-<?= $req['id']; ?>')">
                                    <i class="fas fa-upload"></i> Subir Cotizaciones PDF
                                </button>
                                <div id="upload-<?= $req['id']; ?>" class="upload-cotizaciones" style="display:none;margin-top:8px;">
                                    <form method="post" action="" enctype="multipart/form-data">
                                        <input type="hidden" name="request_id" value="<?= $req['id']; ?>">
                                        <input type="hidden" name="numero_requerimiento" value="<?= htmlspecialchars($req['numero_requerimiento']); ?>">
                                        <div style="display:flex;gap:10px;align-items:center;">
                                            <label>
                                                <span class="btn btn-info"><i class="fas fa-upload"></i> Cotización 1</span>
                                                <input type="file" name="cotizaciones_pdf[]" accept="application/pdf" style="display:none;" required>
                                            </label>
                                            <label>
                                                <span class="btn btn-info"><i class="fas fa-upload"></i> Cotización 2</span>
                                                <input type="file" name="cotizaciones_pdf[]" accept="application/pdf" style="display:none;" required>
                                            </label>
                                            <label>
                                                <span class="btn btn-info"><i class="fas fa-upload"></i> Cotización 3</span>
                                                <input type="file" name="cotizaciones_pdf[]" accept="application/pdf" style="display:none;" required>
                                            </label>
                                        </div>
                                        <small>Puedes subir hasta 3 archivos PDF, uno por botón.</small>
                                        <button type="submit" name="upload_cotizaciones" class="btn btn-approve" style="margin-top:8px;">
                                            <i class="fas fa-upload"></i> Subir PDF(s)
                                        </button>
                                    </form>
                                    <script>
                                    // Mostrar el nombre del archivo seleccionado en el botón (opcional)
                                    document.querySelectorAll('#upload-<?= $req['id']; ?> input[type="file"]').forEach(function(input, idx) {
                                        input.addEventListener('change', function() {
                                            if (this.files.length > 0) {
                                                this.previousElementSibling.innerHTML = '<i class="fas fa-upload"></i> ' + this.files[0].name;
                                            }
                                        });
                                    });
                                    </script>
                                    <?php
                                    $cot_dir = __DIR__ . '/../../uploads/cotizaciones/' . $req['numero_requerimiento'];
                                    if (is_dir($cot_dir)) {
                                        $files = array_diff(scandir($cot_dir), ['.', '..']);
                                        if (count($files) > 0) {
                                            echo '<div style="margin-top:5px;font-size:0.95em;">Cotizaciones subidas:<ul style="margin:0;padding-left:18px;">';
                                            foreach ($files as $file) {
                                                $url = '/compras/uploads/cotizaciones/' . rawurlencode($req['numero_requerimiento']) . '/' . rawurlencode($file);
                                                echo '<li><a href="' . $url . '" target="_blank">' . htmlspecialchars($file) . '</a></li>';
                                            }
                                            echo '</ul></div>';
                                        }
                                    }
                                    ?>
                                </div>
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
                                        // Globos de flujo de aprobaciones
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
                                                    // Si está aprobado y es el último globo, color verde
                                                    if ($estado === 'aprobado' && $role_id == 4) {
                                                        $globo_style = 'background:#22c55e;color:#fff;';
                                                    } else {
                                                        $active = ($role_id == $current_step && $estado != 'rechazado') ? 'background:#2563eb;color:#fff;' : 'background:#e5e7eb;color:#222;';
                                                        $globo_style = ($role_id < $current_step && $estado != 'rechazado') ? 'background:#22c55e;color:#fff;' : $active;
                                                    }
                                                    $isRejected = ($estado == 'rechazado' && $role_id == $current_step);
                                                    $isAprobadoFinal = ($estado === 'aprobado' && $role_id == 4);
                                                    $tooltip = '';
                                                    if ($role_id == 1 && !empty($req['created_at'])) {
                                                        $tooltip = 'title="Solicitado el ' . htmlspecialchars($req['created_at']) . '"';
                                                    } elseif ($role_id == 2 && !empty($fechas[2])) {
                                                        $tooltip = 'title="Aprobado por Director el ' . htmlspecialchars($fechas[2]) . '"';
                                                    } elseif ($role_id == 3 && !empty($fechas[3])) {
                                                        $tooltip = 'title="Aprobado por Gerente de Proyecto el ' . htmlspecialchars($fechas[3]) . '"';
                                                    } elseif ($role_id == 4 && !empty($fechas[4])) {
                                                        $tooltip = 'title="Aprobado por Gerente General el ' . htmlspecialchars($fechas[4]) . '"';
                                                    }
                                                    if ($isRejected && !empty($fechas['rechazo'])) {
                                                        $tooltip = 'title="Rechazado el ' . htmlspecialchars($fechas['rechazo']) . '"';
                                                    }
                                                    ?>
                                                    <div style="padding:7px 14px;border-radius:18px;<?= $globo_style ?>font-weight:600;min-width:120px;text-align:center;position:relative;cursor:pointer;"
                                                        <?= $tooltip ?>>
                                                        <?= $step['label'] ?>
                                                        <?php if ($isRejected): ?>
                                                            <span style="color:#ef4444;font-weight:bold;">&#10006;</span>
                                                        <?php elseif ($role_id < $current_step && $estado != 'rechazado'): ?>
                                                            <span style="color:#fff;font-weight:bold;">&#10003;</span>
                                                        <?php elseif ($isAprobadoFinal): ?>
                                                            <span style="color:#fff;font-weight:bold;">&#10003;</span>
                                                        <?php endif; ?>
                                                        <?php
                                                        // Mostrar debajo la fecha/hora de cada paso
                                                        if ($role_id == 1 && !empty($req['created_at'])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . htmlspecialchars($req['created_at']) . '</div>';
                                                        } elseif ($role_id == 2 && !empty($fechas[2])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . htmlspecialchars($fechas[2]) . '</div>';
                                                        } elseif ($role_id == 3 && !empty($fechas[3])) {
                                                            echo '<div style="font-size:12px;color:#555;">' . htmlspecialchars($fechas[3]) . '</div>';
                                                        } elseif ($role_id == 4 && !empty($fechas[4])) {
                                                            // Si está aprobado, mostrar la fecha en verde
                                                            if ($isAprobadoFinal && !empty($fechas['aprobacion'])) {
                                                                echo '<div style="font-size:12px;color:#474747;">' . htmlspecialchars($fechas['aprobacion']) . '</div>';
                                                            } else {
                                                                echo '<div style="font-size:12px;color:#555;">' . htmlspecialchars($fechas[4]) . '</div>';
                                                            }
                                                        }
                                                        if ($isRejected && !empty($fechas['rechazo'])) {
                                                            echo '<div style="font-size:12px;color:#ef4444;">' . htmlspecialchars($fechas['rechazo']) . '</div>';
                                                        }
                                                        ?>
                                                    </div>
                                                    <?php if ($role_id !== array_key_last($approval_steps)): ?>
                                                        <span style="font-size:1.5em;color:#888;">&#8594;</span>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($solicitudes)): ?>
                        <tr>
                            <td colspan="7" style="text-align:center; color:#999;">No hay solicitudes habilitadas para
                                finalizar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <script>
function toggleUpload(id) {
    var el = document.getElementById(id);
    if (el.style.display === 'none' || el.style.display === '') {
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
    }
}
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
    <?php
    // Acción para cambiar el estado a 'cotizacion'
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['to_cotizacion'], $_POST['request_id'])) {
        $request_id = intval($_POST['request_id']);
        $update = $mysqli->prepare("UPDATE requests SET estado = 'cotizacion' WHERE id = ?");
        $update->bind_param('i', $request_id);
        $update->execute();
        $update->close();

        // No redireccionar ni salir, solo actualizar el estado en el array $solicitudes
        foreach ($solicitudes as &$sol) {
            if ($sol['id'] == $request_id) {
                $sol['estado'] = 'cotizacion';
            }
        }
        unset($sol);
        // Mostrar el botón de subir PDF automáticamente
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                alert('El requerimiento ha sido pasado a cotización. Ahora puedes subir los PDF de cotizaciones.');
                var btn = document.querySelector('button[onclick=\"toggleUpload(\\'upload-{$request_id}\\')\"]');
                if(btn) btn.style.display = '';
                var uploadDiv = document.getElementById('upload-{$request_id}');
                if(uploadDiv) uploadDiv.style.display = 'block';
            });
        </script>";
        // No exit;
    }

    // Subida de archivos PDF de cotizaciones
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_cotizaciones'], $_POST['request_id'], $_POST['numero_requerimiento'])) {
        $numero_requerimiento = preg_replace('/[^A-Za-z0-9_\-]/', '', $_POST['numero_requerimiento']);
        $upload_dir = __DIR__ . '/../../uploads/cotizaciones/' . $numero_requerimiento;
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $files_uploaded = 0;
        $max_files = 3;
        if (!empty($_FILES['cotizaciones_pdf']['name'][0])) {
            $total_files = count($_FILES['cotizaciones_pdf']['name']);
            if ($total_files > $max_files) {
                echo "<script>alert('Solo puedes subir hasta 3 cotizaciones.');window.location.href=window.location.href;</script>";
                exit;
            }
            foreach ($_FILES['cotizaciones_pdf']['tmp_name'] as $idx => $tmp_name) {
                $name = basename($_FILES['cotizaciones_pdf']['name'][$idx]);
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if ($ext === 'pdf') {
                    $dest = $upload_dir . '/' . uniqid() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '', $name);
                    if (move_uploaded_file($tmp_name, $dest)) {
                        $files_uploaded++;
                    }
                }
            }
        }
        if ($files_uploaded > 0) {
            echo "<script>alert('Se subieron $files_uploaded archivo(s) de cotización.');window.location.href=window.location.href;</script>";
        } else {
            echo "<script>alert('No se subieron archivos. Solo se permiten PDFs.');window.location.href=window.location.href;</script>";
        }
        exit;
    }
    ?>
</body>

</html>