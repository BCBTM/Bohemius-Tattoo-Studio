<?php
require_once __DIR__ . '/../../config.php';
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-form">
    <h1>Subir Foto</h1>
    <div class="image-current">
        <h3>Imagen Actual</h3>
        <img src="<?= BASE_URL ?>/img/home-default.jpg" alt="Actual" style="max-width: 300px;">
    </div>
    <form method="post" action="guardar-imagen.php" enctype="multipart/form-data">
        <div class="form-group">
            <label>Imagen Nueva</label>
            <input type="file" name="nueva_imagen" accept="image/*" required>
        </div>
        <button type="submit" class="btn-guardar">Subir imagen</button>
        <a href="<?= BASE_URL ?>/app/admin/" class="btn-volver">Volver</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>