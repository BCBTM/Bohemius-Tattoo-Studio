<?php
require_once __DIR__ . '/backend/conexion.php';

$cliente_id = 1; // El cliente que hizo la cita #44

// Contar citas completadas o confirmadas del cliente (sin incluir la nueva)
$stmt_count = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
$stmt_count->bind_param("i", $cliente_id);
$stmt_count->execute();
$count = $stmt_count->get_result()->fetch_assoc()['total'];
$discount = min(floor($count * 10), 50);
$stmt_count->close();

echo "Citas previas completadas/confirmadas: $count\n";
echo "Descuento que debería aplicarse: $discount%\n";

// Verificar la cita #44
$cita_id = 53;
$stmt = $conn->prepare("SELECT id, promocion_id, descuento FROM citas WHERE id = ?");
$stmt->bind_param("i", $cita_id);
$stmt->execute();
$cita = $stmt->get_result()->fetch_assoc();
if ($cita) {
    echo "\nCita #$cita_id:\n";
    echo "Promoción ID: " . ($cita['promocion_id'] ?? 'NULL') . "\n";
    echo "Descuento actual: " . ($cita['descuento'] ?? 'NULL') . "\n";
} else {
    echo "\nCita #$cita_id no encontrada.\n";
}
?>