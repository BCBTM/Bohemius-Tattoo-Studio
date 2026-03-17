<?php
// /app/cliente/trabajo.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

$trabajo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$trabajo_id) {
    header("Location: residentes.php");
    exit;
}

// Obtener datos del trabajo junto con el residente
$stmt = $conn->prepare("SELECT t.*, u.nombre as residente_nombre, r.especialidad, r.id as residente_id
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

// Obtener todas las imágenes del trabajo
$imagenes = $conn->query("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = $trabajo_id ORDER BY id");

// Si es tatuaje, obtener nombres de medida, zona, dificultad
$medida_nombre = $zona_nombre = $dificultad_nombre = null;
if ($trabajo['medida_id']) {
    $stmt = $conn->prepare("SELECT nombre FROM medidas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $trabajo['medida_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) $medida_nombre = $row['nombre'];
    $stmt->close();
}
if ($trabajo['zona_tatuaje_id']) {
    $stmt = $conn->prepare("SELECT nombre, tipo_zona FROM zonas_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $trabajo['zona_tatuaje_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) $zona_nombre = $row['nombre'] . ' (Tipo ' . $row['tipo_zona'] . ')';
    $stmt->close();
}
if ($trabajo['dificultad_id']) {
    $stmt = $conn->prepare("SELECT nombre, nivel FROM dificultades_tatuaje WHERE id = ?");
    $stmt->bind_param("i", $trabajo['dificultad_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) $dificultad_nombre = 'Nivel ' . $row['nivel'] . ' - ' . $row['nombre'];
    $stmt->close();
}

// Si es perforación, obtener zona y material
$zona_perforacion_nombre = $material_nombre = null;
if ($trabajo['zona_perforacion_id']) {
    $stmt = $conn->prepare("SELECT nombre FROM zonas_perforacion WHERE id = ?");
    $stmt->bind_param("i", $trabajo['zona_perforacion_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) $zona_perforacion_nombre = $row['nombre'];
    $stmt->close();
}
if ($trabajo['material_perforacion_id']) {
    $stmt = $conn->prepare("SELECT nombre FROM materiales_perforacion WHERE id = ?");
    $stmt->bind_param("i", $trabajo['material_perforacion_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) $material_nombre = $row['nombre'];
    $stmt->close();
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="trabajo-detalle">
    <div class="residente-mini">
        <a href="portafolio.php?id=<?= $trabajo['residente_id'] ?>">← Ver portafolio de <?= htmlspecialchars($trabajo['residente_nombre']) ?></a>
    </div>

    <h1><?= htmlspecialchars($trabajo['titulo']) ?></h1>
    <p class="descripcion"><?= nl2br(htmlspecialchars($trabajo['descripcion'])) ?></p>

    <?php if ($imagenes->num_rows > 0): ?>
    <div class="galeria-imagenes">
        <?php while ($img = $imagenes->fetch_assoc()): ?>
            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="Imagen del trabajo">
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <div class="detalles">
        <?php if ($trabajo['tipo'] == 'propio' || $trabajo['tipo'] == 'disponible' || $trabajo['tipo'] == 'pedido'): ?>
            <?php if ($medida_nombre): ?>
                <p><strong>Medida:</strong> <?= htmlspecialchars($medida_nombre) ?></p>
            <?php endif; ?>
            <?php if ($zona_nombre): ?>
                <p><strong>Zona del Cuerpo:</strong> <?= htmlspecialchars($zona_nombre) ?></p>
            <?php endif; ?>
            <?php if ($dificultad_nombre): ?>
                <p><strong>Grado de Dificultad:</strong> <?= htmlspecialchars($dificultad_nombre) ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($trabajo['tipo'] == 'perforacion'): ?>
            <?php if ($zona_perforacion_nombre): ?>
                <p><strong>Zona de perforación:</strong> <?= htmlspecialchars($zona_perforacion_nombre) ?></p>
            <?php endif; ?>
            <?php if ($material_nombre): ?>
                <p><strong>Material:</strong> <?= htmlspecialchars($material_nombre) ?></p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($trabajo['precio']): ?>
            <p><strong>Precio:</strong> $<?= number_format($trabajo['precio'], 2) ?></p>
        <?php endif; ?>

        <?php if ($trabajo['duracion']): ?>
            <?php
                $horas = floor($trabajo['duracion'] / 60);
                $minutos = $trabajo['duracion'] % 60;
                $duracion_str = '';
                if ($horas > 0) $duracion_str .= $horas . ' hr ';
                if ($minutos > 0) $duracion_str .= $minutos . ' min';
            ?>
            <p><strong>Duración:</strong> <?= $duracion_str ?></p>
        <?php endif; ?>

        <?php if ($trabajo['fecha_realizacion']): ?>
            <p><strong>Fecha de realización:</strong> <?= date('d/m/Y', strtotime($trabajo['fecha_realizacion'])) ?></p>
        <?php endif; ?>

        <?php if ($trabajo['comentario_cliente']): ?>
            <div class="comentario-cliente">
                <h3>Comentario del cliente</h3>
                <p>"<?= nl2br(htmlspecialchars($trabajo['comentario_cliente'])) ?>"</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($trabajo['tipo'] == 'disponible'): ?>
        <a href="nueva_cita.php?diseno=<?= $trabajo['id'] ?>" class="btn-solicitar">Solicitar cita para este diseño</a>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>