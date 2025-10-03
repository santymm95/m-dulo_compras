<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVLOGIN + SIDEBAR -->
<?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>

  <!-- CONTENIDO -->
  <main>
    <div class="welcome-section">
      <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h1>
      <p class="welcome-message">Aquí tienes un resumen de tus actividades y accesos rápidos.</p>
      <div class="last-login-info">
        <strong>Última vez que inició sesión:</strong>
        <?php echo isset($_SESSION['last_login']) ? htmlspecialchars($_SESSION['last_login']) : 'No disponible'; ?>
        
      </div>
    </div>

    <!-- Sección de Cards de Acceso Rápido -->
    <div class="quick-access">
      <h2 class="section-title">Acceso Rápido</h2>
      <div class="cards-grid">
        <!-- Card 1 -->
        <div class="access-card" onclick="location.href='index.php?action=create_request';">
          <div class="card-icon" style="background-color: #2563eb20; color: #2563eb;">
            <i class="fas fa-plus-circle"></i>
          </div>
          <h3>Nueva Solicitud</h3>
          <p>Crea una nueva solicitud de compra o servicio</p>
        </div>

        <!-- Card 2 -->
        <div class="access-card" onclick="location.href='index.php?action=my_requests';">
          <div class="card-icon" style="background-color: #10b98120; color: #10b981;">
            <i class="fas fa-list-ul"></i>
          </div>
          <h3>Mis Solicitudes</h3>
          <p>Revisa el estado de tus solicitudes enviadas</p>
        </div>

        <!-- Card 3 -->
        <div class="access-card" onclick="location.href='approve_orders.php';">
          <div class="card-icon" style="background-color: #f59e0b20; color: #f59e0b;">
            <i class="fas fa-check-double"></i>
          </div>
          <h3>Aprobar Solicitudes</h3>
          <p>Revisa y aprueba solicitudes pendientes</p>
        </div>

        <!-- Card 4 -->
        <div class="access-card" onclick="location.href='reports.php';">
          <div class="card-icon" style="background-color: #8b5cf620; color: #8b5cf6;">
            <i class="fas fa-chart-pie"></i>
          </div>
          <h3>Reportes</h3>
          <p>Genera reportes y análisis de datos</p>
        </div>
      </div>
    </div>

    <!-- Sección de Últimas Actividades -->
  <div class="footer">
    <p>&copy; 2025 ACEMA. Todos los derechos reservados.</p>
       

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
<style>
/* Botón flotante estilo iPhone para móviles */
.floating-menu-btn {
  display: none;
  position: fixed;
  bottom: 32px;
  right: 32px;
  z-index: 1100;
  background: #2563eb;
  color: #fff;
  border: none;
  border-radius: 50%;
  width: 56px;
  height: 56px;
  box-shadow: 0 4px 16px rgba(37,99,235,0.18);
  font-size: 2rem;
  align-items: center;
  justify-content: center;
  transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
  cursor: pointer;
  outline: none;
}
.floating-menu-btn:active {
  background: #1d4ed8;
  transform: scale(0.96);
}
@media (max-width: 900px) {
  .floating-menu-btn {
    display: flex;
  }
  #sidebar {
    position: fixed;
    left: -250px;
    top: var(--nav-height, 70px);
    width: 220px;
    height: calc(100vh - var(--nav-height, 70px));
    z-index: 1050;
    transition: left 0.3s;
  }
  #sidebar.active {
    left: 0;
  }
}
</style>
</body>
</html>