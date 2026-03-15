<?php
require_once __DIR__ . '/../../../config.php';
session_start();
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener imagen del servicio (id=1)
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = 1");
$stmt->execute();
$result = $stmt->get_result();
$img = $result->fetch_assoc()['imagen'];
$stmt->close();

// Obtener medidas
$medidas = $conn->query("SELECT nombre, descripcion FROM medidas_tatuaje ORDER BY id");

// Obtener zonas agrupadas por tipo
$zonas = $conn->query("SELECT nombre, tipo_zona FROM zonas_tatuaje ORDER BY FIELD(tipo_zona, 'A','B','C'), id");
$zonasA = []; $zonasB = []; $zonasC = [];
while ($z = $zonas->fetch_assoc()) {
    if ($z['tipo_zona'] == 'A') $zonasA[] = $z['nombre'];
    elseif ($z['tipo_zona'] == 'B') $zonasB[] = $z['nombre'];
    else $zonasC[] = $z['nombre'];
}

// Obtener dificultades
$dificultades = $conn->query("SELECT nivel, nombre, descripcion FROM dificultades_tatuaje ORDER BY nivel, id");

include ROOT_PATH . '/includes/header.php';
?>
<?php if ($img): ?>
    <p>Ruta en BD: <?= $img ?></p>
    <p>URL generada: <?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($img) ?></p>
    <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($img) ?>" alt="Tatuajes" style="max-width: 200px; border:1px solid red;">
<?php else: ?>
    <p>No hay imagen en BD.</p>
<?php endif; ?>

<div class="servicio-container">
    <h1 class="page-title">Tatuajes</h1>
    
    <div class="servicio-content">
        <!-- Imagen a la izquierda -->
        <div class="servicio-imagen">
            <?php if (!empty($servicio['imagen'])): ?>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($servicio['imagen']) ?>" alt="Tatuajes">
            <?php else: ?>
                <img src="<?= BASE_URL ?>/img/default-tatuaje.jpg" alt="Tatuajes">
            <?php endif; ?>
        </div>

        <!-- Tablas a la derecha -->
        <div class="servicio-info">
            <!-- Medidas -->
            <div class="info-card">
                <h2>Medida</h2>
                <div class="medidas-grid">
                    <?php while ($m = $medidas->fetch_assoc()): ?>
                        <div class="medida-item">
                            <strong><?= htmlspecialchars($m['nombre']) ?></strong>
                            <p><?= nl2br(htmlspecialchars($m['descripcion'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Zonas del cuerpo -->
            <div class="info-card">
                <h2>Zona del Cuerpo</h2>
                <div class="zonas-grid">
                    <div class="zona-tipo">
                        <h3>Zona Tipo A – Zona Fácil</h3>
                        <ul><?php foreach ($zonasA as $z): ?><li><?= $z ?></li><?php endforeach; ?></ul>
                    </div>
                    <div class="zona-tipo">
                        <h3>Zona Tipo B – Zona Intermedia</h3>
                        <ul><?php foreach ($zonasB as $z): ?><li><?= $z ?></li><?php endforeach; ?></ul>
                    </div>
                    <div class="zona-tipo">
                        <h3>Zona Tipo C – Zona Compleja</h3>
                        <ul><?php foreach ($zonasC as $z): ?><li><?= $z ?></li><?php endforeach; ?></ul>
                    </div>
                </div>
            </div>

            <!-- Grados de dificultad -->
            <div class="info-card">
                <h2>Grado de Dificultad</h2>
                <div class="dificultades-grid">
                    <?php while ($d = $dificultades->fetch_assoc()): ?>
                        <div class="dificultad-item">
                            <h3>Nivel <?= $d['nivel'] ?> – <?= htmlspecialchars($d['nombre']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($d['descripcion'])) ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>