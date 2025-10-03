<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="css/register.css">
</head>
<body>
<?php if (isset($error)): ?>
  <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
  <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>
<form method="POST" action="">
  <input type="text" name="first_name" placeholder="Nombre" required>
  <input type="text" name="last_name1" placeholder="Apellido paterno" required>
  <input type="text" name="last_name2" placeholder="Apellido materno" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <input type="text" name="id_number" placeholder="ID/Número" required>
  <select name="role_id" required>
    <option value="">Seleccione un rol</option>
    <?php foreach ($roles as $role): ?>
      <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['name']); ?></option>
    <?php endforeach; ?>
  </select>
  <select name="position_id" required>
    <option value="">Seleccione un cargo</option>
    <?php foreach ($positions as $position): ?>
      <option value="<?php echo $position['id']; ?>"><?php echo htmlspecialchars($position['name']); ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Registrar</button>
</form>
<a href="../public/index.php">Volver al login</a>
</body>
</html>
