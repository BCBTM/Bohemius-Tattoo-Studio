<?php
// /app/cliente/detalle_trabajo.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

$trabajo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$trabajo_id) {
    header("Location: residentes.php");
    exit;
}

// Obtener datos del trabajo
$stmt = $conn->prepare("SELECT t.*, u.nombre as residente_nombre, r.especialidad
                        FROM trabajos t
                        INNER JOIN residentes r ON t.residente_id = r.id
                        INNER JOIN usuarios u ON r.usuario_id = u.id
                        WHERE t.id = ?");
$stmt->bind_param("i", $trabajo_id);
$stmt->execute();
$result = $stmt->get_result();
$trabajo = $result->fetch_assoc();
$stmt->close();

if (!$trabajo) {
    header("Location: residentes.php");
    exit;
}

// Obtener imágenes del trabajo
$stmt_img = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? ORDER BY id");
$stmt_img->bind_param("i", $trabajo_id);
$stmt_img->execute();
$imagenes = $stmt_img->get_result();
$stmt_img->close();

// Obtener nombres de los campos relacionados (si aplica)
$medida_nombre = '';
$zona_nombre = '';
$dificultad_nombre = '';
$zona_perforacion_nombre = '';
$material_nombre = '';

if ($trabajo['medida_id']) {
    $res = $conn->query("SELECT nombre FROM medidas_tatuaje WHERE id = {$trabajo['medida_id']}");
    $medida_nombre = $res->fetch_assoc()['nombre'] ?? '';
}
if ($trabajo['zona_tatuaje_id']) {
    $res = $conn->query("SELECT nombre FROM zonas_tatuaje WHERE id = {$trabajo['zona_tatuaje_id']}");
    $zona_nombre = $res->fetch_assoc()['nombre'] ?? '';
}
if ($trabajo['dificultad_id']) {
    $res = $conn->query("SELECT nombre FROM dificultades_tatuaje WHERE id = {$trabajo['dificultad_id']}");
    $dificultad_nombre = $res->fetch_assoc()['nombre'] ?? '';
}
if ($trabajo['zona_perforacion_id']) {
    $res = $conn->query("SELECT nombre FROM zonas_perforacion WHERE id = {$trabajo['zona_perforacion_id']}");
    $zona_perforacion_nombre = $res->fetch_assoc()['nombre'] ?? '';
}
if ($trabajo['material_perforacion_id']) {
    $res = $conn->query("SELECT nombre FROM materiales_perforacion WHERE id = {$trabajo['material_perforacion_id']}");
    $material_nombre = $res->fetch_assoc()['nombre'] ?? '';
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="detalle-trabajo">
    <div class="detalle-header">
        <h1><?= htmlspecialchars($trabajo['titulo']) ?></h1>
        <p class="residente-info">Realizado por: <strong><?= htmlspecialchars($trabajo['residente_nombre']) ?></strong> (<?= htmlspecialchars($trabajo['especialidad']) ?>)</p>
    </div>

    <!-- Galería de imágenes -->
    <div class="galeria-imagenes">
        <?php while ($img = $imagenes->fetch_assoc()): ?>
            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="Imagen del trabajo">
        <?php endwhile; ?>
    </div>

    <div class="detalle-info">
        <h2>Descripción</h2>
        <p><?= nl2br(htmlspecialchars($trabajo['descripcion'])) ?></p>

        <?php if ($trabajo['tipo'] != 'perforacion'): ?>
            <!-- Detalles de tatuaje -->
            <?php if ($medida_nombre): ?>
                <p><strong>Medida:</strong> <?= htmlspecialchars($medida_nombre) ?></p>
            <?php endif; ?>
            <?php if ($zona_nombre): ?>
                <p><strong>Zona del Cuerpo:</strong> <?= htmlspecialchars($zona_nombre) ?></p>
            <?php endif; ?>
            <?php if ($dificultad_nombre): ?>
                <p><strong>Grado de Dificultad:</strong> <?= htmlspecialchars($dificultad_nombre) ?></p>
            <?php endif; ?>
        <?php else: ?>
            <!-- Detalles de perforación -->
            <?php if ($zona_perforacion_nombre): ?>
                <p><strong>Zona de Perforación:</strong> <?= htmlspecialchars($zona_perforacion_nombre) ?></p>
            <?php endif; ?>
            <?php if ($material_nombre): ?>
                <p><strong>Material de la Pieza:</strong> <?= htmlspecialchars($material_nombre) ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($trabajo['duracion']): ?>
            <p><strong>Duración:</strong> <?= floor($trabajo['duracion'] / 60) ?> hr <?= $trabajo['duracion'] % 60 ?> min</p>
        <?php endif; ?>

        <?php if ($trabajo['precio']): ?>
            <p><strong>Precio:</strong> $<?= number_format($trabajo['precio'], 2) ?></p>
        <?php endif; ?>

        <?php if ($trabajo['fecha_realizacion']): ?>
            <p><strong>Fecha de realización:</strong> <?= date('d/m/Y', strtotime($trabajo['fecha_realizacion'])) ?></p>
        <?php endif; ?>

        <?php if ($trabajo['comentario_cliente']): ?>
            <h3>Comentario del Cliente</h3>
            <p><?= nl2br(htmlspecialchars($trabajo['comentario_cliente'])) ?></p>
        <?php endif; ?>
    </div>

    <?php if ($trabajo['tipo'] == 'disponible'): ?>
        <a href="nueva_cita.php?diseno=<?= $trabajo['id'] ?>" class="btn-solicitar">Solicitar este diseño</a>
    <?php endif; ?>

    <a href="javascript:history.back()" class="btn-volver">← Volver</a>
</div>

<!-- Modal para ampliar imagen -->
<div id="lightbox" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); z-index:9999; text-align:center; cursor:pointer;">
    <span id="close-lightbox" style="position:absolute; top:20px; right:35px; color:#fff; font-size:40px; font-weight:bold; cursor:pointer;">&times;</span>
    <img id="lightbox-img" style="max-width:90%; max-height:90%; margin:auto; position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); border-radius:8px;">
</div>

<script>
// Abrir lightbox al hacer clic en cualquier imagen dentro de .galeria-imagenes
document.querySelectorAll('.galeria-imagenes img').forEach(function(img) {
    img.style.cursor = 'pointer';
    img.addEventListener('click', function() {
        var lightbox = document.getElementById('lightbox');
        var lightboxImg = document.getElementById('lightbox-img');
        lightboxImg.src = this.src;
        lightbox.style.display = 'block';
    });
});

// Cerrar lightbox al hacer clic en la X o en el fondo
var lightbox = document.getElementById('lightbox');
var closeBtn = document.getElementById('close-lightbox');

closeBtn.addEventListener('click', function() {
    lightbox.style.display = 'none';
});

lightbox.addEventListener('click', function(e) {
    if (e.target === lightbox) {
        lightbox.style.display = 'none';
    }
});
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>