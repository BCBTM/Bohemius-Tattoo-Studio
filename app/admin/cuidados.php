<?php
// /app/admin/cuidados.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener contenidos actuales
$stmt = $conn->prepare("SELECT * FROM contenido_cuidados WHERE tipo = 'Tatuaje'");
$stmt->execute();
$tatuaje = $stmt->get_result()->fetch_assoc();
$stmt->close();

$stmt = $conn->prepare("SELECT * FROM contenido_cuidados WHERE tipo = 'Perforación'");
$stmt->execute();
$perforacion = $stmt->get_result()->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Gestión de Contenidos de Cuidados</h1>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars(urldecode($_GET['mensaje'])) ?></div>
    <?php endif; ?>

    <form action="<?= BASE_URL ?>/backend/procesar_cuidados.php" method="POST" class="form-cuidados">
        <h2>Tatuajes</h2>
        <div class="form-group">
            <label>Título:</label>
            <input type="text" name="tatuaje_titulo" value="<?= htmlspecialchars($tatuaje['titulo'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Contenido:</label>
            <textarea name="tatuaje_contenido" rows="10" required><?= htmlspecialchars($tatuaje['contenido'] ?? '') ?></textarea>
        </div>

        <h2>Perforaciones</h2>
        <div class="form-group">
            <label>Título:</label>
            <input type="text" name="perforacion_titulo" value="<?= htmlspecialchars($perforacion['titulo'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Contenido:</label>
            <textarea name="perforacion_contenido" rows="10" required><?= htmlspecialchars($perforacion['contenido'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
    </form>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>