<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$datos = $_SESSION['user'] ?? null;

require_once __DIR__ . '/funciones.php'; // contiene usuarioLogueado()

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formacombook</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header>
    <h1>Formacombook</h1>
    <nav>
        <a href="index.php">Inicio</a>

       <?php if(usuarioLogueado()): ?>
    <a href="subir_foto.php">Subir Foto</a>
    <a href="logout.php">Salir</a>
<?php else: ?>
    <a href="login.php">Login</a>
    <a href="registro.php">Registro</a>
<?php endif; ?>

    </nav>
    
    <?php if(usuarioLogueado()): ?>
    <div class="user-menu">
       <img src="uploads/fotos/<?php echo $datos['foto'] ?? 'default.png'; ?>" alt="Foto de perfil" class="foto-perfil">
<span><?php echo $datos['usuario'] ?? 'Invitado'; ?></span>

        <ul>
            <li><a href="/formacombook/perfil.php">Perfil</a></li>
            <li><a href="/formacombook/logout.php">Cerrar sesión</a></li>
        </ul>
    </div>
    <?php endif; ?>
</header>

<main>

