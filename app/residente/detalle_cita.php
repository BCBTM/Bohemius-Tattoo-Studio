<?php
// /app/residente/detalle_cita.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$cita_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener residente_id
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener datos de la cita, asegurando que pertenezca a este residente
$sql = "SELECT c.*, u.nombre as cliente_nombre, u.email, u.telefono,
               s.nombre as servicio_nombre, m.nombre as medida, z.nombre as zona, d.nombre as dificultad,
               zp.nombre as zona_perforacion, mp.nombre as material
        FROM citas c
        INNER JOIN usuarios u ON c.cliente_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        LEFT JOIN medidas_tatuaje m ON c.medida_tatuaje_id = m.id
        LEFT JOIN zonas_tatuaje z ON c.zona_tatuaje_id = z.id
        LEFT JOIN dificultades_tatuaje d ON c.dificultad_tatuaje_id = d.id
        LEFT JOIN zonas_perforacion zp ON c.zona_perforacion_id = zp.id
        LEFT JOIN materiales_perforacion mp ON c.material_perforacion_id = mp.id
        WHERE c.id = ? AND c.residente_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $cita_id, $residente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cita) {
    die("Cita no encontrada o no tienes permiso para verla.");
}

// Obtener archivos adjuntos de la cita
$archivos = $conn->query("SELECT * FROM archivos_cita WHERE cita_id = $cita_id");

include ROOT_PATH . '/includes/header.php';
?>

<div class="detalle-cita">
    <h1>Detalle de cita #<?= $cita_id ?></h1>

    <div class="info-cliente">
        <h2>Cliente</h2>
        <p><strong>Nombre:</strong> <?= htmlspecialchars($cita['cliente_nombre']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($cita['email']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($cita['telefono'] ?? 'No especificado') ?></p>
    </div>

    <div class="info-servicio">
        <h2>Servicio solicitado</h2>
        <p><strong>Tipo:</strong> <?= $cita['servicio_nombre'] ?></p>
        <?php if ($cita['servicio_id'] == 1): // Tatuaje ?>
            <p><strong>Medida:</strong> <?= htmlspecialchars($cita['medida'] ?? 'No especificada') ?></p>
            <p><strong>Zona:</strong> <?= htmlspecialchars($cita['zona'] ?? 'No especificada') ?></p>
            <p><strong>Dificultad:</strong> <?= htmlspecialchars($cita['dificultad'] ?? 'No especificada') ?></p>
        <?php elseif ($cita['servicio_id'] == 2): // Perforación ?>
            <p><strong>Zona:</strong> <?= htmlspecialchars($cita['zona_perforacion'] ?? 'No especificada') ?></p>
            <p><strong>Material:</strong> <?= htmlspecialchars($cita['material'] ?? 'No especificado') ?></p>
        <?php elseif ($cita['servicio_id'] == 3): // Promoción ?>
            <?php
            // Si hay promoción, mostrar detalles
            if ($cita['promocion_id']) {
                $promo = $conn->query("SELECT nombre FROM promociones WHERE id = {$cita['promocion_id']}")->fetch_assoc();
                echo "<p><strong>Promoción:</strong> " . htmlspecialchars($promo['nombre'] ?? '') . "</p>";
            }
            ?>
        <?php endif; ?>
        <p><strong>Fecha deseada:</strong> <?= date('d/m/Y', strtotime($cita['fecha_deseada'])) ?></p>
        <p><strong>Hora deseada:</strong> <?= $cita['hora_deseada'] ? substr($cita['hora_deseada'], 0, 5) : 'No especificada' ?></p>
        <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($cita['descripcion'] ?? '')) ?></p>
    </div>

    <?php if ($archivos->num_rows > 0): ?>
    <!-- Archivos adjuntos -->
    <div class="archivos-adjuntos">
        <h3>Archivos de referencia subidos por el cliente</h3>
        <?php
        // Obtener archivos de esta cita
        $stmt = $conn->prepare("SELECT nombre_archivo FROM archivos_cita WHERE cita_id = ?");
        $stmt->bind_param("i", $cita_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $archivos = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        ?>

        <?php if (count($archivos) > 0): ?>
            <ul class="lista-archivos">
                <?php foreach ($archivos as $a): ?>
                    <li>
                        <a href="<?= BASE_URL ?>/backend/ver_archivo_cita.php?file=<?= urlencode($a['nombre_archivo']) ?>" target="_blank">
                            📁 <?= basename($a['nombre_archivo']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No se adjuntaron archivos.</p>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <?php
    // Verificar si hay comprobante para esta cita
    $stmt_comp = $conn->prepare("SELECT nombre_archivo FROM comprobantes_pago WHERE cita_id = ?");
    $stmt_comp->bind_param("i", $cita_id);
    $stmt_comp->execute();
    $result_comp = $stmt_comp->get_result();
    $comprobante = $result_comp->fetch_assoc();
    $stmt_comp->close();
    ?>

    <?php if ($comprobante): ?>
        <div class="comprobante">
            <h3>Comprobante de pago</h3>
            <p>El cliente ha subido un comprobante:</p>
            <a href="<?= BASE_URL ?>/backend/ver_comprobante.php?file=<?= urlencode($comprobante['nombre_archivo']) ?>" target="_blank" class="btn-ver-comprobante">
                Ver comprobante
            </a>
            <!-- Opcional: botón para marcar como verificado -->
            <form action="<?= BASE_URL ?>/backend/procesar_estado_cita.php" method="POST" style="display:inline;">
                <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                <button type="submit" name="accion" value="confirmar" class="btn-confirmar">Marcar como confirmada (anticipo recibido)</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="acciones">
        <h2>Acciones</h2>
        <?php if ($cita['estado'] == 'pendiente_residente'): ?>
            <form action="<?= BASE_URL ?>/backend/procesar_estado_cita.php" method="POST">
                <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                <div class="form-group">
                    <label for="precio">Precio estimado (si aceptas):</label>
                    <input type="number" step="0.01" name="precio_estimado" id="precio" placeholder="Ej: 250.00" required>
                </div>
                <button type="submit" name="accion" value="aceptar" class="btn-aceptar">Aceptar cita</button>
                <button type="submit" name="accion" value="rechazar" class="btn-rechazar" onclick="return confirm('¿Estás seguro de rechazar esta cita?')">Rechazar</button>
            </form>
        <?php elseif ($cita['estado'] == 'pendiente_anticipo'): ?>
            <p>El cliente debe realizar el anticipo. Una vez recibido, marca como confirmada.</p>
            <form action="<?= BASE_URL ?>/backend/procesar_estado_cita.php" method="POST">
                <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                <button type="submit" name="accion" value="confirmar" class="btn-confirmar">Marcar como confirmada (anticipo recibido)</button>
            </form>
        <?php elseif ($cita['estado'] == 'confirmada'): ?>
            <p>La cita está confirmada. Después de realizada, puedes marcarla como completada.</p>
            <form action="<?= BASE_URL ?>/backend/procesar_estado_cita.php" method="POST">
                <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                <button type="submit" name="accion" value="completar" class="btn-completar">Marcar como completada</button>
            </form>
        <?php elseif ($cita['estado'] == 'rechazada'): ?>
            <p>Esta cita fue rechazada.</p>
        <?php elseif ($cita['estado'] == 'cancelada_cliente'): ?>
            <p>El cliente canceló esta cita.</p>
        <?php elseif ($cita['estado'] == 'completada'): ?>
            <p>Esta cita ya fue realizada.</p>
        <?php endif; ?>
    </div>

    <p><a href="javascript:history.back()" class="btn-volver">← Volver</a></p>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>