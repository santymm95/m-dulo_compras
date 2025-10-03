<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Restablecer Clave | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/reset_password.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
 
</head>
<body>
<!-- NAVLOGIN -->
<nav class="topnav">
  <div class="logo"><img src="../assets/images/logo.webp" alt="ACEMA Logo" style="height: 40px;"></div>
  <div class="user-info">
    <?php
      $nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
      $apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
      $inicial = strtoupper(substr($nombre, 0, 1));
      $role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
    ?>
    <div class="user-avatar">
      <span class="avatar-circle"><?php echo $inicial; ?></span>
      <div class="user-details">
        <span class="user-name"><?php echo htmlspecialchars($nombre . ' ' . $apellido); ?></span>
        <span class="user-role"><?php echo htmlspecialchars($role); ?></span>
      </div>
    </div>
    <a href="logout.php" class="logout-btn">
      <i class="fas fa-sign-out-alt"></i>
      <span class="logout-text">Cerrar sesión</span>
    </a>
  </div>
</nav>
<!-- Botón móvil -->
<button id="toggleSidebar" class="toggle-btn">
  <i class="fas fa-bars"></i>
</button>
<div class="dashboard-container">
  <!-- SIDEBAR -->
  <aside id="sidebar">
    <ul>
      <li><a href="index.php?action=dashboard"><i class="fas fa-home"></i><span>Inicio</span></a></li>
      <li><a href="index.php?action=create_request"><i class="fas fa-plus"></i><span>Crear Solicitud</span></a></li>
      <li><a href="#"><i class="fas fa-list"></i><span>Mis Solicitudes</span></a></li>
      <li><a href="#"><i class="fas fa-clipboard-list"></i><span>Proyectos</span></a></li>
      <li><a href="#"><i class="fas fa-cogs"></i><span>Configuración</span></a></li>
      <li><a href="index.php?action=users" class="active"><i class="fas fa-users"></i><span>Usuarios</span></a></li>
      <li><a href="#"><i class="fas fa-chart-line"></i><span>Reportes</span></a></li>
      <li><a href="#"><i class="fas fa-envelope"></i><span>Mensajes</span></a></li>
    </ul>
  </aside>
  <main>
    <div class="reset-password-container">
      <div class="form-header">
        <h2><i class="fas fa-key"></i> Restablecer Clave</h2>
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
      <form method="POST" action="" class="reset-password-form">
        <div class="form-group">
          <label for="password">Nueva contraseña</label>
          <input type="password" id="password" name="password" placeholder="Ingrese nueva contraseña" required>
          <i class="fas fa-eye password-toggle" id="togglePassword"></i>
        </div>

        <button type="submit" class="btn">
          <i class="fas fa-sync-alt"></i> Restablecer Clave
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

  // Mostrar/ocultar contraseña
  const togglePassword = document.getElementById('togglePassword');
  const password = document.getElementById('password');
  
  togglePassword.addEventListener('click', function() {
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.classList.toggle('fa-eye-slash');
    this.classList.toggle('fa-eye');
  });
</script>
</body>
</html>