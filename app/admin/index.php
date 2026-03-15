<?php
// /app/admin/index.php
require_once __DIR__ . '/../../config.php';      // Constantes BASE_URL, ROOT_PATH
require_once ROOT_PATH . '/backend/conexion.php'; // Conexión a la BD (define $conn)
session_start();

// Verificar rol de admin
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// Ahora sí, $conn está disponible
$stmt = $conn->prepare("SELECT mision, vision, instagram, facebook, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

// Incluir el header después de la lógica PHP
include ROOT_PATH . '/includes/header.php';
?>

<?php if (isset($_GET['success']) && $_GET['success'] == 'descripcion'): ?>
    <div class="alert alert-success">Misión y visión actualizadas correctamente.</div>
<?php elseif (isset($_GET['error']) && $_GET['error'] == 'descripcion'): ?>
    <div class="alert alert-danger">Error al actualizar.</div>
<?php endif; ?>

<div class="admin-dashboard">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['nombre']) ?></h1>

    <!-- Sección de Misión y Visión -->
    <section class="info-section">
        <h2>Misión y Visión</h2>
        <div class="current-info">
            <h3>Misión actual</h3>
            <p><?= nl2br(htmlspecialchars($info['mision'])) ?></p>
            <h3>Visión actual</h3>
            <p><?= nl2br(htmlspecialchars($info['vision'])) ?></p>
        </div>
        <a href="editar_descripcion.php" class="btn">Actualizar descripción</a>
    </section>

    <!-- Sección de Redes Sociales -->
    <section class="info-section">
        <h2>Redes Sociales</h2>
        <ul>
            <li>Instagram: <?= htmlspecialchars($info['instagram']) ?></li>
            <li>Facebook: <?= htmlspecialchars($info['facebook']) ?></li>
        </ul>
        <a href="actualizar_redes.php" class="btn">Actualizar redes</a>
    </section>

    <!-- Sección del Banner Principal -->
    <section class="info-section">
        <h2>Banner Principal (Home del cliente)</h2>
        <?php if (!empty($info['banner_principal'])): ?>
            <div class="current-banner">
                <img src="<?= BASE_URL . '/' . $info['banner_principal'] ?>" alt="Banner actual" style="max-width: 300px; max-height: 200px;">
            </div>
        <?php else: ?>
            <p>No hay banner actualmente.</p>
        <?php endif; ?>
        <a href="subir_foto.php" class="btn">Actualizar imagen</a>
    </section>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>