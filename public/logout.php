<?php
session_start();
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Cerrando sesión...</title>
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
      0% { transform: rotate(0deg);}
      100% { transform: rotate(360deg);}
    }
  </style>
  <script>
    setTimeout(function() {
      window.location.href = "index.php";
    }, 1200);
  </script>
</head>
<body>
  <div class="logout-animation">
    <div class="spinner"></div>
    <h2>Cerrando sesión...</h2>
  </div>
</body>
</html>
