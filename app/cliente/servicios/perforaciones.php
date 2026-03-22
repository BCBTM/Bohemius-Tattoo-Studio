<?php
require_once __DIR__ . '/../../../config.php';
session_start();
require_once ROOT_PATH . '/backend/conexion.php';

// Obtener imagen del servicio perforaciones (id=2)
$stmt = $conn->prepare("SELECT imagen FROM servicios WHERE id = 2");
$stmt->execute();
$result = $stmt->get_result();
$servicio = $result->fetch_assoc();
$stmt->close();

// Obtener zonas de perforación
$zonas = $conn->query("SELECT nombre, precio FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT nombre, precio FROM materiales_perforacion ORDER BY orden");

include ROOT_PATH . '/includes/header.php';
?>

<div class="servicio-container">
    <h1 class="page-title">Perforaciones</h1>

    <div class="servicio-content perforaciones">
        <!-- Tablas a la izquierda -->
        <div class="servicio-info">
            <!-- Zona del Cuerpo -->
            <div class="info-card">
                <h2>Zona del Cuerpo</h2>
                <table class="tabla-precios">
                    <thead><tr><th>Zona</th><th>Precio (acero quirúrgico)</th></tr></thead>
                    <tbody>
                        <?php while ($z = $zonas->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($z['nombre']) ?></td>
                                <td>$<?= number_format($z['precio'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <p class="nota">* Precio base con acero quirúrgico. Otros materiales tienen costo adicional.</p>
            </div>

            <!-- Material de Pieza -->
            <div class="info-card">
                <h2>Material de Pieza</h2>
                <table class="tabla-precios">
                    <thead><tr><th>Material</th><th>Precio adicional</th></tr></thead>
                    <tbody>
                        <?php while ($m = $materiales->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($m['nombre']) ?></td>
                                <td>$<?= number_format($m['precio'], 2) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <p class="nota">* El precio final es zona + material.</p>
            </div>
        </div>

        <!-- Imagen a la derecha -->
        <div class="servicio-imagen">
            <?php if (!empty($servicio['imagen'])): ?>
                <img src="<?= BASE_URL ?>/ver_servicio.php?file=<?= urlencode($servicio['imagen']) ?>" alt="Perforaciones" class="servicio-imagen">
            <?php else: ?>
                <img src="<?= BASE_URL ?>/img/default-perforacion.jpg" alt="Perforaciones">
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>