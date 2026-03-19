<?php
// /app/cliente/cuidados.php
require_once __DIR__ . '/../../config.php';
session_start();

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener todos los cuidados
$result = $conn->query("SELECT * FROM contenido_cuidados ORDER BY tipo, id");
$cuidados = $result->fetch_all(MYSQLI_ASSOC);

// Separar por tipo
$tatuajes = array_filter($cuidados, fn($c) => $c['tipo'] == 'Tatuaje');
$perforaciones = array_filter($cuidados, fn($c) => $c['tipo'] == 'Perforación');

include ROOT_PATH . '/includes/header.php';
?>

<div class="cuidados-container">
    <h1 class="page-title">Cuidados posteriores</h1>

    <?php if (!empty($tatuajes)): ?>
        <section class="cuidados-tatuajes">
            <h2>Tatuajes</h2>
            <?php foreach ($tatuajes as $c): ?>
                <div class="cuidado-card">
                    <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                    <div class="cuidado-contenido">
                        <?= nl2br(htmlspecialchars($c['contenido'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if (!empty($perforaciones)): ?>
        <section class="cuidados-perforaciones">
            <h2>Perforaciones</h2>
            <?php foreach ($perforaciones as $c): ?>
                <div class="cuidado-card">
                    <h3><?= htmlspecialchars($c['titulo']) ?></h3>
                    <div class="cuidado-contenido">
                        <?= nl2br(htmlspecialchars($c['contenido'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>

    <?php if (empty($tatuajes) && empty($perforaciones)): ?>
        <p>No hay información de cuidados disponible.</p>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
