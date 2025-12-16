<?php
require_once "includes/conexion.php";
require_once "includes/funciones.php";

$cn = conectar();

/* ===== CARGAR FOTOS ===== */
$sql = "
SELECT fotos.*, usuarios.nombre,
(SELECT COUNT(*) FROM votos 
 WHERE votos.foto_id = fotos.id AND tipo='like') AS votos
FROM fotos
JOIN usuarios ON fotos.usuario_id = usuarios.id
ORDER BY fotos.id DESC
";

$stmt = $cn->prepare($sql);
$stmt->execute();
$fotos = $stmt->get_result();
?>


<?php include "includes/header.php"; ?>

<div class="container">
    <h2>Galería de Fotos</h2>

    <div class="galeria">
    <?php while($f = $fotos->fetch_assoc()): ?>
        <div class="card">

            <!-- IMAGEN -->
            <div class="card-img">
                <img src="<?= htmlspecialchars($f['ruta']) ?>" alt="foto">
            </div>

            <!-- ACCIONES -->
            <div class="card-actions">
               <?php if(usuarioLogueado()): ?>
                   <a class="btn-like" href="votar.php?id=<?= $f['id'] ?>&tipo=like">👍 Me gusta</a>
                   <a class="btn-dislike" href="votar.php?id=<?= $f['id'] ?>&tipo=dislike">👎 No me gusta</a>
               <?php endif; ?>

                <span class="likes">❤️ <?= $f['votos'] ?> me gusta</span>
            </div>

            <!-- COMENTARIOS -->
            <div class="lista-comentarios">
            <?php
            $sqlC = "
            SELECT comentarios.*, usuarios.nombre
            FROM comentarios
            JOIN usuarios ON comentarios.usuario_id = usuarios.id
            WHERE foto_id=?
            ORDER BY fecha DESC
            ";
            $stmtC = $cn->prepare($sqlC);
            $stmtC->bind_param("i", $f['id']);
            $stmtC->execute();
            $comentarios = $stmtC->get_result();
            ?>
            <?php while($c = $comentarios->fetch_assoc()): ?>
                <p>
                    <strong><?= htmlspecialchars($c['nombre']) ?>:</strong>
                    <?= htmlspecialchars($c['comentario']) ?>
                </p>
            <?php endwhile; ?>
            </div>

            <?php if(usuarioLogueado()): ?>
                <form class="form-comentario" action="comentar.php" method="post">
                    <input type="hidden" name="foto_id" value="<?= $f['id'] ?>">
                    <input type="text" name="comentario" placeholder="Escribe un comentario..." required>
                    <button>💬</button>
                </form>
            <?php else: ?>
                <p class="login-msg">Inicia sesión para comentar</p>
            <?php endif; ?>

        </div>
    <?php endwhile; ?>
    </div>
</div>




<?php include "includes/footer.php"; ?>
