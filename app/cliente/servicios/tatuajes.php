<?php
// /app/cliente/servicios/tatuajes.php
require_once __DIR__ . '/../../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener la imagen del servicio "Tatuaje personalizado" (id = 1)
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$servicio = $result->fetch_assoc();
$imagen = $servicio['imagen'] ?? null;
$stmt->close();

// Obtener medidas
$medidas = $conn->query("SELECT nombre, descripcion FROM medidas_tatuaje ORDER BY id");

// Obtener zonas (agrupadas por tipo)
$zonas = $conn->query("SELECT nombre, tipo_zona FROM zonas_tatuaje ORDER BY FIELD(tipo_zona, 'A','B','C'), id");
$zonas_agrupadas = [];
while ($z = $zonas->fetch_assoc()) {
    $zonas_agrupadas[$z['tipo_zona']][] = $z['nombre'];
}

// Obtener dificultades
$dificultades = $conn->query("SELECT nivel, nombre, descripcion FROM dificultades_tatuaje ORDER BY nivel, id");

include ROOT_PATH . '/includes/header.php';
?>

<!-- Estilos específicos para esta página (si no están en servicios.css) -->
<link rel="stylesheet" href="<?= BASE_URL ?>/css/servicios.css">

<div class="servicio-container">
    <h1 class="page-title">Tatuajes</h1>

    <div class="servicio-content">
        <!-- Columna izquierda: imagen -->
        <div class="servicio-imagen">
            <?php if ($imagen): ?>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($imagen) ?>" alt="Tatuajes" class="imagen-servicio">
            <?php else: ?>
                <p>No hay imagen disponible.</p>
            <?php endif; ?>
        </div>

        <!-- Columna derecha: tablas de información -->
        <div class="servicio-info">
            <!-- MEDIDAS -->
            <div class="info-block">
                <h2>Medida</h2>
                <div class="medidas-list">
                    <?php while ($m = $medidas->fetch_assoc()): ?>
                        <div class="medida-item">
                            <strong><?= htmlspecialchars($m['nombre']) ?></strong>
                            <?php if (!empty($m['descripcion'])): ?>
                                <p><?= nl2br(htmlspecialchars($m['descripcion'])) ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- ZONAS DEL CUERPO -->
            <div class="info-block">
                <h2>Zona del Cuerpo</h2>
                <?php foreach (['A', 'B', 'C'] as $tipo): ?>
                    <?php if (isset($zonas_agrupadas[$tipo])): ?>
                        <h3>Zona Tipo <?= $tipo ?> – <?= $tipo == 'A' ? 'Zona Fácil' : ($tipo == 'B' ? 'Zona Intermedia' : 'Zona Compleja') ?></h3>
                        <ul class="zonas-list">
                            <?php foreach ($zonas_agrupadas[$tipo] as $zona): ?>
                                <li><?= htmlspecialchars($zona) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- GRADOS DE DIFICULTAD -->
            <div class="info-block">
                <h2>Grado de Dificultad</h2>
                <?php while ($d = $dificultades->fetch_assoc()): ?>
                    <div class="dificultad-item">
                        <h3>Nivel <?= $d['nivel'] ?> – <?= htmlspecialchars($d['nombre']) ?></h3>
                        <?php if (!empty($d['descripcion'])): ?>
                            <p><?= nl2br(htmlspecialchars($d['descripcion'])) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>