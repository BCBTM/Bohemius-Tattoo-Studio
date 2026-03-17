<?php
// /app/cliente/portafolio.php
require_once __DIR__ . '/../../config.php';
session_start(); // para saber si el usuario está logueado, pero la vista es pública

require_once ROOT_PATH . '/backend/conexion.php';

$residente_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$residente_id) {
    header("Location: residentes.php");
    exit;
}

// Obtener datos del residente
$stmt = $conn->prepare("SELECT u.nombre, r.especialidad, r.descripcion, r.instagram, r.facebook, r.twitter, r.foto_perfil 
                        FROM residentes r 
                        INNER JOIN usuarios u ON r.usuario_id = u.id 
                        WHERE r.id = ?");
$stmt->bind_param("i", $residente_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$stmt->close();

if (!$residente) {
    header("Location: residentes.php");
    exit;
}

// Obtener todos los trabajos del residente
$trabajos = $conn->query("SELECT * FROM trabajos WHERE residente_id = $residente_id ORDER BY fecha_subida DESC");
$trabajos_por_tipo = [];
while ($t = $trabajos->fetch_assoc()) {
    $trabajos_por_tipo[$t['tipo']][] = $t;
}

// Para cada trabajo, obtener su primera imagen (si existe)
$imagenes_por_trabajo = [];
foreach ($trabajos_por_tipo as $tipo => $lista) {
    foreach ($lista as $trabajo) {
        $stmt = $conn->prepare("SELECT imagen FROM trabajos_imagenes WHERE trabajo_id = ? ORDER BY id LIMIT 1");
        $stmt->bind_param("i", $trabajo['id']);
        $stmt->execute();
        $result_img = $stmt->get_result();
        if ($img = $result_img->fetch_assoc()) {
            $imagenes_por_trabajo[$trabajo['id']] = $img['imagen'];
        }
        $stmt->close();
    }
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="portafolio-container">
    <div class="residente-header">
        <?php if ($residente['foto_perfil']): ?>
            <img src="<?= BASE_URL ?>/ver_perfil.php?file=<?= urlencode($residente['foto_perfil']) ?>" alt="Foto de perfil" class="foto-perfil">
        <?php else: ?>
            <img src="<?= BASE_URL ?>/img/default-avatar.png" alt="Foto por defecto" class="foto-perfil">
        <?php endif; ?>
        <div class="residente-info">
            <h1><?= htmlspecialchars($residente['nombre']) ?></h1>
            <p class="especialidad"><?= htmlspecialchars($residente['especialidad']) ?></p>
            <p class="descripcion"><?= nl2br(htmlspecialchars($residente['descripcion'])) ?></p>
            <div class="redes">
                <?php if ($residente['instagram']): ?>
                    <a href="<?= htmlspecialchars($residente['instagram']) ?>" target="_blank">Instagram</a>
                <?php endif; ?>
                <?php if ($residente['facebook']): ?>
                    <a href="<?= htmlspecialchars($residente['facebook']) ?>" target="_blank">Facebook</a>
                <?php endif; ?>
                <?php if ($residente['twitter']): ?>
                    <a href="<?= htmlspecialchars($residente['twitter']) ?>" target="_blank">Twitter</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="trabajos-tabs">
        <button class="tablink active" onclick="openTab(event, 'propios')">Diseños Propios</button>
        <button class="tablink" onclick="openTab(event, 'disponibles')">Diseños Disponibles</button>
        <button class="tablink" onclick="openTab(event, 'pedidos')">Diseños Pedidos</button>
        <button class="tablink" onclick="openTab(event, 'perforaciones')">Perforaciones</button>
    </div>

    <?php
    $tipos = ['propio' => 'propios', 'disponible' => 'disponibles', 'pedido' => 'pedidos', 'perforacion' => 'perforaciones'];
    foreach ($tipos as $tipo_db => $tab_id):
    ?>
    <div id="<?= $tab_id ?>" class="tabcontent" style="display: <?= $tab_id == 'propios' ? 'block' : 'none' ?>;">
        <h2><?= ucfirst($tab_id) ?></h2>
        <?php if (isset($trabajos_por_tipo[$tipo_db])): ?>
            <div class="trabajos-grid">
                <?php foreach ($trabajos_por_tipo[$tipo_db] as $trabajo): ?>
                    <div class="trabajo-card">
                        <?php if (isset($imagenes_por_trabajo[$trabajo['id']])): ?>
                            <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($imagenes_por_trabajo[$trabajo['id']]) ?>" alt="Imagen del trabajo">
                        <?php else: ?>
                            <div class="sin-imagen">Sin imagen</div>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($trabajo['titulo']) ?></h3>
                        <p><?= htmlspecialchars(mb_substr($trabajo['descripcion'], 0, 100)) ?>...</p>
                        <?php if ($tipo_db == 'disponible'): ?>
                            <a href="nueva_cita.php?diseno=<?= $trabajo['id'] ?>" class="btn-solicitar">Solicitar cita</a>
                        <?php endif; ?>
                        <a href="trabajo.php?id=<?= $trabajo['id'] ?>" class="btn-ver">Ver detalles</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No hay trabajos de este tipo.</p>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

</div>

<script>
function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablink");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>