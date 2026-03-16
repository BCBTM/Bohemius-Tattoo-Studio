<?php
// index.php (raíz) - Home público
require_once __DIR__ . '/config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener información del estudio (misión, visión, banner)
$stmt = $conn->prepare("SELECT mision, vision, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="public-home">
    <?php if (!empty($info['banner_principal'])): ?>
        <div class="banner">
            <img src="<?= BASE_URL ?>/ver_imagen.php?file=<?= urlencode($info['banner_principal']) ?>" alt="Banner">
        </div>
    <?php endif; ?>

    <section class="mission-vision">
        <h2>Nuestra misión</h2>
        <p><?= nl2br(htmlspecialchars($info['mision'] ?? '')) ?></p>

        <h2>Nuestra visión</h2>
        <p><?= nl2br(htmlspecialchars($info['vision'] ?? '')) ?></p>
    </section>

    <div class="call-to-action">
        <p>¿Quieres agendar una cita? <a href="<?= BASE_URL ?>/backend/login.php">Inicia sesión</a> o <a href="<?= BASE_URL ?>/backend/signup.php">regístrate</a>.</p>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>