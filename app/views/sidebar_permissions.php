<?php
// Interfaz visual para editar los permisos del sidebar por usuario
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
$users = [];
$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
if (!$mysqli->connect_error) {
    $result = $mysqli->query("SELECT id, first_name, last_name1, last_name2 FROM users");
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
$sidebar_items = [
    'dashboard' => 'Inicio',
    'create_request' => 'Crear Solicitud',
    'my_requests' => 'Mis Solicitudes',
    'approve_requests' => 'Aprobaciones',
    'users' => 'Usuarios',
    'create_project' => 'Crear Proyectos',
    'proyectos' => 'Proyectos',
    'reportes' => 'Reportes',
    'mensajes' => 'Mensajes',
    'configuracion' => 'Configuración',
];
$permissions_file = __DIR__ . '/../../config/sidebar_permissions.php';
$permissions = file_exists($permissions_file) ? include $permissions_file : [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_permissions = [];
    foreach ($_POST['permissions'] as $user_id => $items) {
        $new_permissions[$user_id] = array_keys($items);
    }
    file_put_contents($permissions_file, "<?php\nreturn " . var_export($new_permissions, true) . ";\n");
    $permissions = $new_permissions;
    $msg = 'Permisos actualizados correctamente.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Permisos Sidebar | ACEMA</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
    .perm-table { width:100%; border-collapse:collapse; background:#fff; margin-bottom:32px; }
    .perm-table th, .perm-table td { padding:8px 12px; border:1px solid #e5e7eb; text-align:left; }
    .perm-table th { background:#f4f6f8; color:#215ba0; }
    .perm-table tr:nth-child(even) { background:#f7fafc; }
    .perm-table input[type=checkbox] { transform: scale(1.2); }
    .perm-table td.user { font-weight:600; color:#215ba0; }
    .msg-success { color:#10b981; margin-bottom:12px; }
    </style>
</head>
<body>
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
<main>
    <h2>Permisos de Sidebar por Usuario</h2>
    <?php if (!empty($msg)): ?><div class="msg-success"><?php echo $msg; ?></div><?php endif; ?>
    <form method="post">
    <table class="perm-table">
        <thead>
            <tr>
                <th>Usuario</th>
                <?php foreach ($sidebar_items as $key => $label): ?>
                    <th><?php echo htmlspecialchars($label); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td class="user"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name1'] . ' ' . $user['last_name2']); ?></td>
                <?php foreach ($sidebar_items as $key => $label): ?>
                    <td style="text-align:center;">
                        <input type="checkbox" name="permissions[<?php echo $user['id']; ?>][<?php echo $key; ?>]" value="1" <?php echo (isset($permissions[$user['id']]) && in_array($key, $permissions[$user['id']])) ? 'checked' : ''; ?> />
                    </td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="submit" class="btn"><i class="fas fa-save"></i> Guardar Permisos</button>
    </form>
</main>
</body>
</html>
