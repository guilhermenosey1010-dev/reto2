<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "biblioteca");
if ($conexion->connect_error) die("Error de conexión");

$mensaje = "";

if (isset($_POST['registrar'])) {
    $usuario = $conexion->real_escape_string($_POST['usuario']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $dni = $conexion->real_escape_string($_POST['dni']);
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $tlf = $conexion->real_escape_string($_POST['tlf']);
    $num_seg_social = $conexion->real_escape_string($_POST['num_seg_social']);
    
    $check = $conexion->query("SELECT * FROM usuarios WHERE usuario='$usuario' OR email='$email' OR DNI_usu='$dni'");
    
    if ($check->num_rows > 0) {
        $mensaje = "❌ El usuario, email o DNI ya están registrados";
    } else {
        $sql = "INSERT INTO usuarios (usuario, password, DNI_usu, nom_usu, email, tlf, num_seg_social, cod_penalizacion) 
                VALUES ('$usuario', '$password', '$dni', '$nombre', '$email', '$tlf', '$num_seg_social', 4)";
        
        if ($conexion->query($sql)) {
            $mensaje = "✅ Registro exitoso. <a href='login.php'>Inicia sesión</a>";
        } else {
            $mensaje = "❌ Error: " . $conexion->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro - Biblioteca Virtual</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" type="image/x-icon" href="/IMAGE/somo.png">
</head>
<body class="lo">
  <form class="login-form" method="post">
    <h2>Registro de Usuario</h2>
    
    <?php if ($mensaje): ?>
      <div style="background: <?php echo strpos($mensaje, '✅') !== false ? '#d4edda' : '#f8d7da'; ?>; 
                  color: <?php echo strpos($mensaje, '✅') !== false ? '#155724' : '#721c24'; ?>;
                  padding: 10px; margin-bottom: 15px; border-radius: 5px;">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>
    
    <label>Usuario:</label>
    <input type="text" name="usuario" required>
    
    <label>Contraseña:</label>
    <input type="password" name="password" required>
    
    <label>DNI:</label>
    <input type="text" name="dni" placeholder="12345678A" required>
    
    <label>Nombre completo:</label>
    <input type="text" name="nombre" required>
    
    <label>Email:</label>
    <input type="email" name="email" required>
    
    <label>Teléfono:</label>
    <input type="text" name="tlf" placeholder="600123456">
    
    <label>Nº Seguridad Social:</label>
    <input type="text" name="num_seg_social">
    
    <button type="submit" name="registrar">Registrarse</button>
    
    <p class="registro">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
  </form>
</body>
</html>