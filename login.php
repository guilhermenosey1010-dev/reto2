<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Biblioteca Virtual</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" type="image/x-icon" href="/IMAGE/somo.png">
</head>
<body class="lo">
  <form class="login-form" action="procesar_login.php" method="post">
    <h2>Iniciar sesión</h2>

    <label for="usuario">Usuario o Email</label>
    <input type="text" id="usuario" name="usuario" placeholder="tuemail@ejemplo.com" required autofocus>

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" placeholder="••••••••" required>

    <div class="extras">
      <label>
        <input type="checkbox" name="recordar"> Recordarme
      </label>
      <a href="#">¿Olvidaste tu contraseña?</a>
    </div>

    <button type="submit">Entrar</button>

    <p class="registro">¿No tienes cuenta? <a href="registro.php">regístrate aquí</a></p>
  </form>
</body>
</html>