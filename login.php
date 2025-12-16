<?php
require_once "includes/conexion.php";
$cn = conectar();

if($_POST){
    $sql = "SELECT * FROM usuarios WHERE email=?";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("s", $_POST['email']);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();

    if($u && password_verify($_POST['password'], $u['password'])){
        $_SESSION['usuario_id'] = $u['id'];
        $_SESSION['nombre'] = $u['nombre'];
        header("Location: index.php");
    }
}
?>

<?php include "includes/header.php"; ?>

<div class="login-container">
    <div class="login-card">
        <h2>Iniciar sesión</h2>

        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button>Entrar</button>
        </form>

        <p class="registro-link">
            ¿No tienes cuenta?
            <a href="registro.php">Regístrate</a>
        </p>
    </div>
</div>

<?php include "includes/footer.php"; ?>
