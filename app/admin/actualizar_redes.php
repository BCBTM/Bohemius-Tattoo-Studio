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
    <h1>Actualizar Redes Sociales</h1>
    <form method="post" action="guardar_redes.php">
        <div class="form-group">
            <label>Instagram URL</label>
            <input type="url" name="instagram" value="https://www.instagram.com/bohemius.tattoostudio/" required>
        </div>
        <div class="form-group">
            <label>Facebook URL</label>
            <input type="url" name="facebook" value="https://www.facebook.com/profile.php?id=100086259794438" required>
        </div>
        <button type="submit" class="btn-guardar">Guardar cambios</button>
        <a href="<?= BASE_URL ?>/app/admin/" class="btn-volver">Volver</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>