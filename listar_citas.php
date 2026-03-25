<?php
require_once __DIR__ . '/backend/conexion.php';

$sql = "SELECT id, cliente_id, promocion_id, descuento, estado, fecha_solicitud 
        FROM citas 
        ORDER BY id DESC 
        LIMIT 10";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "No hay citas en la base de datos.";
} else {
    echo "Últimas 10 citas:\n";
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']} | Cliente: {$row['cliente_id']} | Promo ID: " . ($row['promocion_id'] ?? 'NULL') . " | Descuento: " . ($row['descuento'] ?? 'NULL') . " | Estado: {$row['estado']}\n";
    }
}
?>