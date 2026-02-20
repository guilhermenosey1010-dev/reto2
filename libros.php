<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Libros - Biblioteca Virtual</title>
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
    <section class="catalogo sombra">
      <h1>Catálogo de Libros</h1>
      <div class="catalogo-contenedor">
        <div class="tarjeta">
          <img src="../IMAGE/harry.jpeg" alt="Harry Potter">
          <p>Harry Potter y la piedra filosofal</p>
        </div>
        <div class="tarjeta">
          <img src="../IMAGE/hobbit.jpeg" alt="El Hobbit">
          <p>El Señor de los Anillos: La Comunidad del Anillo</p>
        </div>
        <div class="tarjeta">
          <img src="../IMAGE/quijote.jpg" alt="Don Quijote">
          <p>Don Quijote</p>
        </div>
        <div class="tarjeta">
          <img src="../IMAGE/cien.jpg" alt="Cien años de soledad">
          <p>Cien años de soledad</p>
        </div>
        <div class="tarjeta">
          <img src="../IMAGE/principito.jpg" alt="El Principito">
          <p>El Principito</p>
        </div>
        <div class="tarjeta">
          <img src="../IMAGE/1984.jpg" alt="1984">
          <p>1984 – George Orwell</p>
        </div>
      </div>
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