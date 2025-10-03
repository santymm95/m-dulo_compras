<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!function_exists('sidebar_active')) {
  function sidebar_active($action, $current_action) {
    return $action === $current_action ? 'active' : '';
  }
}

$current_action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';
$nombre = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Nombre';
$apellido = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : 'Apellido';
$inicial = strtoupper(substr($nombre, 0, 1));
$role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : '';
?>

<!-- NAVLOGIN + SIDEBAR LAYOUT -->
<nav class="topnav">
  <div class="logo"><img src="/compras/assets/images/logo.webp" alt="ACEMA" style="height: 40px;"></div>
  <div class="user-info">
    <div class="user-avatar">
      <span class="avatar-circle">
        <?php echo $inicial; ?>
      </span>
      <div class="user-details">
        <span class="user-name"><?php echo htmlspecialchars($nombre . ' ' . $apellido); ?></span>
        <span class="user-role" style="display:block;font-size:14px;color:#64748b;margin-top:2px;">
          <?php echo $role ? htmlspecialchars(ucfirst($role)) : ''; ?>
        </span>
      </div>
    </div>
    <a href="/compras/public/logout.php" class="logout-btn">
      <i class="fas fa-sign-out-alt"></i>
      <span class="logout-text">Cerrar sesión</span>
    </a>
  </div>
</nav>

<!-- Botón móvil -->
<button id="toggleSidebar" class="toggle-btn floating-menu-btn">
  <i class="fas fa-bars"></i>
</button>

<div class="dashboard-container">
  <!-- SIDEBAR -->
  <aside id="sidebar">
    <ul>
      <?php if ($role === 'requester'): ?>
        <li><a href="/compras/public/index.php?action=dashboard" class="<?php echo sidebar_active('dashboard', $current_action); ?>"><i class="fas fa-home"></i><span>Inicio</span></a></li>
        <li><a href="/compras/public/index.php?action=create_request" class="<?php echo sidebar_active('create_request', $current_action); ?>"><i class="fas fa-plus"></i><span>Crear Solicitud</span></a></li>
        <li><a href="/compras/public/index.php?action=my_requests" class="<?php echo sidebar_active('my_requests', $current_action); ?>"><i class="fas fa-list"></i><span>Mis Solicitudes</span></a></li>
      <?php else: ?>
        <li><a href="/compras/public/index.php?action=dashboard" class="<?php echo sidebar_active('dashboard', $current_action); ?>"><i class="fas fa-home"></i><span>Inicio</span></a></li>
        <li><a href="/compras/public/index.php?action=create_request" class="<?php echo sidebar_active('create_request', $current_action); ?>"><i class="fas fa-plus"></i><span>Crear Solicitud</span></a></li>
        <li><a href="/compras/public/index.php?action=my_requests" class="<?php echo sidebar_active('my_requests', $current_action); ?>"><i class="fas fa-list"></i><span>Mis Solicitudes</span></a></li>
        <li>
          <?php if (strtolower($role) === 'gerente general'): ?>
            <a href="/compras/app/views/approve_requests.php" class="<?php echo sidebar_active('approve_requests', $current_action); ?>">
              <i class="fas fa-check"></i><span>Aprobaciones</span>
            </a>
          <?php elseif (strtolower($role) === 'gerente de proyecto' || strtolower($role) === 'jefe de proyecto'): ?>
            <a href="/compras/app/views/approve_requests.php" class="<?php echo sidebar_active('approve_requests', $current_action); ?>">
              <i class="fas fa-check"></i><span>Aprobaciones</span>
            </a>
          <?php else: ?>
            <a href="/compras/app/views/approve_requests.php" class="<?php echo sidebar_active('approve_requests', $current_action); ?>">
              <i class="fas fa-check"></i><span>Aprobaciones</span>
            </a>
          <?php endif; ?>
        </li>
        
        <?php if (strtolower($role) === 'directora de compras'): ?>
        <li>
          <a href="/compras/app/views/finish_approve.php" class="<?php echo sidebar_active('finish_approve', $current_action); ?>">
            <i class="fas fa-tasks"></i><span>Finalizar Solicitudes</span>
          </a>
        </li>
        <?php endif; ?>

        <?php if (strtolower($role) === 'auxiliar de compras'): ?>
        <li>
          <a href="/compras/app/views/approve_requests_aux.php" class="<?php echo sidebar_active('approve_requests_aux', $current_action); ?>">
            <i class="fas fa-upload"></i><span>Montar Cotizaciones</span>
          </a>
        </li>
        <?php endif; ?>

        <li>
          <a href="/compras/app/views/all_requests.php" class="<?php echo sidebar_active('all_requests', $current_action); ?>">
            <i class="fas fa-history"></i><span>Historial</span>
          </a>
        </li>
        <li><a href="#"><i class="fas fa-clipboard-list"></i><span>Proyectos</span></a></li>
        <li><a href="#"><i class="fas fa-cogs"></i><span>Configuración</span></a></li>
        <li><a href="/compras/public/index.php?action=users" class="<?php echo sidebar_active('users', $current_action); ?>"><i class="fas fa-users"></i><span>Usuarios</span></a></li>
        <li><a href="#"><i class="fas fa-chart-line"></i><span>Reportes</span></a></li>
        <li><a href="#"><i class="fas fa-envelope"></i><span>Mensajes</span></a></li>
      <?php endif; ?>
    </ul>
  </aside>
