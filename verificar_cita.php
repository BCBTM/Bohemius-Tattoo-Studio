<?php
require_once __DIR__ . '/backend/conexion.php';

$cita_id = 45; // Cámbialo si es otro número

$sql = "SELECT id, cliente_id, promocion_id, descuento, estado FROM citas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cita_id);
$stmt->execute();
$result = $stmt->get_result();
$cita = $result->fetch_assoc();

if (!$cita) {
    echo "Cita no encontrada.\n";
    exit;
}

echo "Cita #{$cita['id']}\n";
echo "Cliente: {$cita['cliente_id']}\n";
echo "Promoción ID: " . ($cita['promocion_id'] ?? 'NULL') . "\n";
echo "Descuento: " . ($cita['descuento'] ?? 'NULL') . "\n";
echo "Estado: {$cita['estado']}\n";

if ($cita['promocion_id'] === null) {
    echo "⚠️ La cita no tiene promoción asociada.\n";
} elseif ($cita['descuento'] == 0 || $cita['descuento'] === null) {
    echo "⚠️ La cita tiene promoción pero el descuento es 0 o nulo.\n";
} else {
    echo "✅ Descuento aplicado: {$cita['descuento']}%\n";
}
?>