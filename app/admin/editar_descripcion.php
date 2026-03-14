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
    <h1>Actualizar Descripción</h1>
    <form method="post" action="guardar-descripcion.php">
        <div class="form-group">
            <label>Nuestra misión</label>
            <textarea name="mision" rows="5" required><?= htmlspecialchars($mision) ?></textarea>
        </div>
        <div class="form-group">
            <label>Nuestra visión</label>
            <textarea name="vision" rows="5" required><?= htmlspecialchars($vision) ?></textarea>
        </div>
        <button type="submit" class="btn-guardar">Guardar cambios</button>
        <a href="<?= BASE_URL ?>/app/admin/" class="btn-volver">Volver</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>