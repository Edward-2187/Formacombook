<?php
session_start();
include 'includes/conexion.php';
include 'includes/header.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Consulta de datos del usuario
$usuario = $_SESSION['usuario'];
$sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
$resultado = $conexion->query($sql);
$datos = $resultado->fetch_assoc();
?>

<h1>Perfil de <?php echo $datos['usuario']; ?></h1>
<img src="uploads/fotos/<?php echo $datos['foto']; ?>" alt="Foto de perfil" width="150">
<p>Nombre: <?php echo $datos['nombre']; ?></p>
<p>Email: <?php echo $datos['email']; ?></p>
<a href="subir_foto.php">Cambiar foto</a>






