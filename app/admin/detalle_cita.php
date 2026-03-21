<?php
// /app/admin/detalle_cita.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$cita_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Obtener datos de la cita (sin restricción de residente, el admin puede ver todas)
$sql = "SELECT c.*, 
               u_res.nombre as residente_nombre, u_res.email as residente_email,
               u_cli.nombre as cliente_nombre, u_cli.email as cliente_email, u_cli.telefono as cliente_telefono,
               s.nombre as servicio_nombre
        FROM citas c
        LEFT JOIN residentes r ON c.residente_id = r.id
        LEFT JOIN usuarios u_res ON r.usuario_id = u_res.id
        LEFT JOIN usuarios u_cli ON c.cliente_id = u_cli.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        WHERE c.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cita_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$cita) {
    die("Cita no encontrada.");
}

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-panel">
    <h1>Detalle de cita #<?= $cita_id ?></h1>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($cita['cliente_nombre']) ?> (<?= htmlspecialchars($cita['cliente_email']) ?>)</p>
    <p><strong>Residente:</strong> <?= htmlspecialchars($cita['residente_nombre'] ?? 'No asignado') ?></p>
    <p><strong>Servicio:</strong> <?= htmlspecialchars($cita['servicio_nombre'] ?? 'N/A') ?></p>
    <p><strong>Fecha deseada:</strong> <?= date('d/m/Y', strtotime($cita['fecha_deseada'])) ?></p>
    <p><strong>Hora:</strong> <?= $cita['hora_deseada'] ? substr($cita['hora_deseada'], 0, 5) : 'No especificada' ?></p>
    <p><strong>Estado:</strong> <?= $cita['estado'] ?></p>
    <p><strong>Descripción:</strong> <?= nl2br(htmlspecialchars($cita['descripcion'] ?? '')) ?></p>
    <p><a href="javascript:history.back()" class="btn-volver">← Volver</a></p>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>