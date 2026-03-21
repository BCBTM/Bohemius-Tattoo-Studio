<?php
// /app/cliente/portafolio.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener ID del residente desde la URL
$residente_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$residente_id) {
    header("Location: residentes.php");
    exit;
}

// Obtener datos del residente
$stmt = $conn->prepare("SELECT u.id, u.nombre, u.telefono, r.especialidad, r.descripcion, r.instagram, r.facebook
                        FROM usuarios u
                        INNER JOIN residentes r ON u.id = r.usuario_id
                        WHERE u.id = ? AND u.rol_id = 2");
$stmt->bind_param("i", $residente_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$stmt->close();

if (!$residente) {
    header("Location: residentes.php");
    exit;
}

// Obtener los trabajos del residente, agrupados por tipo
$tipos = ['propio', 'disponible', 'pedido', 'perforacion'];
$trabajos_por_tipo = [];

foreach ($tipos as $tipo) {
    $stmt = $conn->prepare("SELECT * FROM trabajos WHERE residente_id = (SELECT id FROM residentes WHERE usuario_id = ?) AND tipo = ? ORDER BY fecha_subida DESC");
    $stmt->bind_param("is", $residente_id, $tipo);
    $stmt->execute();
    $result = $stmt->get_result();
    $trabajos_por_tipo[$tipo] = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="portafolio-container">
    <div class="portafolio-header">
        <h1><?= htmlspecialchars($residente['nombre']) ?></h1>
        <p class="residente-rol"><?= htmlspecialchars($residente['especialidad']) ?></p>
        <?php if (!empty($residente['descripcion'])): ?>
            <p class="residente-descripcion"><?= nl2br(htmlspecialchars($residente['descripcion'])) ?></p>
        <?php endif; ?>
        <div class="residente-redes">
            <?php if (!empty($residente['instagram'])): ?>
                <a href="<?= htmlspecialchars($residente['instagram']) ?>" target="_blank">Instagram: @<?= basename(parse_url($residente['instagram'], PHP_URL_PATH)) ?></a>
            <?php endif; ?>
            <?php if (!empty($residente['facebook'])): ?>
                <a href="<?= htmlspecialchars($residente['facebook']) ?>" target="_blank">Facebook: @<?= basename(parse_url($residente['facebook'], PHP_URL_PATH)) ?></a>
            <?php endif; ?>
        </div>
        <p class="residente-telefono">Tel: <?= htmlspecialchars($residente['telefono'] ?? '') ?></p>
    </div>

    <!-- Sección de Diseños Propios -->
    <?php if (!empty($trabajos_por_tipo['propio'])): ?>
        <section class="seccion-trabajos">
            <h2>Diseños Propios</h2>
            <div class="trabajos-grid">
                <?php foreach ($trabajos_por_tipo['propio'] as $t): ?>
                    <div class="trabajo-card">
                        <?php
                        // Obtener primera imagen del trabajo
                        $stmt_img = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? LIMIT 1");
                        $stmt_img->bind_param("i", $t['id']);
                        $stmt_img->execute();
                        $img_result = $stmt_img->get_result();
                        $img = $img_result->fetch_assoc();
                        $stmt_img->close();
                        ?>
                        <?php if ($img): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="<?= htmlspecialchars($t['titulo']) ?>" class="trabajo-img">
                        <?php else: ?>
                            <div class="trabajo-img-placeholder">Sin imagen</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                        <a href="detalle_trabajo.php?id=<?= $t['id'] ?>" class="btn-ver-detalle">Ver detalle</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Sección de Diseños Disponibles -->
    <?php if (!empty($trabajos_por_tipo['disponible'])): ?>
        <section class="seccion-trabajos">
            <h2>Diseños Disponibles</h2>
            <div class="trabajos-grid">
                <?php foreach ($trabajos_por_tipo['disponible'] as $t): ?>
                    <div class="trabajo-card">
                        <?php
                        $stmt_img = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? LIMIT 1");
                        $stmt_img->bind_param("i", $t['id']);
                        $stmt_img->execute();
                        $img_result = $stmt_img->get_result();
                        $img = $img_result->fetch_assoc();
                        $stmt_img->close();
                        ?>
                        <?php if ($img): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="<?= htmlspecialchars($t['titulo']) ?>" class="trabajo-img">
                        <?php else: ?>
                            <div class="trabajo-img-placeholder">Sin imagen</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                        <p class="precio">$<?= number_format($t['precio'], 2) ?></p>
                        <a href="nueva_cita.php?diseno=<?= $t['id'] ?>" class="btn-solicitar">Solicitar cita</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Sección de Diseños Pedidos -->
    <?php if (!empty($trabajos_por_tipo['pedido'])): ?>
        <section class="seccion-trabajos">
            <h2>Diseños Pedidos</h2>
            <div class="trabajos-grid">
                <?php foreach ($trabajos_por_tipo['pedido'] as $t): ?>
                    <div class="trabajo-card">
                        <?php
                        $stmt_img = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? LIMIT 1");
                        $stmt_img->bind_param("i", $t['id']);
                        $stmt_img->execute();
                        $img_result = $stmt_img->get_result();
                        $img = $img_result->fetch_assoc();
                        $stmt_img->close();
                        ?>
                        <?php if ($img): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="<?= htmlspecialchars($t['titulo']) ?>" class="trabajo-img">
                        <?php else: ?>
                            <div class="trabajo-img-placeholder">Sin imagen</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                        <a href="detalle_trabajo.php?id=<?= $t['id'] ?>" class="btn-ver-detalle">Ver detalle</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Sección de Perforaciones Realizadas -->
    <?php if (!empty($trabajos_por_tipo['perforacion'])): ?>
        <section class="seccion-trabajos">
            <h2>Perforaciones Realizadas</h2>
            <div class="trabajos-grid">
                <?php foreach ($trabajos_por_tipo['perforacion'] as $t): ?>
                    <div class="trabajo-card">
                        <?php
                        $stmt_img = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? LIMIT 1");
                        $stmt_img->bind_param("i", $t['id']);
                        $stmt_img->execute();
                        $img_result = $stmt_img->get_result();
                        $img = $img_result->fetch_assoc();
                        $stmt_img->close();
                        ?>
                        <?php if ($img): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="<?= htmlspecialchars($t['titulo']) ?>" class="trabajo-img">
                        <?php else: ?>
                            <div class="trabajo-img-placeholder">Sin imagen</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($t['descripcion'])) ?></p>
                        <a href="detalle_trabajo.php?id=<?= $t['id'] ?>" class="btn-ver-detalle">Ver detalle</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>