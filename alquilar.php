<?php
session_start();
if (!isset($_SESSION['cod_usu'])) {
    header("Location: login.php");
    exit;
}

$conexion = new mysqli("localhost", "root", "", "biblioteca");
if ($conexion->connect_error) {
    die("Error de conexión");
}

$cod_usu = $_SESSION['cod_usu'];
$mensaje = "";
$tipo_mensaje = "";

if (isset($_POST['alquilar'])) {
    $cod_libro = (int)$_POST['cod_libro'];
    
    $user = $conexion->query("SELECT cod_penalizacion FROM usuarios WHERE cod_usu = $cod_usu");
    $user_data = $user->fetch_assoc();
    
    if ($user_data['cod_penalizacion'] != 4) {
        $mensaje = "❌ No puedes alquilar. Tienes una penalización pendiente.";
        $tipo_mensaje = "error";
    } else {
        $sql = "SELECT cod_ejemplar FROM ejemplares25 
                WHERE cod_libro = $cod_libro 
                AND cod_ejemplar NOT IN (SELECT cod_ejemplar FROM prestamos25 WHERE fecha_devolucion IS NULL)
                LIMIT 1";
        $res = $conexion->query($sql);
        
        if ($res->num_rows > 0) {
            $ej = $res->fetch_assoc();
            $fecha_limite = date('Y-m-d', strtotime('+15 days'));
            
            $sql2 = "INSERT INTO prestamos25 (cod_usu, cod_ejemplar, fecha_prestamo, fecha_limite, estado) 
                     VALUES ($cod_usu, " . $ej['cod_ejemplar'] . ", CURDATE(), '$fecha_limite', 'activo')";
            
            if ($conexion->query($sql2)) {
                $mensaje = "✅ ¡Libro alquilado! Fecha límite: " . date('d/m/Y', strtotime($fecha_limite));
                $tipo_mensaje = "exito";
            } else {
                $mensaje = "❌ Error al procesar el alquiler";
                $tipo_mensaje = "error";
            }
        } else {
            $mensaje = "❌ No hay ejemplares disponibles";
            $tipo_mensaje = "error";
        }
    }
}

$libros = $conexion->query("SELECT * FROM libros25 ORDER BY titulo");

$prestamos = $conexion->query("SELECT p.cod_prestamo, l.titulo, p.fecha_prestamo, p.fecha_limite
                               FROM prestamos25 p
                               JOIN ejemplares25 e ON p.cod_ejemplar = e.cod_ejemplar
                               JOIN libros25 l ON e.cod_libro = l.cod_libro
                               WHERE p.cod_usu = $cod_usu AND p.fecha_devolucion IS NULL
                               ORDER BY p.fecha_limite ASC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alquilar Libros - Biblioteca Virtual</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" type="image/x-icon" href="/IMAGE/somo.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    .user-info { background: #003366; color: white; padding: 10px 20px; border-radius: 5px; margin-right: 15px; }
    .header-flex { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding: 20px; background: white; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); }
    .mensaje { padding: 12px; margin: 20px 0; border-radius: 5px; text-align: center; font-weight: bold; }
    .mensaje.exito { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    .mensaje.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    .btn-alquilar { background: #003366; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; margin-top: 10px; }
    .btn-alquilar:hover { background: #00509e; }
    .retraso { color: red; font-weight: bold; }
    .activo { color: green; }
    table { width: 100%; border-collapse: collapse; margin-top: 30px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0px 4px 10px rgba(0,0,0,0.2); }
    th { background: #003366; color: white; padding: 12px; }
    td { padding: 12px; border-bottom: 1px solid #ddd; }
    .logout-btn { background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
  </style>
</head>
<body>
  <header>
    <div class="header-superior" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px;">
      <img src="../IMAGE/infochips.png" alt="logo de infochips" width="300px">
      <div style="display: flex; align-items: center; gap: 15px;">
        <span style="background: #003366; color: white; padding: 8px 15px; border-radius: 20px; font-size: 14px;">
          👤 <?php echo $_SESSION['nombre'] ?? $_SESSION['usuario']; ?>
        </span>
        <a href="logout.php" style="background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold;">
          Cerrar sesión
        </a>
      </div>
    </div>

    <nav class="menu">
      <div class="menu-hamburguesa">
        <span class="hamburger">&#9776;</span>
        <ul class="menu-lista">
          <li><a href="index.php">Inicio</a></li>
          <li class="submenu">
            <a href="#">Catálogo ▾</a>
            <ul class="dropdown">
              <li><a href="libros.php">Libros</a></li>
              <li><a href="mangas.php">Mangas</a></li>
              <li><a href="novedades.php">Novedades</a></li>
            </ul>
          </li>
          <li class="submenu">
            <a href="#">Juegos ▾</a>
            <ul class="dropdown">
              <li><a href="juegoC.php">Juego</a></li>
              <li><a href="juegocoche.php">Juego Coche</a></li>
            </ul>
          </li>
          <li><a href="alquilar.php">Alquilar Libros</a></li>
          <li><a href="ubicacionsomo.php">Ubicación</a></li>
          <li><a href="contacto.php">Contacto</a></li>
        </ul>
      </div>
    </nav>
  </header>

  <main>
    <div class="header-flex">
      <h1>📚 Alquilar Libros</h1>
    </div>

    <?php if ($mensaje): ?>
      <div class="mensaje <?php echo $tipo_mensaje; ?>">
        <?php echo $mensaje; ?>
      </div>
    <?php endif; ?>

    <section class="catalogo sombra">
      <h2>Libros Disponibles</h2>
      <div class="catalogo-contenedor">
        <?php if ($libros->num_rows == 0): ?>
          <p>No hay libros disponibles en este momento.</p>
        <?php else: ?>
          <?php while($libro = $libros->fetch_assoc()): ?>
            <div class="tarjeta">
              <?php
                $imagen = "default.jpg";
                if ($libro['cod_libro'] == 1) $imagen = "harry.jpeg";
                elseif ($libro['cod_libro'] == 2) $imagen = "hobbit.jpeg";
                elseif ($libro['cod_libro'] == 3) $imagen = "quijote.jpg";
                elseif ($libro['cod_libro'] == 4) $imagen = "cien.jpg";
                elseif ($libro['cod_libro'] == 5) $imagen = "principito.jpg";
                elseif ($libro['cod_libro'] == 6) $imagen = "1984.jpg";
              ?>
              <img src="../IMAGE/<?php echo $imagen; ?>" 
                   alt="<?php echo $libro['titulo']; ?>"
                   style="width: 100%; height: 200px; object-fit: cover;">
              <h3 style="margin: 10px; color: #003366;"><?php echo $libro['titulo']; ?></h3>
              <p><strong>ISBN:</strong> <?php echo $libro['ISBN']; ?></p>
              <form method="post">
                <input type="hidden" name="cod_libro" value="<?php echo $libro['cod_libro']; ?>">
                <button type="submit" name="alquilar" class="btn-alquilar">📖 Alquilar (15 días)</button>
              </form>
            </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </section>

    <section class="sombra" style="padding: 20px; margin-top: 30px;">
      <h2>📋 Mis Préstamos Activos</h2>
      
      <?php if ($prestamos->num_rows == 0): ?>
        <p style="text-align: center; padding: 20px;">No tienes libros prestados actualmente.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr>
              <th>Libro</th>
              <th>Fecha préstamo</th>
              <th>Fecha límite</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
            <?php while($p = $prestamos->fetch_assoc()): 
              $hoy = date('Y-m-d');
              $retraso = $hoy > $p['fecha_limite'];
            ?>
            <tr>
              <td><?php echo $p['titulo']; ?></td>
              <td><?php echo date('d/m/Y', strtotime($p['fecha_prestamo'])); ?></td>
              <td class="<?php echo $retraso ? 'retraso' : ''; ?>">
                <?php echo date('d/m/Y', strtotime($p['fecha_limite'])); ?>
              </td>
              <td class="<?php echo $retraso ? 'retraso' : 'activo'; ?>">
                <?php echo $retraso ? '🔴 VENCIDO' : '✅ Activo'; ?>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </section>
  </main>

  <footer>
    <p>Síguenos en nuestras redes sociales:</p>
    <div class="redes">
      <a href="https://www.facebook.com" target="_blank">
        <img src="../IMAGE/10464408.png" alt="Facebook">
      </a>
      <a href="https://www.twitter.com" target="_blank">
        <img src="../IMAGE/X.jpg" alt="Twitter">
      </a>
      <a href="https://www.instagram.com/info_chips_sa/" target="_blank">
        <img src="../IMAGE/instagram-logo-instagram-icon-transparent-free-png.webp" alt="Instagram">
      </a>
    </div>
    <p>© 2025 Biblioteca Virtual - Todos los derechos reservados</p>
  </footer>
</body>
</html>

<?php $conexion->close(); ?>