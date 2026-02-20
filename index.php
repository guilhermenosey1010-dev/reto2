<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca Virtual</title>
  <link rel="stylesheet" href="../CSS/style.css">
  <link rel="icon" type="image/x-icon" href="/IMAGE/somo.png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="header-superior" style="display: flex; justify-content: space-between; align-items: center; padding: 10px 20px;">
       <img src="../IMAGE/infochips.png" alt="logo de infochips" width="300px" height="auto">
       
       <!-- INFO DEL USUARIO -->
       <div style="display: flex; align-items: center; gap: 15px;">
           <?php if (isset($_SESSION['cod_usu'])): ?>
               <span style="background: #003366; color: white; padding: 8px 15px; border-radius: 20px; font-size: 14px; border: 1px solid white;">
                   👤 <?php echo $_SESSION['nombre'] ?? $_SESSION['usuario']; ?>
               </span>
               <a href="logout.php" style="background: #dc3545; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold;">
                   Cerrar sesión
               </a>
           <?php else: ?>
               <a href="login.php" style="background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: bold;">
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
    <section class="hero">
      <div class="overlay">
        <h1>Bienvenido a la Biblioteca Virtual InfoChips</h1>
        <p>Descubre un mundo de conocimiento y entretenimiento</p>
      </div>
    </section>

    <section class="bienvenida">
      <img src="../IMAGE/biblioteca.jpg" alt="Biblioteca">
    </section>

    <section class="servicios">
      <h2>Nuestros Servicios</h2>
      <div class="servicios-lista">
        <div class="servicio">
          <h3>📚 Préstamo de Libros</h3>
          <p>Alquila tus libros favoritos por 15 días</p>
        </div>
        <div class="servicio">
          <h3>💻 Sala de Estudio</h3>
          <p>Espacios cómodos para estudiar</p>
        </div>
        <div class="servicio">
          <h3>📱 Biblioteca Digital</h3>
          <p>Accede a recursos online</p>
        </div>
      </div>
    </section>

    <section class="horarios">
      <h2>Horarios</h2>
      <ul class="lista-horarios">
        <li>Lunes a Viernes: 9:00 - 20:00</li>
        <li>Sábados: 10:00 - 18:00</li>
        <li>Domingos: Cerrado</li>
      </ul>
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