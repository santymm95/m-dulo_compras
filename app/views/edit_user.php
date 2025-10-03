<?php
session_start();
$nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
$apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Usuario | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/edit_user.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
<div class="dashboard-container">
  <main>
    <div class="edit-form-container">
      <div class="form-header">
        <h2><i class="fas fa-user-edit"></i> Editar Usuario</h2>
      </div>
      <?php if (isset($error)): ?>
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
      <?php endif; ?>
      <?php if (isset($success)): ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
      <?php endif; ?>
      <?php if ($user): ?>
      <form method="POST" action="" class="edit-user-form">
        <div class="form-row">
          <div class="form-group">
            <label for="first_name">Nombre</label>
            <input type="text" id="first_name" name="first_name" placeholder="Ingrese el nombre" 
                   value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
          </div>
          <div class="form-group">
            <label for="last_name1">Apellido paterno</label>
            <input type="text" id="last_name1" name="last_name1" placeholder="Ingrese apellido paterno" 
                   value="<?php echo htmlspecialchars($user['last_name1']); ?>" required>
          </div>
        </div>

        <div class="form-group">
          <label for="last_name2">Apellido materno</label>
          <input type="text" id="last_name2" name="last_name2" placeholder="Ingrese apellido materno" 
                 value="<?php echo htmlspecialchars($user['last_name2']); ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Correo electrónico</label>
          <input type="email" id="email" name="email" placeholder="ejemplo@dominio.com" 
                 value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

        <div class="form-group">
          <label for="id_number">ID/Número</label>
          <input type="text" id="id_number" name="id_number" placeholder="Ingrese identificación" 
                 value="<?php echo htmlspecialchars($user['id_number']); ?>" required>
        </div>

        <div class="form-group">
          <label for="role_id">Rol</label>
          <select id="role_id" name="role_id" required>
            <option value="">Seleccione un rol</option>
            <?php foreach ($roles as $r): ?>
              <option value="<?php echo $r['id']; ?>" <?php if ($user['role_id'] == $r['id']) echo 'selected'; ?>>
                <?php echo htmlspecialchars($r['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn">
          <i class="fas fa-save"></i> Guardar Cambios
        </button>
      </form>
      <?php endif; ?>

      <div class="back-link">
        <a href="index.php?action=users">
          <i class="fas fa-arrow-left"></i> Volver a la lista de usuarios
        </a>
      </div>
    </div>
  </main>
</div>
<script>
  const toggleBtn = document.getElementById("toggleSidebar");
  const sidebar = document.getElementById("sidebar");
  toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active");
  });
</script>
</body>
</html>