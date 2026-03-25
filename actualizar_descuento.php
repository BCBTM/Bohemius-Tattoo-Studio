<?php
require_once __DIR__ . '/backend/conexion.php';

$cita_id = 44;
$descuento = 50;

$stmt = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
$stmt->bind_param("ii", $descuento, $cita_id);
if ($stmt->execute()) {
    echo "✅ Descuento del $descuento% aplicado a la cita #$cita_id.";
} else {
    echo "❌ Error: " . $conn->error;
}
$stmt->close();
?>