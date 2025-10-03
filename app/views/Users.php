<?php
session_start();
$nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
$apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Usuarios Registrados | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/users.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
    <main>
      <h2>Usuarios Registrados</h2>
      <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px;">
        <a href="index.php?action=add_user" class="add-user-btn">
          <i class="fas fa-plus"></i>
        </a>
        <a href="index.php?action=create_project" class="add-user-btn" style="background:#f59e0b;">
          <i class="fas fa-folder-plus"></i>
        </a>
      </div>
      <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:#fff;">
          <thead>
            <tr style="background:#f4f6f8;">
              <!-- <th>ID</th> -->
              <th>Nombre</th>
              <th>Primer Apellido</th>
              <th>Segundo Apellido</th>
              <th>Email</th>
              <th>ID/Número</th>
              <th>Rol</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
              <!-- <td><?php echo htmlspecialchars($u['id']); ?></td> -->
              <td><?php echo htmlspecialchars($u['first_name']); ?></td>
              <td><?php echo htmlspecialchars($u['last_name1']); ?></td>
              <td><?php echo htmlspecialchars($u['last_name2']); ?></td>
              <td><?php echo htmlspecialchars($u['email']); ?></td>
              <td><?php echo htmlspecialchars($u['id_number']); ?></td>
              <td><?php echo htmlspecialchars($u['role']); ?></td>
              <td>
                <div class="user-actions">
                  <a href="index.php?action=edit_user&id=<?php echo $u['id']; ?>" class="edit" title="Editar"><i class="fas fa-edit"></i></a>
                  <a href="index.php?action=reset_password&id=<?php echo $u['id']; ?>" class="reset" title="Restablecer clave"><i class="fas fa-key"></i></a>
                  <?php if (empty($u['active']) || $u['active'] == 0): ?>
                    <a href="index.php?action=toggle_user&id=<?php echo $u['id']; ?>&active=1" class="toggle inactive" title="Activar"><i class="fas fa-toggle-off"></i></a>
                  <?php else: ?>
                    <a href="index.php?action=toggle_user&id=<?php echo $u['id']; ?>&active=0" class="toggle" title="Desactivar"><i class="fas fa-toggle-on"></i></a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
</body>
</html>