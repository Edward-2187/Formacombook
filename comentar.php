<?php
require_once "includes/conexion.php";
require_once "includes/funciones.php";

if(!usuarioLogueado()) {
    header("Location: login.php");
    exit;
}

if(!isset($_POST['foto_id'], $_POST['comentario'])) {
    header("Location: index.php");
    exit;
}

$foto_id = (int)$_POST['foto_id'];
$comentario = trim($_POST['comentario']);

if($comentario == "") {
    header("Location: index.php");
    exit;
}

$cn = conectar();

$sql = "INSERT INTO comentarios (usuario_id, foto_id, comentario)
        VALUES (?,?,?)";
$stmt = $cn->prepare($sql);
$stmt->bind_param("iis", $_SESSION['usuario_id'], $foto_id, $comentario);
$stmt->execute();

header("Location: index.php");
exit;
