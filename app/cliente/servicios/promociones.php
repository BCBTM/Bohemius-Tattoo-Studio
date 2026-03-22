<?php
require_once __DIR__ . '/../../../config.php';
session_start();
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener imagen del servicio promociones (id=3)
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = 3");
$stmt->execute();
$result = $stmt->get_result();
$servicio = $result->fetch_assoc();
$stmt->close();

// Obtener promociones
$temporada = $conn->query("SELECT * FROM promociones WHERE tipo = 'temporada' AND activo = 1 ORDER BY fecha_inicio DESC");
$especiales = $conn->query("SELECT * FROM promociones WHERE tipo = 'especial' AND activo = 1");

include ROOT_PATH . '/includes/header.php';
?>

<div class="servicio-container">
    <h1 class="page-title">Promociones</h1>

    <div class="servicio-content">
        <!-- Imagen a la izquierda -->
        <div class="servicio-imagen">
            <?php
            $stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = 3");
            $stmt->execute();
            $img = $stmt->get_result()->fetch_assoc()['imagen'];
            if ($img): ?>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($img) ?>" alt="Promociones" class="servicio-imagen">
            <?php endif; ?>
        </div>

        <!-- Tablas a la derecha -->
        <div class="servicio-info">
            <!-- De Temporada -->
            <div class="info-card">
                <h2>De Temporada</h2>
                <?php if ($temporada->num_rows > 0): ?>
                    <?php while ($p = $temporada->fetch_assoc()): ?>
                        <div class="promo-item">
                            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                            <?php if (!empty($p['fecha_inicio']) && !empty($p['fecha_fin'])): ?>
                                <p class="promo-fecha"><?= date('d/m', strtotime($p['fecha_inicio'])) ?> – <?= date('d/m', strtotime($p['fecha_fin'])) ?></p>
                            <?php endif; ?>
                            <?php if (!empty($p['descripcion_corta'])): ?>
                                <p class="promo-desc"><?= nl2br(htmlspecialchars($p['descripcion_corta'])) ?></p>
                            <?php endif; ?>
                            <div class="promo-condiciones">
                                <?= nl2br(htmlspecialchars($p['condiciones'] ?? '')) ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No hay promociones de temporada activas.</p>
                <?php endif; ?>
            </div>

            <!-- Especiales -->
            <div class="info-card">
                <h2>Especiales</h2>
                <?php if ($especiales->num_rows > 0): ?>
                    <?php while ($p = $especiales->fetch_assoc()): ?>
                        <div class="promo-item">
                            <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                            <?php if (!empty($p['descripcion_corta'])): ?>
                                <p class="promo-desc"><?= nl2br(htmlspecialchars($p['descripcion_corta'])) ?></p>
                            <?php endif; ?>
                            <div class="promo-condiciones">
                                <?= nl2br(htmlspecialchars($p['condiciones'] ?? '')) ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No hay promociones especiales activas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>