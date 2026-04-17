<?php
// /app/cliente/index.php
require_once __DIR__ . '/../../config.php';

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

// Clase para el body (para estilos específicos de la página de inicio)
$body_class = 'home';

include ROOT_PATH . '/includes/header.php';
?>
<?php var_dump($banner); exit; ?>
<!-- Sección del banner con misión y visión superpuestas -->
<div class="hero-section" style="background-image: url('<?= BASE_URL ?>/ver_imagen.php?file=<?= urlencode($banner) ?>');">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="row-mision-vision">
            <div class="col-mv">
                <h2>Nuestra misión</h2>
                <p><?= nl2br(htmlspecialchars($mision)) ?></p>
            </div>
            <div class="col-mv">
                <h2>Nuestra visión</h2>
                <p><?= nl2br(htmlspecialchars($vision)) ?></p>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>