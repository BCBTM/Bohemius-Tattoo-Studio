<?php
// /app/residente/citas.php
require_once __DIR__ . '/../../config.php';

// Verificar que sea residente
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener el residente_id a partir del usuario logueado
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener citas del residente
$sql = "SELECT c.*, u.nombre as cliente_nombre, 
               CASE 
                   WHEN c.disenio_disponible_id IS NOT NULL THEN CONCAT('Diseño: ', t.titulo)
                   ELSE s.nombre 
               END as servicio_nombre
        FROM citas c
        INNER JOIN usuarios u ON c.cliente_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        LEFT JOIN trabajos t ON c.disenio_disponible_id = t.id
        WHERE c.residente_id = ?
        ORDER BY c.fecha_solicitud DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $residente_id);
$stmt->execute();
$citas = $stmt->get_result();

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Mis citas</h1>

    <?php if ($citas->num_rows == 0): ?>
        <p>No tienes citas asignadas.</p>
    <?php else: ?>
        <table class="table-citas">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Servicio</th>
                    <th>Fecha deseada</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Solicitud</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($c = $citas->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($c['cliente_nombre']) ?></td>
                    <td><?= htmlspecialchars($c['servicio_nombre'] ?? 'N/A') ?></td>
                    <td><?= date('d/m/Y', strtotime($c['fecha_deseada'])) ?></td>
                    <td><?= $c['hora_deseada'] ? substr($c['hora_deseada'], 0, 5) : '--' ?></td>
                    <td>
                        <?php
                        $estados = [
                            'pendiente_residente' => 'Pendiente',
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
                        <a href="detalle_cita.php?id=<?= $c['id'] ?>" class="btn-ver">Ver detalles</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>