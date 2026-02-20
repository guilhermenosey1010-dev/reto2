<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "biblioteca");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$usuario = $conexion->real_escape_string($_POST["usuario"]);
$password = $_POST["password"];

$sql = "SELECT * FROM usuarios WHERE usuario='$usuario' OR email='$usuario'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    
    if (password_verify($password, $fila['password'])) {
        $_SESSION['cod_usu'] = $fila['cod_usu'];
        $_SESSION['usuario'] = $fila['usuario'];
        $_SESSION['nombre'] = $fila['nom_usu'];
        
        header("Location: index.php");
        exit;
    } else {
        echo "Usuario o contraseña incorrectos";
    }
} else {
    echo "Usuario o contraseña incorrectos";
}

$conexion->close();
?>