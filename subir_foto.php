<?php
require_once "includes/conexion.php";
require_once "includes/funciones.php";

if(!usuarioLogueado()) header("Location: login.php");

$cn = conectar();

/* SUBIR FOTO */
if(isset($_FILES['foto'])) {
    $nombre = time() . "_" . $_FILES['foto']['name'];
    $ruta = "uploads/fotos/" . $nombre;
    move_uploaded_file($_FILES['foto']['tmp_name'], $ruta);

    $sql = "INSERT INTO fotos (usuario_id, ruta) VALUES (?, ?)";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("is", $_SESSION['usuario_id'], $ruta);
    $stmt->execute();
}

/* ELIMINAR FOTO */
if(isset($_GET['eliminar'])) {
    $foto_id = $_GET['eliminar'];

    // comprobar que la foto es del usuario
    $sql = "SELECT ruta FROM fotos WHERE id=? AND usuario_id=?";
    $stmt = $cn->prepare($sql);
    $stmt->bind_param("ii", $foto_id, $_SESSION['usuario_id']);
    $stmt->execute();
    $res = $stmt->get_result();

    if($foto = $res->fetch_assoc()) {
        unlink($foto['ruta']); // borrar archivo
        $sql = "DELETE FROM fotos WHERE id=?";
        $stmt = $cn->prepare($sql);
        $stmt->bind_param("i", $foto_id);
        $stmt->execute();
    }

    header("Location: subir_foto.php");
    exit;
}

/* LISTAR FOTOS DEL USUARIO */
$sql = "SELECT * FROM fotos WHERE usuario_id=? ORDER BY fecha_subida DESC";
$stmt = $cn->prepare($sql);
$stmt->bind_param("i", $_SESSION['usuario_id']);
$stmt->execute();
$fotos = $stmt->get_result();
?>

<?php include "includes/header.php"; ?>

<div class="container">

    <h2>Mis Fotos</h2>

    <!-- Botón Atrás -->
    <a href="index.php" class="btn-atras">⬅ Volver</a>

    <!-- Formulario de subida -->
    <form method="post" enctype="multipart/form-data" class="form-subir">
        <input type="file" name="foto" required>
        <button>Subir Foto</button>
    </form>

    <!-- Galería de fotos -->
    <div class="galeria">
    <?php while($f = $fotos->fetch_assoc()): ?>
        <div class="card">
            <div class="card-img">
                <img src="<?= $f['ruta'] ?>" alt="foto">
            </div>
            <div class="acciones">
                <a class="btn-eliminar"
                   href="subir_foto.php?eliminar=<?= $f['id'] ?>"
                   onclick="return confirm('¿Eliminar esta foto?')">
                   🗑 Eliminar
                </a>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>

