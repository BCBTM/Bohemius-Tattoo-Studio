<?php
// /app/residente/index.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea residente (rol_id = 2)
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener datos del residente logueado
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT u.nombre, u.email, u.telefono, u.fecha_registro,
                               r.especialidad, r.descripcion, r.foto_perfil, 
                               r.instagram, r.facebook, r.twitter
                        FROM usuarios u
                        INNER JOIN residentes r ON u.id = r.usuario_id
                        WHERE u.id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Bienvenido, <?= htmlspecialchars($residente['nombre']) ?></h1>
    
    <div class="perfil-resumen">
        <h2>Mi Perfil</h2>
        <?php if (!empty($residente['foto_perfil'])): ?>
            <img src="<?= BASE_URL ?>/ver_imagen.php?file=<?= urlencode($residente['foto_perfil']) ?>" alt="Foto de perfil" class="foto-perfil">
        <?php endif; ?>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($residente['nombre']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($residente['email']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($residente['telefono'] ?? 'No especificado') ?></p>
        <p><strong>Especialidad:</strong> <?= htmlspecialchars($residente['especialidad']) ?></p>
        <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($residente['descripcion'] ?? '')) ?></p>
        <p><strong>Instagram:</strong> <?= !empty($residente['instagram']) ? '<a href="'.htmlspecialchars($residente['instagram']).'" target="_blank">'.htmlspecialchars($residente['instagram']).'</a>' : 'No configurado' ?></p>
        <p><strong>Facebook:</strong> <?= !empty($residente['facebook']) ? '<a href="'.htmlspecialchars($residente['facebook']).'" target="_blank">'.htmlspecialchars($residente['facebook']).'</a>' : 'No configurado' ?></p>
        <p><strong>Twitter:</strong> <?= !empty($residente['twitter']) ? '<a href="'.htmlspecialchars($residente['twitter']).'" target="_blank">'.htmlspecialchars($residente['twitter']).'</a>' : 'No configurado' ?></p>
        <p><strong>Fecha de registro:</strong> <?= date('d/m/Y', strtotime($residente['fecha_registro'])) ?></p>
        
        <a href="perfil.php" class="btn">Editar perfil</a>
    </div>

    <!-- Aquí podríamos poner enlaces rápidos a otras secciones -->
    <div class="accesos-rapidos">
        <a href="galeria.php" class="btn">Galería</a>
        <a href="citas.php" class="btn">Citas</a>
        <a href="calendario.php" class="btn">Calendario</a>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>