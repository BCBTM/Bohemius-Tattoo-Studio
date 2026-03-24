<?php
// /app/admin/perfil.php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

// Obtener datos actuales
$stmt = $conn->prepare("SELECT nombre, email, telefono FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$admin = $stmt->get_result()->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Mi Perfil</h1>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars(urldecode($_GET['error'])) ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/backend/actualizar_admin.php" method="POST" class="formulario">
        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($admin['nombre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required>
        </div>
        <div class="form-group">
            <label>Teléfono:</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($admin['telefono'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>Nueva contraseña (dejar vacío para no cambiar):</label>
            <input type="password" name="new_password" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label>Confirmar nueva contraseña:</label>
            <input type="password" name="confirm_password">
        </div>
        <div class="form-actions">
            <button type="submit" class="btn">Guardar cambios</button>
            <a href="index.php" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>

<style>
    .btn-cancel {
        background-color: #000000;
        color: #ffffff;
        border: none;
        padding: 12px 25px;
        border-radius: 6px;
        cursor: pointer;
        font-size: 1rem;
    }
</style>

<?php include ROOT_PATH . '/includes/footer.php'; ?>