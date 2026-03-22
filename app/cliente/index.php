<?php
// /app/cliente/index.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener misión, visión y banner desde info_estudio
$stmt = $conn->prepare("SELECT mision, vision, banner_principal FROM info_estudio WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$info = $result->fetch_assoc();
$stmt->close();

$mision = $info['mision'] ?? '';
$vision = $info['vision'] ?? '';
$banner = $info['banner_principal'] ?? '';

include ROOT_PATH . '/includes/header.php';
?>

<!-- Sección del banner principal (fondo con overlay) -->
<div class="hero-section" style="background-image: url('<?= BASE_URL . '/' . $banner ?>');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Bohemius Tattoo Studio</h1>
        <p>Arte sobre la piel con identidad</p>
    </div>
</div>

<!-- Contenedor para misión y visión -->
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <h2>Nuestra misión</h2>
            <p><?= nl2br(htmlspecialchars($mision)) ?></p>
        </div>
        <div class="col-md-6">
            <h2>Nuestra visión</h2>
            <p><?= nl2br(htmlspecialchars($vision)) ?></p>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>