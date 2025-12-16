<?php
require_once "includes/conexion.php";
$cn = conectar();

if($_POST){
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("sss", $nombre, $email, $password);
    $stmt->execute();

    header("Location: login.php");
}
?>

<?php include "includes/header.php"; ?>

<div class="login-container">
    <div class="login-card registro-card">
        <h2>Registro</h2>

        <form method="post">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>

            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="telefono" placeholder="Teléfono" required>

            <input type="text" name="direccion" placeholder="Dirección" required>
            <input type="text" name="codigo_postal" placeholder="Código Postal" required>
            <input type="text" name="pais" placeholder="País" required>

            <input type="text" name="documento" placeholder="NIF / Pasaporte" required>

            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="password2" placeholder="Repetir contraseña" required>

            <button>Registrarse</button>
        </form>

        <p class="registro-link">
            ¿Ya tienes cuenta?
            <a href="login.php">Inicia sesión</a>
        </p>
    </div>
</div>

<?php include "includes/footer.php"; ?>

