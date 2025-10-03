<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivo de configuración de base de datos
require_once __DIR__ . '/../../config/database.php';

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'], $_POST['approval_id'], $_POST['request_id'])) {
    $approval_id = intval($_POST['approval_id']);
    $request_id = intval($_POST['request_id']);

    // Usar la hora del navegador si viene por POST, sino usar la del servidor
    if (!empty($_POST['hora_navegador'])) {
        // Normalizar a formato Y-m-d H:i:s si viene con T (ISO)
        $now = $_POST['hora_navegador'];
        if (strpos($now, 'T') !== false) {
            $now = str_replace('T', ' ', substr($now, 0, 19));
        }
    } else {
        date_default_timezone_set('America/Bogota');
        $now = date('Y-m-d H:i:s');
    }

    $check = $mysqli->prepare("SELECT estado_aprobacion FROM approvals WHERE id = ?");
    if ($check === false) {
        die('Error en la consulta: ' . $mysqli->error);
    }
    $check->bind_param('i', $approval_id);
    $check->execute();
    $check->bind_result($estado_actual);
    $check->fetch();
    $check->close();

    // Nuevo: Si el estado es 'solicitud', pasa a 'cotizacion'
    if ($estado_actual === 'solicitud') {
        $nuevo_estado = 'cotizacion';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_solicitud = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals (solicitud): ' . $mysqli->error);
        }
        $update->bind_param('ssi', $nuevo_estado, $now, $approval_id);
        $update->execute();

        $nuevo_estado_request = 'cotizacion';
        $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests (solicitud): ' . $mysqli->error);
        }
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        echo "<script>alert('Solicitud enviada a compras para cotización.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }

    // Director aprueba: pasa a gerente de proyecto
    if ($estado_actual === 'pendiente_director' || $estado_actual === 'pendiente_gerencia_proyecto') {
        $nuevo_estado = 'pendiente_gerente_proyecto';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_director = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals: ' . $mysqli->error);
        }
        $update->bind_param('ssi', $nuevo_estado, $now, $approval_id);
        $update->execute();

        $nuevo_estado_request = 'pendiente_gerente_proyecto';
        $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests: ' . $mysqli->error);
        }
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Mostrar alerta y redirigir
        echo "<script>alert('Solicitud aprobada correctamente.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }

    // Gerente de proyecto aprueba: pasa a gerente general
    elseif ($estado_actual === 'pendiente_gerente_proyecto') {
        $nuevo_estado = 'pendiente_gerente_general';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_gerente_proyecto = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals (gerente): ' . $mysqli->error);
        }
        $update->bind_param('ssi', $nuevo_estado, $now, $approval_id);
        $update->execute();

        $nuevo_estado_request = 'pendiente_gerente_general';
        $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests (gerente): ' . $mysqli->error);
        }
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Mostrar alerta y redirigir
        echo "<script>alert('Solicitud aprobada correctamente.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }

    // Gerente general aprueba: estado final aprobado
    elseif ($estado_actual === 'pendiente_gerente_general') {
        $nuevo_estado = 'aprobado';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_gerente_general = ?, fecha_aprobacion = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals (gerente general): ' . $mysqli->error);
        }
        $update->bind_param('sssi', $nuevo_estado, $now, $now, $approval_id);
        $update->execute();

        $nuevo_estado_request = 'aprobado';
        $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests (gerente general): ' . $mysqli->error);
        }
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        // Mostrar alerta y redirigir a all_requests.php
        echo "<script>alert('Solicitud aprobada definitivamente.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }

    // Nuevo: Si el estado es 'cotizacion', pasa a 'pendiente_director'
    if ($estado_actual === 'cotizacion') {
        $nuevo_estado = 'pendiente_director';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?, fecha_cotizacion = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals (cotizacion): ' . $mysqli->error);
        }
        $update->bind_param('ssi', $nuevo_estado, $now, $approval_id);
        $update->execute();

        $nuevo_estado_request = 'pendiente_director';
        $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests (cotizacion): ' . $mysqli->error);
        }
        $update_request->bind_param('si', $nuevo_estado_request, $request_id);
        $update_request->execute();
        $update_request->close();

        echo "<script>alert('Cotizaciones validadas. Solicitud enviada al director.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }

    // Nuevo: Si el estado es 'creado', solo usuarios con rol Compras pueden pasarlo a 'cotizacion'
    if ($estado_actual === 'creado') {
        // Verifica el rol del usuario actual
        if (!isset($_SESSION['user_role']) || (strtolower($_SESSION['user_role']) !== 'auxiliar de compras' && strtolower($_SESSION['user_role']) !== 'compras')) {
            echo "<script>alert('Solo usuarios del área de Compras pueden pasar el requerimiento a cotización.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
            exit;
        }

        $nuevo_estado = 'cotizacion';

        $update = $mysqli->prepare(
            "UPDATE approvals 
             SET estado_aprobacion = ?
             WHERE id = ?"
        );
        if ($update === false) {
            die('Error en UPDATE approvals (creado): ' . $mysqli->error);
        }
        $update->bind_param('si', $nuevo_estado, $approval_id);
        $update->execute();

        // Cambiar el state_id en requests (no la columna 'estado')
        // Buscar el id de 'cotización' en la tabla states
        $state_id_cotizacion = 2; // Por convención, pero puedes consultar si lo necesitas dinámico

        $update_request = $mysqli->prepare("UPDATE requests SET state_id = ? WHERE id = ?");
        if ($update_request === false) {
            die('Error en UPDATE requests (creado): ' . $mysqli->error);
        }
        $update_request->bind_param('ii', $state_id_cotizacion, $request_id);
        $update_request->execute();
        $update_request->close();

        echo "<script>alert('Requerimiento pasado a cotización por Compras.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
        exit;
    }
}

// Nuevo: Si el estado es 'cotizacion', habilitar subida de archivos PDF por ítem
if (
    isset($_POST['enviar_cotizacion'])
    && isset($_POST['request_id'])
    && isset($_FILES)
) {
    $request_id = intval($_POST['request_id']);

    // Obtener el número de requerimiento
    $stmt = $mysqli->prepare("SELECT numero_requerimiento FROM requests WHERE id = ?");
    $stmt->bind_param('i', $request_id);
    $stmt->execute();
    $stmt->bind_result($numero_requerimiento);
    $stmt->fetch();
    $stmt->close();

    // Crear carpeta uploads/REQXXX si no existe
    $upload_dir = __DIR__ . '/../../uploads/' . $numero_requerimiento;
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Procesar cada archivo PDF por ítem
    foreach ($_FILES as $input_name => $file) {
        if (strpos($input_name, 'pdf_item_') === 0 && $file['error'] === UPLOAD_ERR_OK) {
            $item_id = intval(str_replace('pdf_item_', '', $input_name));
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $dest = $upload_dir . "/item_{$item_id}.pdf";
                move_uploaded_file($file['tmp_name'], $dest);

                // Guardar la ruta en la base de datos (agrega un campo pdf_path en request_items si no existe)
                $stmt = $mysqli->prepare("UPDATE request_items SET pdf_path = ? WHERE id = ?");
                $rel_path = "uploads/{$numero_requerimiento}/item_{$item_id}.pdf";
                $stmt->bind_param('si', $rel_path, $item_id);
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    // Cambiar estado: enviar de vuelta al solicitante (ejemplo: 'pendiente_validacion_solicitante')
    $nuevo_estado = 'pendiente_validacion_solicitante';
    $update = $mysqli->prepare(
        "UPDATE approvals SET estado_aprobacion = ? WHERE request_id = ?"
    );
    $update->bind_param('si', $nuevo_estado, $request_id);
    $update->execute();
    $update->close();

    $update_request = $mysqli->prepare("UPDATE requests SET estado = ? WHERE id = ?");
    $update_request->bind_param('si', $nuevo_estado, $request_id);
    $update_request->execute();
    $update_request->close();

    echo "<script>alert('Cotizaciones subidas y solicitud enviada al solicitante para validación.'); window.location.href='/compras/app/views/approve_requests.php';</script>";
    exit;
}
?>
