<?php
// /app/cliente/index.php
require_once __DIR__ . '/../../config.php';
session_start();

// No es necesario forzar login, es público
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener banner, misión y visión
$stmt = $conn->prepare("SELECT mision, vision, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$info = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bohemius Tattoo Studio</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <?php include ROOT_PATH . '/includes/header.php'; ?>

    <!-- Banner principal -->
    <?php if (!empty($info['banner_principal'])): ?>
        <div class="banner-principal">
            <img src="<?= UPLOAD_URL . urlencode($info['banner_principal']) ?>" alt="Banner Bohemius">
        </div>
    <?php endif; ?>

    <div class="container">
        <section class="mision-vision">
            <h2>Nuestra misión</h2>
            <p><?= nl2br(htmlspecialchars($info['mision'] ?? '')) ?></p>
            <h2>Nuestra visión</h2>
            <p><?= nl2br(htmlspecialchars($info['vision'] ?? '')) ?></p>
        </section>
    </div>

    <?php include ROOT_PATH . '/includes/footer.php'; ?>
</body>
</html>