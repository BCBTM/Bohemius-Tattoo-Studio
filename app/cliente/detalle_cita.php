<?php
// /app/cliente/detalle_cita.php
require_once __DIR__ . '/../../config.php';

// Solo clientes logueados
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$cita_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$cliente_id = $_SESSION['usuario_id'];

// Obtener datos de la cita
$sql = "SELECT c.*, 
               u.nombre as residente_nombre, u.email as residente_email, u.telefono as residente_telefono,
               r.instagram, r.facebook, r.twitter, r.cuenta_pago,
               s.nombre as servicio_nombre,
               m.nombre as medida, z.nombre as zona, d.nombre as dificultad,
               zp.nombre as zona_perforacion, mp.nombre as material,
               p.nombre as promocion_nombre, p.descripcion_corta as promocion_desc
        FROM citas c
        LEFT JOIN residentes r ON c.residente_id = r.id
        LEFT JOIN usuarios u ON r.usuario_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        LEFT JOIN medidas_tatuaje m ON c.medida_tatuaje_id = m.id
        LEFT JOIN zonas_tatuaje z ON c.zona_tatuaje_id = z.id
        LEFT JOIN dificultades_tatuaje d ON c.dificultad_tatuaje_id = d.id
        LEFT JOIN zonas_perforacion zp ON c.zona_perforacion_id = zp.id
        LEFT JOIN materiales_perforacion mp ON c.material_perforacion_id = mp.id
        LEFT JOIN promociones p ON c.promocion_id = p.id
        WHERE c.id = ? AND c.cliente_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $cita_id, $cliente_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cita) {
    die("Cita no encontrada o no tienes permiso para verla.");
}

// Archivos adjuntos (referencias)
$archivos = $conn->query("SELECT * FROM archivos_cita WHERE cita_id = $cita_id");

// Comprobante de pago
$comprobante = $conn->query("SELECT * FROM comprobantes_pago WHERE cita_id = $cita_id ORDER BY fecha_subida DESC LIMIT 1")->fetch_assoc();

include ROOT_PATH . '/includes/header.php';
?>

<div class="detalle-cita-cliente">
    <h1>Detalle de cita</h1>

    <div class="info-residente">
        <h2>Residente asignado</h2>
        <?php if ($cita['residente_nombre']): ?>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($cita['residente_nombre']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($cita['residente_email'] ?? 'No disponible') ?></p>
            <p><strong>Teléfono:</strong> <?= htmlspecialchars($cita['residente_telefono'] ?? 'No disponible') ?></p>
            <?php if (!empty($cita['instagram'])): ?>
                <a href="<?= htmlspecialchars($cita['instagram']) ?>" target="_blank"class="social-link">Instagram: @<?= basename(parse_url($cita['instagram'], PHP_URL_PATH)) ?></a>            <?php endif; ?>
        <?php else: ?>
            <p>Residente no asignado aún.</p>
        <?php endif; ?>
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
            <p><strong>Promoción:</strong> <?= htmlspecialchars($cita['promocion_nombre'] ?? '') ?></p>
            <?php if (!empty($cita['promocion_desc'])): ?>
                <p><em><?= nl2br(htmlspecialchars($cita['promocion_desc'])) ?></em></p>
            <?php endif; ?>
        <?php endif; ?>
        <p><strong>Fecha deseada:</strong> <?= date('d/m/Y', strtotime($cita['fecha_deseada'])) ?></p>
        <p><strong>Hora deseada:</strong> <?= $cita['hora_deseada'] ? substr($cita['hora_deseada'], 0, 5) : 'No especificada' ?></p>
        <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($cita['descripcion'] ?? '')) ?></p>
    </div>

    <?php if ($archivos->num_rows > 0): ?>
    <div class="archivos-adjuntos">
        <h3>📎 Archivos de referencia que subiste</h3>
        <ul>
            <?php while ($a = $archivos->fetch_assoc()): ?>
                <li>
                    <a href="<?= BASE_URL ?>/backend/ver_archivo_cita.php?file=<?= urlencode($a['nombre_archivo']) ?>" target="_blank">
                        <?= basename($a['nombre_archivo']) ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>

    <div class="estado-cita">
        <h2>Estado de la cita</h2>
        <?php
        $estados = [
            'pendiente_residente' => 'Pendiente de confirmación por el residente',
            'pendiente_anticipo' => 'Esperando tu anticipo',
            'confirmada' => 'Confirmada (anticipo recibido)',
            'rechazada' => 'Rechazada',
            'cancelada_cliente' => 'Cancelada por ti',
            'completada' => 'Realizada'
        ];
        $estado_actual = $estados[$cita['estado']] ?? $cita['estado'];
        echo "<p class='estado'>$estado_actual</p>";
        ?>

        <?php if ($cita['estado'] == 'pendiente_anticipo'): ?>
            <div class="subir-comprobante">
                <h3>Subir comprobante de pago</h3>
                <p>El residente te ha confirmado la cita.</p>
                <?php if (!empty($cita['precio_estimado'])): ?>
                    <?php if ($cita['descuento'] > 0): ?>
                        <p><strong>Precio original:</strong> $<?= number_format($cita['precio_estimado'], 2) ?></p>
                        <p><strong>Descuento (<?= $cita['descuento'] ?>%):</strong> -$<?= number_format($cita['precio_estimado'] * $cita['descuento'] / 100, 2) ?></p>
                        <p><strong>Total a pagar:</strong> $<?= number_format($cita['precio_estimado'] * (100 - $cita['descuento']) / 100, 2) ?></p>
                        <p><strong>Anticipo requerido (50% del total):</strong> $<?= number_format($cita['precio_estimado'] * (100 - $cita['descuento']) / 100 * 0.5, 2) ?></p>
                    <?php else: ?>
                        <p><strong>Precio estimado total:</strong> $<?= number_format($cita['precio_estimado'], 2) ?></p>
                        <p><strong>Anticipo requerido (50%):</strong> $<?= number_format($cita['precio_estimado'] * 0.5, 2) ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p>El residente aún no ha asignado un precio. Espera su confirmación.</p>
                <?php endif; ?>

                <?php if (!empty($cita['cuenta_pago'])): ?>
                    <div class="datos-pago">
                        <h4>Datos para realizar el anticipo</h4>
                        <p><?= nl2br(htmlspecialchars($cita['cuenta_pago'])) ?></p>
                    </div>
                <?php endif; ?>

                <form action="<?= BASE_URL ?>/backend/subir_comprobante.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                    <div class="form-group">
                        <label>Selecciona el comprobante (imagen o PDF):</label>
                        <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" required>
                    </div>
                    <button type="submit" class="btn">Subir comprobante</button>
                </form>
            </div>

            <div class="cancelar-cita">
                <hr>
                <p>¿Cambiaste de opinión o el precio no te conviene? Puedes cancelar la cita.</p>
                <form action="<?= BASE_URL ?>/backend/cancelar_cita.php" method="POST" onsubmit="return confirm('¿Cancelar esta cita? El anticipo no ha sido pagado, no se te cobrará nada.')">
                    <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                    <button type="submit" class="btn-cancelar">Cancelar cita</button>
                </form>
            </div>

        <?php elseif ($cita['estado'] == 'pendiente_residente'): ?>
            <?php if (!empty($cita['promocion_id'])): ?>
                <div class="alert alert-info">
                    🎉 <strong>Promoción seleccionada:</strong> Se aplicará un descuento al precio final una vez que el residente confirme la cita.
                </div>
            <?php endif; ?>
            <p>El residente aún no ha respondido a tu solicitud. Puedes cancelarla si lo deseas.</p>
            <form action="<?= BASE_URL ?>/backend/cancelar_cita.php" method="POST" onsubmit="return confirm('¿Cancelar esta cita?')">
                <input type="hidden" name="cita_id" value="<?= $cita_id ?>">
                <button type="submit" class="btn-cancelar">Cancelar cita</button>
            </form>

        <?php elseif ($cita['estado'] == 'confirmada'): ?>
            <p>¡Tu cita está confirmada! Esperamos verte pronto.</p>
            <?php if ($comprobante): ?>
                <p>Comprobante subido: <a href="<?= BASE_URL ?>/backend/ver_comprobante.php?file=<?= urlencode($comprobante['nombre_archivo']) ?>" target="_blank">Ver comprobante</a></p>
            <?php endif; ?>
            <?php if ($cita['descuento'] > 0): ?>
                <p><small>Se aplicó un descuento del <?= $cita['descuento'] ?>% en el precio final.</small></p>
            <?php endif; ?>

        <?php elseif ($cita['estado'] == 'rechazada'): ?>
            <p>Lo sentimos, tu cita fue rechazada. Puedes contactar al residente para más detalles.</p>

        <?php elseif ($cita['estado'] == 'completada'): ?>
            <p>Esta cita ya fue realizada. ¡Gracias por confiar en nosotros!</p>

        <?php endif; ?>
    </div>

    <p><a href="<?= BASE_URL ?>/app/cliente/mis_citas.php" class="btn-volver">← Volver</a></p>
</div>
<style>
.btn-cancelar{
    background-color: #000000;
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.2s;
    font-family: 'Alatsi', sans-serif;
}
</style>

<?php include ROOT_PATH . '/includes/footer.php'; ?>