<?php
// Flujo de aprobación de solicitudes:
// 1. Director de Proyecto revisa y aprueba/rechaza.
// 2. Si aprueba, pasa al Gerente de Proyecto.
// 3. Si el Gerente de Proyecto aprueba, pasa al Gerente General.
// 4. Si el Gerente General aprueba, la solicitud es finalizada y ejecutada.
// En cada etapa, la solicitud puede ser rechazada y notificada al solicitante.

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
$apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';

// Incluir archivo de configuración de base de datos
require_once __DIR__ . '/../../config/database.php';

// Obtener el último número de requerimiento desde la base de datos (tabla requests)
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_error) {
    die('Error de conexión: ' . $mysqli->connect_error);
}
$res = $mysqli->query("SELECT MAX(CAST(SUBSTRING(numero_requerimiento, 4) AS UNSIGNED)) AS max_req FROM requests");
if ($res && $row = $res->fetch_assoc()) {
    $lastReq = (int)$row['max_req'];
    $nextReq = $lastReq + 1;
} else {
    $nextReq = 1;
}
$numero_requerimiento = 'REQ' . str_pad($nextReq, 3, '0', STR_PAD_LEFT);

// Obtener proyectos y directores y gerentes
$proyectos = [];
$sql = "SELECT p.id, p.name AS project_name, u.id AS director_id, u.first_name, u.last_name1, u.last_name2, 
        pm.id AS project_manager_id, pm.first_name AS pm_first, pm.last_name1 AS pm_last1, pm.last_name2 AS pm_last2,
        gm.id AS general_manager_id, gm.first_name AS gm_first, gm.last_name1 AS gm_last1, gm.last_name2 AS gm_last2
        FROM projects p
        LEFT JOIN users u ON p.director_id = u.id
        LEFT JOIN users pm ON p.project_manager_id = pm.id
        LEFT JOIN users gm ON p.general_manager_id = gm.id";
$result = $mysqli->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $proyectos[] = [
            'id' => $row['id'],
            'name' => $row['project_name'],
            'director' => trim($row['first_name'] . ' ' . $row['last_name1'] . ' ' . $row['last_name2']),
            'director_id' => $row['director_id'],
            'project_manager_id' => $row['project_manager_id'],
            'general_manager_id' => $row['general_manager_id'],
            'project_manager' => trim($row['pm_first'] . ' ' . $row['pm_last1'] . ' ' . $row['pm_last2']),
            'general_manager' => trim($row['gm_first'] . ' ' . $row['gm_last1'] . ' ' . $row['gm_last2'])
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Crear Solicitud | ACEMA</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/create_request.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
<main style="margin-top:-3.3rem;">
    <h2>Nueva Solicitud</h2>
    <table class="pdf-header-table">
        <tr>
            <td class="pdf-header-logo">
                <img src="../assets/images/logo.webp" class="pdf-header-logo-img">
            </td>
            <td class="pdf-header-title">
                REQUERIMIENTO DE COMPRAS Y<br>
                SUMINISTROS
            </td>
            <td class="pdf-header-info">
                <table class="pdf-header-info-table">
                    <tr>
                        <td><strong>Código:</strong> ACM-ADM-FO-001</td>
                    </tr>
                    <tr>
                        <td><strong>Versión:</strong> 008</td>
                    </tr>
                    <tr>
                        <td><strong>Fecha:</strong> 09-06-2025</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <div style="max-width:100%;">
        <div class="request-form-container">
            <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
                <script>
                    window.onload = function() {
                        alert('¡Solicitud enviada exitosamente!');
                    }
                </script>
            <?php endif; ?>
            <form method="POST" action="index.php?action=save_request" class="request-form" id="requestForm">
                <!-- Estado de aprobación inicial para guardar en approvals -->
                <input type="hidden" name="estado_aprobacion" value="pendiente_directora_compras">
                <input type="hidden" name="state_id" value="1"><!-- 1 = 'creado' en tabla states -->
                <input type="hidden" id="director_id" name="director_id" value="">
                <input type="hidden" id="project_manager_id" name="project_manager_id" value="">
                <input type="hidden" id="general_manager_id" name="general_manager_id" value="">
                <!-- Fila superior horizontal -->
                <div class="form-row-top">
                    <div class="form-group">
                        <label for="numero_requerimiento"><strong>N° Requerimiento</strong></label>
                        <input type="text" id="numero_requerimiento" name="numero_requerimiento"
                            class="form-control" value="<?php echo $numero_requerimiento; ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="solicitante"><strong>Solicitante</strong></label>
                        <input type="text" id="solicitante" name="solicitante" class="form-control"
                            value="<?php echo htmlspecialchars($nombre . ' ' . $apellido); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="project_id"><strong>Proyecto</strong></label>
                        <select id="project_id" name="project_id" class="form-control" required>
                            <option value="">-- Selecciona un proyecto --</option>
                            <?php foreach ($proyectos as $proy): ?>
                                <option value="<?php echo $proy['id']; ?>"
                                    data-director="<?php echo htmlspecialchars($proy['director']); ?>"
                                    data-director-id="<?php echo $proy['director_id']; ?>"
                                    data-project-manager-id="<?php echo $proy['project_manager_id']; ?>"
                                    data-general-manager-id="<?php echo $proy['general_manager_id']; ?>">
                                    <?php echo htmlspecialchars($proy['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="fecha"><strong>Fecha</strong></label>
                        <input type="date" id="fecha" name="fecha" class="form-control"
                            value="<?php echo date('Y-m-d'); ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label for="director"><strong>Director</strong></label>
                        <input type="text" id="director" name="director" class="form-control" required readonly>
                    </div>
                </div>

                <!-- Campos del suministro en grid -->
                <div id="pedido-rows">
                    <div class="form-row pedido-row"
                        style="display:flex;flex-wrap:wrap;gap:0.5rem;align-items:flex-end;margin-bottom:0.2rem;">
                        <div class="form-group" style="min-width:120px;max-width:180px;flex:1 1 140px;">
                            <label><strong>Descripción</strong></label>
                            <input type="text" name="descripcion[]" class="form-control"
                                style="max-width:140px;" required>
                        </div>
                        <div class="form-group" style="min-width:90px;max-width:110px;flex:1 1 90px;">
                            <label><strong>Unidad</strong></label>
                            <select name="unidad_metrica[]" class="form-control" required style="max-width:90px;">
                                <option value="">Seleccione</option>
                                <option value="kg">kg</option>
                                <option value="g">g</option>
                                <option value="mg">mg</option>
                                <option value="lb">lb</option>
                                <option value="l">l</option>
                                <option value="ml">ml</option>
                                <option value="m">m</option>
                                <option value="cm">cm</option>
                                <option value="mm">mm</option>
                                <option value="unidad">unidad</option>
                                <option value="pieza">rollo</option>
                                <option value="paquete">paquete</option>
                                <option value="caja">caja</option>
                                <option value="par">par</option>
                                <option value="docena">docena</option>
                                <option value="otro">otro</option>
                            </select>
                        </div>
                        <div class="form-group" style="min-width:70px;max-width:80px;flex:1 1 70px;">
                            <label><strong>Cant.</strong></label>
                            <input type="number" name="cantidad[]" class="form-control" style="max-width:70px;"
                                min="1" required>
                        </div>
                        <div class="form-group" style="min-width:90px;max-width:110px;flex:1 1 90px;">
                            <label><strong>Tipo gasto</strong></label>
                            <select name="tipo_gasto[]" class="form-control" required style="max-width:90px;">
                                <option value="">Seleccione</option>
                                <option value="Equipos electrónicos">Equipos electrónicos</option>
                                <option value="Equipos eléctricos">Equipos eléctricos</option>
                                <option value="Equipos pasivos">Equipos pasivos</option>
                                <option value="Capacitaciones">Capacitaciones</option>
                                <option value="Equipos de emergencia">Equipos de emergencia</option>
                                <option value="Otros directos">Otros directos</option>
                                <option value="Otros suministros">Otros suministros</option>
                                <option value="Herramientas">Herramientas</option>
                                <option value="Software">Software</option>
                                <option value="Suministro Activo">Suministro Activo</option>
                                <option value="Polizas">Polizas</option>
                                <option value="Subcontrato">Subcontrato</option>
                                <option value="EPPS">EPPS</option>
                                <option value="Dotación">Dotación</option>
                                <option value="EPCC (equipos de protección colectiva)">EPCC (equipos de protección colectiva)</option>
                                <option value="N/A">N/A</option>
                            </select>
                        </div>
                        <div class="form-group" style="min-width:110px;max-width:120px;flex:1 1 110px;">
                            <label><strong>F. llegada</strong></label>
                            <input type="date" name="fecha_llegada[]" class="form-control"
                                style="max-width:110px;" required>
                        </div>
                        <div class="form-group" style="min-width:110px;max-width:130px;flex:1 1 110px;">
                            <label><strong>Resp. técnico</strong></label>
                            <input type="text" name="responsable_tecnico[]" class="form-control"
                                style="max-width:110px;" value="<?php echo htmlspecialchars($nombre . ' ' . $apellido); ?>" readonly>
                        </div>
                        <div class="form-group" style="min-width:100px;max-width:120px;flex:1 1 100px;">
                            <label><strong>Líder téc.</strong></label>
                            <input type="text" name="lider_tecnico[]" class="form-control"
                                style="max-width:100px;" required>
                        </div>
                        <div class="form-group" style="min-width:100px;max-width:120px;flex:1 1 100px;">
                            <label><strong>Proveedor</strong></label>
                            <input type="text" name="proveedor[]" class="form-control" style="max-width:100px;"
                                required>
                        </div>
                        <div class="form-group" style="min-width:120px;max-width:160px;flex:1 1 120px;">
                            <label><strong>Documentación</strong></label>
                            <select name="documentacion_requerida[]" class="form-control" style="max-width:120px;" required>
                                <option value="">Seleccione</option>
                                <option value="Ficha técnica">Ficha técnica</option>
                                <option value="Manual de Operación">Manual de Operación</option>
                                <option value="Certificado de calidad / Certificado de conformidad">Certificado de calidad / Certificado de conformidad</option>
                                <option value="Certificado de garantía">Certificado de garantía</option>
                                <option value="Certificado RETIE">Certificado RETIE</option>
                                <option value="Certificado INVIMA">Certificado INVIMA</option>
                                <option value="Certificado de calibración">Certificado de calibración</option>
                                <option value="Certificación ISO">Certificación ISO</option>
                                <option value="Hoja de Seguridad bajo sistema Globalmente armonizado">Hoja de Seguridad bajo sistema Globalmente armonizado</option>
                            </select>
                        </div>
                        <div class="pedido-actions" style="display:flex;align-items:center;gap:2px;position:static;margin-left:auto;">
                            <button type="button" class="btn btn-add-row minimal-btn" title="Agregar fila"
                                style="background:#e0e7ef;padding:0.1rem 0.4rem;border-radius:50%;color:#2563eb;border:none;box-shadow:none;font-size:0.95rem;display:flex;align-items:center;justify-content:center;width:22px;height:22px;min-width:22px;min-height:22px;">
                                +
                            </button>
                            <button type="button" class="btn btn-remove-row minimal-btn" title="Eliminar fila"
                                style="background:#f3e8e8;padding:0.1rem 0.4rem;border-radius:50%;color:#ef4444;border:none;box-shadow:none;font-size:0.95rem;display:flex;align-items:center;justify-content:center;width:22px;height:22px;min-width:22px;min-height:22px;display:none;">
                                -
                            </button>
                        </div>
                    </div>
                </div>




                <button type="submit" class="btn">
                    <i class="fas fa-paper-plane"></i>
                    Enviar Solicitud
                </button>
            </form>
        </div>
</main>

<script>
    const toggleBtn = document.getElementById("toggleSidebar");
    const sidebar = document.getElementById("sidebar");
    toggleBtn.addEventListener("click", () => {
        sidebar.classList.toggle("active");
    });

    // Proyecto-director: autocompletar director al seleccionar proyecto
    document.addEventListener('DOMContentLoaded', function () {
        const projectSelect = document.getElementById('project_id');
        const directorInput = document.getElementById('director');
        projectSelect.addEventListener('change', function () {
            const selected = projectSelect.options[projectSelect.selectedIndex];
            directorInput.value = selected.getAttribute('data-director') || '';
        });
    });
</script>
<script>
    // Agregar/eliminar filas dinámicamente
    document.addEventListener('DOMContentLoaded', function () {
        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.pedido-row');
            rows.forEach((row, idx) => {
                const removeBtn = row.querySelector('.btn-remove-row');
                if (rows.length > 1) {
                    removeBtn.style.display = '';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }

        document.getElementById('pedido-rows').addEventListener('click', function (e) {
            if (e.target.closest('.btn-add-row')) {
                const container = document.getElementById('pedido-rows');
                const row = container.firstElementChild.cloneNode(true);
                // Limpiar los campos excepto responsable_tecnico
                row.querySelectorAll('input, select').forEach(input => {
                    if (input.name === 'responsable_tecnico[]') {
                        // Mantener el valor del responsable técnico
                        // No hacer nada
                    } else if (input.type === 'checkbox' || input.type === 'radio') {
                        input.checked = false;
                    } else {
                        input.value = '';
                    }
                });
                container.appendChild(row);
                updateRemoveButtons();
            }
            if (e.target.closest('.btn-remove-row')) {
                const row = e.target.closest('.pedido-row');
                row.parentNode.removeChild(row);
                updateRemoveButtons();
            }
        });

        updateRemoveButtons();
    });
</script>
<script>
    // Proyecto-director: autocompletar director al seleccionar proyecto y guardar IDs
    document.addEventListener('DOMContentLoaded', function () {
        const projectSelect = document.getElementById('project_id');
        const directorInput = document.getElementById('director');
        const directorIdInput = document.getElementById('director_id');
        const pmIdInput = document.getElementById('project_manager_id');
        const gmIdInput = document.getElementById('general_manager_id');
        projectSelect.addEventListener('change', function () {
            const selected = projectSelect.options[projectSelect.selectedIndex];
            directorInput.value = selected.getAttribute('data-director') || '';
            directorIdInput.value = selected.getAttribute('data-director-id') || '';
            pmIdInput.value = selected.getAttribute('data-project-manager-id') || '';
            gmIdInput.value = selected.getAttribute('data-general-manager-id') || '';
        });
    });
</script>
   
</body>
</html>