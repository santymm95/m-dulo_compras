<?php
// ...existing code for session, roles, positions, etc...
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Usuario | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/add_users.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
</head>
<body>
    <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
    <main>
      <div class="form-container">
        <div class="form-header">
          <h2>Agregar Usuario</h2>
          <p>Complete el formulario para registrar un nuevo usuario</p>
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

        <form method="POST" action="" class="user-form">
          <div class="form-row">
            <div class="form-group">
              <label for="first_name">Nombre</label>
              <input type="text" id="first_name" name="first_name" placeholder="Ingrese el nombre" required>
            </div>
            <div class="form-group">
              <label for="last_name1">Apellido paterno</label>
              <input type="text" id="last_name1" name="last_name1" placeholder="Ingrese apellido paterno" required>
            </div>
          </div>

          <div class="form-group">
            <label for="last_name2">Apellido materno</label>
            <input type="text" id="last_name2" name="last_name2" placeholder="Ingrese apellido materno" required>
          </div>

          <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" placeholder="ejemplo@dominio.com" required>
          </div>

          <div class="form-group">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Cree una contraseña segura" required>
          </div>

          <div class="form-group">
            <label for="id_number">ID/Número</label>
            <input type="text" id="id_number" name="id_number" placeholder="Ingrese identificación" required>
          </div>

          <div class="form-group">
            <label for="role_id">Rol</label>
            <select id="role_id" name="role_id" required>
              <option value="">Seleccione un rol</option>
              <?php foreach ($roles as $role): ?>
                <?php
                  // Traducción de nombres de roles a formato legible
                  $roleLabels = [
                    'admin' => 'Administrador',
                    'approver' => 'Aprobador',
                    'requester' => 'Solicitante',
                    'Director' => 'Director',
                    'General Manager' => 'Gerente General',
                    'Project Manager' => 'Jefe de Proyecto',
                    'Purchasing Director' => 'Director de Compras',
                  ];
                  $label = isset($roleLabels[$role['name']]) ? $roleLabels[$role['name']] : htmlspecialchars($role['name']);
                ?>
                <option value="<?php echo $role['id']; ?>"><?php echo $label; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <button type="submit" class="btn">
            <i class="fas fa-user-plus"></i> Crear Usuario
          </button>
        </form>

        <div class="back-link">
          <a href="index.php?action=users">
            <i class="fas fa-arrow-left"></i> Volver a la lista de usuarios
          </a>
        </div>
      </div>
    </main>

<script>
  const toggleBtn = document.getElementById("toggleSidebar");
  const sidebar = document.getElementById("sidebar");
  toggleBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active");
  });
</script>
</body>
</html>