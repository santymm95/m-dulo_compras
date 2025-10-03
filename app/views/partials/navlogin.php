<?php
// Asegúrate de que $_SESSION y $role estén disponibles
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$user_lastname = isset($_SESSION['user_lastname']) ? $_SESSION['user_lastname'] : '';
$role = isset($role) ? $role : '';
$initial = $user_name ? strtoupper(substr($user_name, 0, 1)) : '';
?>
<nav style="background:#333;padding:10px 20px;display:flex;align-items:center;justify-content:space-between;">
  <div style="display:flex;align-items:center;">
    <img src="logo.png" alt="Logo" style="height:32px;margin-right:15px;">
    <span style="color:#fff;font-weight:bold;font-size:18px;">Sistema de Órdenes</span>
  </div>
  <div style="display:flex;align-items:center;">
    <span style="display:inline-flex;align-items:center;margin-right:18px;">
      <span style="display:inline-block;width:32px;height:32px;background:#1976d2;color:#fff;border-radius:50%;text-align:center;line-height:32px;font-weight:bold;margin-right:10px;">
        <?php echo $initial; ?>
      </span>
      <span style="color:#fff;">
        <?php echo htmlspecialchars($user_name . ' ' . $user_lastname); ?>
        <?php if ($role): ?>
          (<?php echo htmlspecialchars($role); ?>)
        <?php endif; ?>
      </span>
    </span>
    <a href="index.php?action=logout" style="color:#fff;background:#c00;padding:6px 14px;border-radius:4px;text-decoration:none;">Cerrar sesión</a>
  </div>
</nav>
