<?php
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/controllers/RegisterController.php';
require_once __DIR__ . '/../app/controllers/DashboardController.php';
require_once __DIR__ . '/../app/controllers/UserController.php';
require_once __DIR__ . '/../app/controllers/ProjectController.php';
require_once __DIR__ . '/../app/controllers/RequestController.php';

session_start();

$db = new PDO('mysql:host=localhost;dbname=orders_db', 'root', '');
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255 || strlen($password) > 255) {
    $error = "Datos de acceso inválidos";
  } else {
    $userModel = new User($db);
    $user = $userModel->authenticate($email, $password);
    if ($user) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['user_name'] = $user['first_name'] ?? '';
      $_SESSION['user_lastname'] = $user['last_name1'] ?? '';
      $_SESSION['user_role'] = $user['role_name'] ?? ''; // ← aquí el cambio
      date_default_timezone_set('America/Bogota');
      $_SESSION['last_login'] = date('Y-m-d H:i:s');
      ?>
      <!DOCTYPE html>
      <html lang="es">
      <head>
        <meta charset="UTF-8">
        <title>Iniciando sesión | ACEMA</title>
        <style>
          body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f4f6f8;
            font-family: Arial, sans-serif;
          }
          .logout-animation {
            text-align: center;
          }
          .spinner {
            margin: 20px auto;
            width: 48px;
            height: 48px;
            border: 6px solid #1976d2;
            border-top: 6px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
          }
          @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
          }
        </style>
        <script>
          setTimeout(() => { window.location.href = "index.php?action=dashboard"; }, 1200);
        </script>
      </head>
      <body>
        <div class="logout-animation">
          <div class="spinner"></div>
          <h2>Iniciando sesión...</h2>
        </div>
      </body>
      </html>
      <?php
      exit;
    } else {
      $error = "Email o contraseña incorrectos";
    }
  }
}

// Rutas de acciones
$action = $_GET['action'] ?? '';

if ($action === 'register') {
  (new RegisterController($db))->register(); exit;
}
if ($action === 'dashboard') {
  (new DashboardController($db))->index(); exit;
}
if ($action === 'users') {
  (new UserController($db))->index(); exit;
}
if ($action === 'add_user') {
  (new UserController($db))->add(); exit;
}
if ($action === 'edit_user') {
  (new UserController($db))->edit(); exit;
}
if ($action === 'reset_password') {
  (new UserController($db))->resetPassword(); exit;
}
if ($action === 'toggle_user') {
  (new UserController($db))->toggle(); exit;
}
if ($action === 'logout') {
  session_destroy();
  header('Location: index.php');
  exit;
}
if ($action === 'create_request') {
  if (!isset($_SESSION['user_id'])) {
    header('Location: index.php'); exit;
  }
  include __DIR__ . '/../app/views/create_request.php'; exit;
}
if ($action === 'create_project') {
  if (!isset($_SESSION['user_id'])) {
    header('Location: index.php'); exit;
  }
  (new ProjectController($db))->create(); exit;
}
if ($action === 'save_project') {
  if (!isset($_SESSION['user_id'])) {
    header('Location: index.php'); exit;
  }
  (new ProjectController($db))->save(); exit;
}
if ($action === 'save_request') {
  if (!isset($_SESSION['user_id'])) {
    header('Location: index.php'); exit;
  }
  (new RequestController($db))->save(); exit;
}
if ($action === 'my_requests') {
  include __DIR__ . '/../app/views/my_requests.php'; exit;
}
if ($action === 'view_request') {
  include __DIR__ . '/../app/views/view_request.php'; exit;
}
if ($action === 'approve_requests') {
  include __DIR__ . '/../app/views/approve_requests.php'; exit;
}
if ($action === 'approve_requests_action') {
    require_once __DIR__ . '/../app/controllers/approve_requests_action.php';
    $controller = new ApproveRequestsController($db);
    $controller->action();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar sesión | ACEMA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/login.css">
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <div class="login-logo">
        <!-- Corrige la ruta del logo -->
        <img src="images/logo.webp" alt="ACEMA Logo" style="max-width:120px;display:block;margin:0 auto;">
      </div>
      <h1>Bienvenido a ACEMA</h1>
      <p>Ingresa tus credenciales para continuar</p>
    </div>
    <form method="POST" action="index.php" class="login-form">
      <?php if ($error): ?>
        <div class="error-message">
          <i class="fas fa-exclamation-circle"></i>
          <span><?php echo htmlspecialchars($error); ?></span>
        </div>
      <?php endif; ?>
      <div class="form-group">
        <label for="email">Correo electrónico</label>
        <div class="input-with-icon" style="position:relative;">
          <i class="fas fa-envelope" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#888;"></i>
          <input type="email" id="email" name="email" class="form-control" placeholder="tu@email.com" required
            style="padding-left:36px;">
        </div>
      </div>
      <div class="form-group">
        <label for="password">Contraseña</label>
        <div class="input-with-icon" style="position:relative;">
          <i class="fas fa-lock" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#888;"></i>
          <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required
            style="padding-left:36px;">
          <i class="fas fa-eye password-toggle" id="togglePassword" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);cursor:pointer;color:#888;"></i>
        </div>
      </div>
      <button type="submit" class="btn">
        <i class="fas fa-sign-in-alt"></i> <strong>Iniciar sesión</strong> 
      </button>
    </form>
  </div>
  <script src="javascripts/login.js"></script>
</body>
</html>
</html>
