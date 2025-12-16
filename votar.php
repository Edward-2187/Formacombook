<?php
require_once "includes/conexion.php";
require_once "includes/funciones.php";

if(!usuarioLogueado()) {
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'], $_GET['tipo'])) {
    header("Location: index.php");
    exit;
}

$foto_id = (int)$_GET['id'];
$tipo = $_GET['tipo'];

if(!in_array($tipo, ['like', 'dislike'])) {
    header("Location: index.php");
    exit;
}

$cn = conectar();

/* comprobar si ya votó */
$sql = "SELECT id FROM votos WHERE usuario_id=? AND foto_id=?";
$stmt = $cn->prepare($sql);
$stmt->bind_param("ii", $_SESSION['usuario_id'], $foto_id);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0) {
    // ya votó → actualizar voto
    $sql = "UPDATE votos SET tipo=? WHERE usuario_id=? AND foto_id=?";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("sii", $tipo, $_SESSION['usuario_id'], $foto_id);
    $stmt->execute();
} else {
    // nuevo voto
    $sql = "INSERT INTO votos (usuario_id, foto_id, tipo) VALUES (?,?,?)";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("iis", $_SESSION['usuario_id'], $foto_id, $tipo);
    $stmt->execute();
}

header("Location: index.php");
exit;

