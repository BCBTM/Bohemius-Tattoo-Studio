<?php
// /app/cliente/mis_citas.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$cliente_id = $_SESSION['usuario_id'];

// Obtener citas del cliente, ordenadas por fecha de solicitud descendente (más reciente primero)
$sql = "SELECT c.id, c.fecha_deseada, c.hora_deseada, c.estado, c.fecha_solicitud,
               u.nombre as residente_nombre,
               s.nombre as servicio_nombre
        FROM citas c
        LEFT JOIN residentes r ON c.residente_id = r.id
        LEFT JOIN usuarios u ON r.usuario_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        WHERE c.cliente_id = ?
        ORDER BY c.fecha_solicitud DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$citas = $stmt->get_result();
$stmt->close();

include ROOT_PATH . '/includes/header.php';
?>

<div class="mis-citas">
    <h1>Mis citas</h1>
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'ok'): ?>
        <div class="alert alert-success">✅ Cita solicitada correctamente. Espera la confirmación del residente.</div>
    <?php elseif (isset($_GET['mensaje']) && $_GET['mensaje'] == 'comprobante_subido'): ?>
        <div class="alert alert-success">✅ Comprobante subido correctamente. Espera la confirmación del residente.</div>
    <?php elseif (isset($_GET['mensaje']) && $_GET['mensaje'] == 'ya_subido'): ?>
        <div class="alert alert-warning">⚠️ Ya habías subido un comprobante para esta cita.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger">❌ <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if ($citas->num_rows == 0): ?>
        <p>No tienes citas solicitadas. <a href="nueva_cita.php">Solicita una ahora</a>.</p>
    <?php else: ?>
        <table class="table-citas">
            <thead>
                <tr>
                    <th>Servicio</th>
                    <th>Residente</th>
                    <th>Fecha deseada</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Fecha solicitud</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = $citas->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c['servicio_nombre'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($c['residente_nombre'] ?? 'No asignado') ?></td>
                    <td><?= date('d/m/Y', strtotime($c['fecha_deseada'])) ?></td>
                    <td><?= $c['hora_deseada'] ? substr($c['hora_deseada'], 0, 5) : '--:--' ?></td>
                    <td>
                        <?php
                        $estados = [
                            'pendiente_residente' => 'Pendiente de confirmación',
                            'pendiente_anticipo' => 'Esperando anticipo',
                            'confirmada' => 'Confirmada',
                            'rechazada' => 'Rechazada',
                            'cancelada_cliente' => 'Cancelada',
                            'completada' => 'Completada'
                        ];
                        echo $estados[$c['estado']] ?? $c['estado'];
                        ?>
                    </td>
                    <td><?= date('d/m/Y H:i', strtotime($c['fecha_solicitud'])) ?></td>
                    <td>
                        <a href="detalle_cita.php?id=<?= $c['id'] ?>" class="btn-detalle">Ver detalles</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>