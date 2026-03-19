<?php
// /app/cliente/galeria.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener filtro de tipo (tatuaje o perforacion)
$tipo_filtro = isset($_GET['tipo']) ? $_GET['tipo'] : 'todos';

// Construir consulta base
$sql = "SELECT t.id, t.titulo, t.descripcion, t.tipo, t.precio, t.duracion,
               u.nombre as residente_nombre, r.id as residente_id,
               (SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = t.id ORDER BY id LIMIT 1) as imagen_principal
        FROM trabajos t
        INNER JOIN residentes r ON t.residente_id = r.id
        INNER JOIN usuarios u ON r.usuario_id = u.id
        WHERE t.activo = 1";

if ($tipo_filtro != 'todos') {
    $sql .= " AND t.tipo = ?";
    $stmt = $conn->prepare($sql . " ORDER BY t.fecha_subida DESC");
    $stmt->bind_param("s", $tipo_filtro);
} else {
    $stmt = $conn->prepare($sql . " ORDER BY t.fecha_subida DESC");
}

$stmt->execute();
$trabajos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/galeria.css">


<div class="galeria-container">
    <h1 class="page-title">Galería de trabajos</h1>

    <!-- Pestañas de filtro -->
    <div class="filtros">
        <a href="?tipo=todos" class="filtro <?= $tipo_filtro == 'todos' ? 'activo' : '' ?>">Todos</a>
        <a href="?tipo=propio" class="filtro <?= $tipo_filtro == 'propio' ? 'activo' : '' ?>">Diseños propios</a>
        <a href="?tipo=disponible" class="filtro <?= $tipo_filtro == 'disponible' ? 'activo' : '' ?>">Diseños disponibles</a>
        <a href="?tipo=pedido" class="filtro <?= $tipo_filtro == 'pedido' ? 'activo' : '' ?>">Diseños pedidos</a>
        <a href="?tipo=perforacion" class="filtro <?= $tipo_filtro == 'perforacion' ? 'activo' : '' ?>">Perforaciones</a>
    </div>

    <?php if (empty($trabajos)): ?>
        <p>No hay trabajos en esta categoría.</p>
    <?php else: ?>
        <div class="galeria-grid">
            <?php foreach ($trabajos as $t): ?>
                <div class="trabajo-card">
                    <a href="portafolio_detalle.php?id=<?= $t['id'] ?>" class="trabajo-enlace">
                        <?php if ($t['imagen_principal']): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($t['imagen_principal']) ?>" alt="<?= htmlspecialchars($t['titulo']) ?>" class="trabajo-imagen">
                        <?php else: ?>
                            <div class="trabajo-sin-imagen">Sin imagen</div>
                        <?php endif; ?>
                        <div class="trabajo-info">
                            <h3><?= htmlspecialchars($t['titulo']) ?></h3>
                            <p class="residente">Por <?= htmlspecialchars($t['residente_nombre']) ?></p>
                            <p class="tipo"><?= ucfirst($t['tipo']) ?></p>
                            <?php if ($t['precio']): ?>
                                <p class="precio">$<?= number_format($t['precio'], 2) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>