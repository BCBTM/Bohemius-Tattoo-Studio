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

// Obtener citas del cliente
$sql = "SELECT c.*, u.nombre as residente_nombre, s.nombre as servicio_nombre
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

include ROOT_PATH . '/includes/header.php';
?>

<div class="mis-citas">
    <h1>Mis citas</h1>
    <?php if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'ok'): ?>
        <div class="alert alert-success">Cita solicitada correctamente. Espera la confirmación del residente.</div>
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
                    <td><?= $c['hora_deseada'] ? substr($c['hora_deseada'], 0, 5) : '--' ?></td>
                    <td>
                        <?php if ($c['estado'] == 'pendiente_anticipo'): ?>
                            <?php
                            // Verificar si ya subió comprobante
                            $stmt_comp = $conn->prepare("SELECT id FROM comprobantes_pago WHERE cita_id = ?");
                            $stmt_comp->bind_param("i", $c['id']);
                            $stmt_comp->execute();
                            $stmt_comp->store_result();
                            $ya_subio = $stmt_comp->num_rows > 0;
                            $stmt_comp->close();
                            ?>
                            <?php if ($ya_subio): ?>
                                <span style="color: green;">Comprobante subido</span>
                            <?php else: ?>
                                <a href="subir_comprobante.php?cita_id=<?= $c['id'] ?>" class="btn-small">Subir comprobante</a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="detalle_cita.php?id=<?= $c['id'] ?>">Ver detalles</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>