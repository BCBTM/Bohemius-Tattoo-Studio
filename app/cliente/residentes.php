<?php
// /app/cliente/residentes.php
require_once __DIR__ . '/../../config.php';

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener todos los residentes activos con su información de usuario
$sql = "SELECT u.id, u.nombre, u.email, u.telefono,
               r.especialidad, r.descripcion, r.foto_perfil, r.instagram, r.facebook, r.twitter
        FROM usuarios u
        INNER JOIN residentes r ON u.id = r.usuario_id
        WHERE u.rol_id = 2 AND u.activo = 1
        ORDER BY u.nombre";
$result = $conn->query($sql);
$residentes = $result->fetch_all(MYSQLI_ASSOC);

include ROOT_PATH . '/includes/header.php';
?>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/residentes.css">


<div class="residentes-container">
    <h1 class="page-title">Conoce a nuestro equipo</h1>
    <div class="residentes-grid">
        <?php foreach ($residentes as $r): ?>
        <div class="residente-card">
            <!-- Foto de perfil (si no tiene, usar predeterminada) -->
            <div class="residente-foto">
                <?php if (!empty($r['foto_perfil'])): ?>
                    <img src="<?= BASE_URL ?>/ver_perfil.php?file=<?= urlencode($r['foto_perfil']) ?>" alt="<?= htmlspecialchars($r['nombre']) ?>" style="width: 150px; height: 150px; display: block;">
                <?php else: ?>
                    <img src="<?= BASE_URL ?>/img/default-avatar.png" alt="Avatar">
                <?php endif; ?>
            </div>
            <div class="residente-info">
                <h2><?= htmlspecialchars($r['nombre']) ?></h2>
                <p class="residente-rol"><?= htmlspecialchars($r['especialidad']) ?></p>
                <p class="residente-descripcion"><?= nl2br(htmlspecialchars($r['descripcion'] ?? '')) ?></p>
                <div class="residente-redes">
                    <?php if (!empty($r['instagram'])): ?>
                        <a href="<?= htmlspecialchars($r['instagram']) ?>" target="_blank">Instagram: @<?= basename(parse_url($r['instagram'], PHP_URL_PATH)) ?></a>
                    <?php endif; ?>
                    <?php if (!empty($r['facebook'])): ?>
                        <a href="<?= htmlspecialchars($r['facebook']) ?>" target="_blank">Facebook: @<?= basename(parse_url($r['facebook'], PHP_URL_PATH)) ?></a>
                    <?php endif; ?>
                    <?php if (!empty($r['twitter'])): ?>
                        <a href="<?= htmlspecialchars($r['twitter']) ?>" target="_blank">Twitter: @<?= basename(parse_url($r['twitter'], PHP_URL_PATH)) ?></a>
                    <?php endif; ?>
                </div>
                <p class="residente-telefono">Número Telefonico: <?= htmlspecialchars($r['telefono'] ?? '') ?></p>
                <a href="portafolio.php?id=<?= $r['id'] ?>" class="btn-ver-portafolio">Ver portafolio</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>