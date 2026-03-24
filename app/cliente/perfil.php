<?php
// /app/cliente/perfil.php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

// Obtener datos actuales del usuario
$stmt = $conn->prepare("SELECT nombre, email, telefono FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>
<?php if (isset($_SESSION['mensaje_perfil'])): ?>
    <div class="alert alert-success"><?= $_SESSION['mensaje_perfil']; unset($_SESSION['mensaje_perfil']); ?></div>
<?php endif; ?>
<?php if (isset($_SESSION['errores_perfil'])): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($_SESSION['errores_perfil'] as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php unset($_SESSION['errores_perfil']); ?>
<?php endif; ?>

<div class="perfil-container">
    <h1>Mi Perfil</h1>
    <form action="<?= BASE_URL ?>/backend/actualizar_perfil.php" method="POST" class="perfil-form">
        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
        </div>
        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
        </div>
        <div class="form-group">
            <label>Teléfono (opcional):</label>
            <input type="text" name="telefono" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
        </div>
        <hr>
        <h3>Cambiar contraseña</h3>
        <div class="form-group">
            <label>Contraseña actual:</label>
            <input type="password" name="password_actual">
        </div>
        <div class="form-group">
            <label>Nueva contraseña (mínimo 6 caracteres):</label>
            <input type="password" name="password_nueva">
        </div>
        <div class="form-group">
            <label>Confirmar nueva contraseña:</label>
            <input type="password" name="password_confirm">
        </div>
        <button type="submit" class="btn">Guardar cambios</button>
        <a href="index.php" class="btn-cancel">Cancelar</a>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>