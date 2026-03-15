<?php
// /app/admin/index.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar rol de admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener datos actuales
$stmt = $conn->prepare("SELECT mision, vision, instagram, facebook, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-dashboard">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>

    <!-- Mensajes de éxito -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php if ($_GET['success'] == 'descripcion') echo "✅ Misión y visión actualizadas."; ?>
            <?php if ($_GET['success'] == 'redes') echo "✅ Redes sociales actualizadas."; ?>
            <?php if ($_GET['success'] == 'banner') echo "✅ Banner actualizado."; ?>
        </div>
    <?php endif; ?>

    <!-- SECCIÓN MISIÓN Y VISIÓN (con botón a editar_descripcion.php) -->
    <section class="info-section">
        <h2>📝 Misión y Visión</h2>
        <div class="current-info">
            <p><strong>Misión actual:</strong> <?= nl2br(htmlspecialchars($info['mision'] ?? 'No definida')) ?></p>
            <p><strong>Visión actual:</strong> <?= nl2br(htmlspecialchars($info['vision'] ?? 'No definida')) ?></p>
        </div>
        <a href="editar_descripcion.php" class="btn">Actualizar Descripción</a>
    </section>

    <!-- SECCIÓN REDES SOCIALES -->
    <section class="info-section">
        <h2>🌐 Redes Sociales</h2>
        <p><strong>Instagram:</strong> <?= htmlspecialchars($info['instagram'] ?? 'No configurado') ?></p>
        <p><strong>Facebook:</strong> <?= htmlspecialchars($info['facebook'] ?? 'No configurado') ?></p>
        <a href="actualizar_redes.php" class="btn">Actualizar Redes</a>
    </section>

    <!-- SECCIÓN BANNER PRINCIPAL -->
    <section class="info-section">
        <h2>🖼️ Banner Principal</h2>
        <?php if (!empty($info['banner_principal'])): ?>
            <div class="current-banner">
                <img src="<?= BASE_URL ?>/ver_imagen.php?file=<?= urlencode($info['banner_principal']) ?>" alt="Banner" style="max-width: 300px; border:1px solid #ddd;">
            </div>
        <?php else: ?>
            <p>No hay banner actualmente.</p>
        <?php endif; ?>
        <a href="subir_foto.php" class="btn">Subir / Cambiar Banner</a>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>