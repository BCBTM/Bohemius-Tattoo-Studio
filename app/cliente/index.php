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

<style>
.hero-section {
    position: relative;
    height: 500px;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}
.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}
.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: #fff;
    z-index: 1;
}
.hero-content h1 {
    font-size: 3rem;
    font-family: 'Dancing Script', cursive;
}
.hero-content p {
    font-size: 1.2rem;
}
</style>

<!-- Sección del banner principal (fondo con overlay) -->
<div class="hero-section" style="background-image: url('<?= BASE_URL ?>/ver_imagen.php?file=<?= urlencode($banner) ?>');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Bohemius Tattoo Studio</h1>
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