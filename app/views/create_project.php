<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$mysqli = new mysqli('localhost', 'root', '', 'orders_db');
if ($mysqli->connect_error) {
    die('Error de conexión: ' . $mysqli->connect_error);
}

$users = [];
$sql = "SELECT id, CONCAT(first_name, ' ', last_name1, ' ', last_name2) AS full_name FROM users WHERE active = 1";
$result = $mysqli->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Crear Proyecto | ACEMA</title>
  <link rel="stylesheet" href="css/dashboard.css">
  <link rel="stylesheet" href="css/create_project.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <?php include __DIR__ . '/partials/layout_nav_sidebar.php'; ?>
  <main>
    <form method="post" action="index.php?action=save_project" class="request-form" style="max-width:500px;">
      <h2>Crear Nuevo Proyecto</h2>

      <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-error">
          <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($errorMsg) ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($successMsg)): ?>
        <div class="alert alert-success">
          <i class="fas fa-check-circle"></i> <?= htmlspecialchars($successMsg) ?>
        </div>
      <?php endif; ?>

      <div class="form-group">
        <label for="name"><strong>Nombre del Proyecto</strong></label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="255"
          value="<?= isset($formData['name']) ? htmlspecialchars($formData['name']) : '' ?>">
      </div>

      <div class="form-group">
        <label for="director_id"><strong>Director del Proyecto</strong></label>
        <select id="director_id" name="director_id" class="form-control" required>
          <option value="">-- Selecciona un director --</option>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['id']; ?>" <?= (isset($formData['director_id']) && $formData['director_id'] == $user['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($user['full_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="project_manager_id"><strong>Gerente del Proyecto</strong></label>
        <select id="project_manager_id" name="project_manager_id" class="form-control" required>
          <option value="">-- Selecciona un gerente --</option>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['id']; ?>" <?= (isset($formData['project_manager_id']) && $formData['project_manager_id'] == $user['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($user['full_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="general_manager_id"><strong>Gerente General</strong></label>
        <select id="general_manager_id" name="general_manager_id" class="form-control" required>
          <option value="">-- Selecciona un gerente general --</option>
          <?php foreach ($users as $user): ?>
            <option value="<?= $user['id']; ?>" <?= (isset($formData['general_manager_id']) && $formData['general_manager_id'] == $user['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($user['full_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button type="submit" class="btn">
        <i class="fas fa-plus"></i> Crear Proyecto
      </button>
    </form>
  </main>
</body>
</html>
