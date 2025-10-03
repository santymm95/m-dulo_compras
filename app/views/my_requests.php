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
$mis_solicitudes = [];
$estados = [];
if (!$mysqli->connect_error) {
    // Obtener estados desde la tabla states
    $result_states = $mysqli->query("SELECT id, name FROM states ORDER BY id ASC");
    while ($row = $result_states->fetch_assoc()) {
        $estados[$row['id']] = $row['name'];
    }

    $stmt = $mysqli->prepare(
        "SELECT r.*, p.name AS project_name, 
                CONCAT(u.first_name, ' ', u.last_name1, ' ', u.last_name2) AS director,
                a.estado_aprobacion,
                a.fecha_director, a.fecha_gerente_proyecto, a.fecha_gerente_general, a.fecha_rechazo, a.fecha_aprobacion,
                r.fecha AS fecha_solicitud
         FROM requests r
         LEFT JOIN projects p ON r.project_id = p.id
         LEFT JOIN users u ON p.director_id = u.id
         LEFT JOIN approvals a ON a.request_id = r.id
         WHERE r.requester_id = ?"
    );
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $mis_solicitudes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Solicitudes | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/my_requests.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
 
</head>
<body>
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>

<main>
  <h2>Mis Solicitudes</h2>
  <div style="overflow-x:auto;">
    <table>
      <thead>
        <tr>
          <th style="width: 36px;"></th>
          <th>N° Requerimiento</th>
          <th>Proyecto</th>
          <th>Fecha</th>
          <th>Director</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($mis_solicitudes as $req): ?>
        <tr class="clickable-row" data-id="<?= $req['id']; ?>">
          <td><span class="arrow">&#9654;</span></td>
          <td><?= htmlspecialchars($req['numero_requerimiento']); ?></td>
          <td><?= htmlspecialchars($req['project_name']); ?></td>
          <td><?= htmlspecialchars($req['fecha']); ?></td>
          <td><?= htmlspecialchars($req['director']); ?></td>
        </tr>
        <tr>
          <td colspan="5" style="padding: 0;">
            <div class="details-wrapper" id="details-<?= $req['id']; ?>">
              <div class="details-content">
                <div style="display:flex;;:wrap;gap:24px 40px;">
                  <div>
                    <strong>N° Requerimiento:</strong> <?= htmlspecialchars($req['numero_requerimiento']) ?><br>
                    <strong>Proyecto:</strong> <?= htmlspecialchars($req['project_name']) ?><br>
                   
                    <strong>Solicitante:</strong> <?= htmlspecialchars($solicitante) ?><br>
                  </div>
                  <div>
                     <strong>Director:</strong> <?= htmlspecialchars($req['director']) ?><br>
                     <strong>Creado:</strong> <?= htmlspecialchars($req['created_at'] ?? '') ?><br>
                     <strong>Estado:</strong>
                     <?php
                        // Mostrar el nombre del estado según state_id
                        if (isset($req['state_id']) && isset($estados[$req['state_id']])) {
                            echo htmlspecialchars($estados[$req['state_id']]);
                        } else {
                            echo htmlspecialchars($req['estado_aprobacion']);
                        }
                     ?><br>
                   
                  </div>
                  <div>
                      <strong>Fecha Director:</strong> <?= htmlspecialchars($req['fecha_director'] ?? '') ?><br>
                    <strong>Fecha Gerente Proyecto:</strong> <?= htmlspecialchars($req['fecha_gerente_proyecto'] ?? '') ?><br>
                    <strong>Fecha Gerente General:</strong> <?= htmlspecialchars($req['fecha_gerente_general'] ?? '') ?><br>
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
                    if (strtolower($col) === 'id' || strtolower($col) === 'request_id') continue;
                    echo '<th>' . htmlspecialchars(ucwords(str_replace('_', ' ', $col))) . '</th>';
                  }
                  echo '</tr></thead><tbody>';
                  foreach ($items as $item) {
                    echo '<tr>';
                    foreach ($item as $col => $valor) {
                      if (strtolower($col) === 'id' || strtolower($col) === 'request_id') continue;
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
                $estado = $req['estado_aprobacion'] ?? 'cotizacion';
                $fechas = [
                    'creado'     => $req['created_at'] ?? null,
                    'solicitud'  => $req['fecha_solicitud'] ?? null,
                    2 => $req['fecha_director'] ?? null,
                    3 => $req['fecha_gerente_proyecto'] ?? null,
                    4 => $req['fecha_gerente_general'] ?? null,
                    'rechazo' => $req['fecha_rechazo'] ?? null,
                    'aprobacion' => $req['fecha_aprobacion'] ?? null,
                ];

                // Agregar el paso "Creado" al flujo
                $approval_steps = [
                    0 => ['label' => 'Creado', 'key' => 'creado'],
                    1 => ['label' => 'Cotización',      'key' => 'cotizacion'],
                    2 => ['label' => 'Director de proyecto', 'key' => 'director'],
                    3 => ['label' => 'Gerente de proyecto',  'key' => 'project_manager'],
                    4 => ['label' => 'Gerente general',      'key' => 'general_manager'],
                ];

                $step_status = [
                    'creado'                     => 0,
                    'cotizacion'                 => 1,
                    'pendiente_director'         => 2,
                    'pendiente_gerente_proyecto' => 3,
                    'pendiente_gerencia'         => 3,
                    'pendiente_gerente'          => 3,
                    'pendiente_gerente proyecto' => 3,
                    'pendiente_gerente_general'  => 4,
                    'aprobado'                   => 4,
                    'rechazado'                  => 0
                ];

                $current_step = $step_status[$estado] ?? 0;

                // Fecha de cotización: si el estado es cotizacion, usar fecha_aprobacion como referencia
                $fecha_cotizacion = null;
                if (isset($req['estado_aprobacion']) && $req['estado_aprobacion'] === 'cotizacion') {
                    $fecha_cotizacion = $req['fecha_aprobacion'] ?? null;
                }
                ?>

                <div class="approval-flow">
  <div class="steps-container">
    <?php foreach ($approval_steps as $role_id => $step): ?>
      <?php
        // Determinar estados
        $isCurrent = ($role_id == $current_step && $estado != 'rechazado');
        $isCompleted = ($role_id < $current_step && $estado != 'rechazado') || ($estado === 'aprobado' && $role_id == 4);
        $isRejected = ($estado == 'rechazado' && $role_id == $current_step);
        
        // Clases CSS según estado
        $stepClass = 'step';
        if ($isCurrent) $stepClass .= ' current';
        if ($isCompleted) $stepClass .= ' completed';
        if ($isRejected) $stepClass .= ' rejected';
        
        // Tooltips
        $tooltip = '';
        if ($role_id === 0 && !empty($fechas['creado'])) {
            $tooltip = 'data-tooltip="Creado el ' . htmlspecialchars($fechas['creado']) . '"';
        } elseif ($role_id == 1 && !empty($fechas['solicitud'])) {
            $tooltip = 'data-tooltip="Solicitado el ' . htmlspecialchars($fechas['solicitud']) . '"';
        } elseif ($role_id == 2 && !empty($fechas[2])) {
            $tooltip = 'data-tooltip="Aprobado por Director el ' . htmlspecialchars($fechas[2]) . '"';
        } elseif ($role_id == 3 && !empty($fechas[3])) {
            $tooltip = 'data-tooltip="Aprobado por Gerente de Proyecto el ' . htmlspecialchars($fechas[3]) . '"';
        } elseif ($role_id == 4 && !empty($fechas[4])) {
            $tooltip = 'data-tooltip="Aprobado por Gerente General el ' . htmlspecialchars($fechas[4]) . '"';
        }
      ?>
      
      <div class="<?= $stepClass ?>" <?= $tooltip ?>>
        <div class="step-circle">
          <?php if ($isRejected): ?>
            <span class="step-icon">✕</span>
          <?php elseif ($isCompleted): ?>
            <span class="step-icon">✓</span>
          <?php else: ?>
            <span class="step-number"><?= $role_id + 1 ?></span>
          <?php endif; ?>
        </div>
        <div class="step-label"><?= $step['label'] ?></div>
        <div class="step-date">
          <?php if ($role_id === 0 && !empty($fechas['creado'])): ?>
            <?= htmlspecialchars($fechas['creado']) ?>
          <?php elseif ($role_id == 1 && !empty($fechas['solicitud'])): ?>
            <?= htmlspecialchars($fechas['solicitud']) ?>
          <?php elseif ($role_id == 2 && !empty($fechas[2])): ?>
            <?= htmlspecialchars($fechas[2]) ?>
          <?php elseif ($role_id == 3 && !empty($fechas[3])): ?>
            <?= htmlspecialchars($fechas[3]) ?>
          <?php elseif ($role_id == 4 && !empty($fechas[4])): ?>
            <?= htmlspecialchars($fechas[4]) ?>
          <?php endif; ?>
          <?php if ($isRejected && !empty($fechas['rechazo'])): ?>
            <div class="rejected-date"><?= htmlspecialchars($fechas['rechazo']) ?></div>
          <?php endif; ?>
        </div>
      </div>
      
      <?php if ($role_id !== array_key_last($approval_steps)): ?>
        <div class="step-connector">
          <div class="connector-line"></div>
          <div class="connector-arrow">→</div>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>

 
                <?php
                // Mostrar botón PDF solo si el gerente de proyecto ya aprobó
                // Eliminar el bloque del botón de descarga PDF
                /*
                if ($estado_aprobacion === 'pendiente_gerente_general' || $estado_aprobacion === 'aprobado') : ?>
                  <div style="margin-top:18px;">
                    <form method="get" action="/compras/public/index.php" style="display:inline;">
                      <input type="hidden" name="action" value="download_request_pdf">
                      <input type="hidden" name="id" value="<?= $req['id'] ?>">
                      <button type="submit" class="btn" style="background:#2563eb;color:#fff;">
                        <i class="fas fa-file-pdf"></i> Descargar Requerimiento (PDF)
                      </button>
                    </form>
                  </div>
                <?php endif;
                */
                ?>
              </div>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($mis_solicitudes)): ?>
        <tr><td colspan="5" style="text-align:center; color:#999;">No tienes solicitudes registradas.</td></tr>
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
      // Ocultar otros abiertos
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

