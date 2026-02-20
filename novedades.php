<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Novedades - Biblioteca Virtual</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" type="image/x-icon" href="/IMAGE/somo.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="header-superior" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px;">
       <img src="../IMAGE/infochips.png" alt="logo de infochips" width="300px">
       
       <div style="display: flex; align-items: center; gap: 15px;">
           <?php if (isset($_SESSION['cod_usu'])): ?>
               <span style="background: #003366; color: white; padding: 8px 15px; border-radius: 20px; font-size: 14px;">
                   👤 <?php echo $_SESSION['nombre'] ?? $_SESSION['usuario']; ?>
               </span>
               <a href="logout.php" style="background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">
                   Cerrar sesión
               </a>
           <?php else: ?>
               <a href="login.php" style="background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px;">
                   Iniciar sesión
               </a>
           <?php endif; ?>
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
    <div class="contenedor-novedades">
      <h2>Últimas Novedades</h2>
      <p>Descubre los nuevos libros que han llegado a nuestra biblioteca</p>
      
      <div class="novedades-grid">
        <div class="novedad">
          <img src="../IMAGE/novedad1.jpg" alt="Novedad 1">
          <h3>El Último Libro</h3>
          <p>Una historia fascinante que no te puedes perder</p>
        </div>
        <div class="novedad">
          <img src="../IMAGE/novedad2.jpg" alt="Novedad 2">
          <h3>Aventuras Sin Límites</h3>
          <p>Un viaje increíble a través de la imaginación</p>
        </div>
        <div class="novedad">
          <img src="../IMAGE/novedad3.jpg" alt="Novedad 3">
          <h3>Misterios Ocultos</h3>
          <p>Descubre los secretos mejor guardados</p>
        </div>
      </div>
      
      <div class="volver-inicio">
        <a href="index.php" class="boton-volver">Volver al Inicio</a>
      </div>
    </div>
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