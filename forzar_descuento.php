<?php
require_once __DIR__ . '/backend/conexion.php';

$cita_id = 50;
$descuento = 50;

// 1. Verificar si la columna 'descuento' existe en la tabla citas
$result = $conn->query("SHOW COLUMNS FROM citas LIKE 'descuento'");
if ($result->num_rows == 0) {
    echo "❌ La columna 'descuento' no existe en la tabla citas.\n";
    echo "Crea la columna con: ALTER TABLE citas ADD COLUMN descuento INT DEFAULT 0 COMMENT 'Porcentaje de descuento';\n";
    exit;
}
echo "✅ La columna 'descuento' existe.\n";

// 2. Actualizar manualmente la cita #50
$stmt = $conn->prepare("UPDATE citas SET descuento = ? WHERE id = ?");
$stmt->bind_param("ii", $descuento, $cita_id);
if ($stmt->execute()) {
    echo "✅ Descuento del $descuento% aplicado a la cita #$cita_id.\n";
} else {
    echo "❌ Error al actualizar: " . $stmt->error . "\n";
}
$stmt->close();

// 3. Verificar el resultado
$result = $conn->query("SELECT id, descuento FROM citas WHERE id = $cita_id");
$row = $result->fetch_assoc();
echo "Cita #{$row['id']} tiene descuento = {$row['descuento']}%\n";
?>