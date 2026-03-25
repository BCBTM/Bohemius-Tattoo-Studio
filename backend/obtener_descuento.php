<?php
require_once __DIR__ . '/../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/conexion.php';

$cliente_id = $_SESSION['usuario_id'];
$promocion_id = isset($_GET['promocion_id']) ? intval($_GET['promocion_id']) : 0;

if (!$promocion_id) {
    echo json_encode(['descuento' => 0]);
    exit;
}

// Obtener nombre de la promoción
$stmt = $conn->prepare("SELECT nombre FROM promociones WHERE id = ?");
$stmt->bind_param("i", $promocion_id);
$stmt->execute();
$promo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($promo && $promo['nombre'] == 'Tarjeta de Cliente Frecuente') {
    // Contar citas completadas o confirmadas
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
    $stmt->bind_param("i", $cliente_id);
    $stmt->execute();
    $count = $stmt->get_result()->fetch_assoc()['total'];
    $descuento = min(floor($count * 10), 50);
    echo json_encode(['descuento' => $descuento]);
} else {
    // Aquí podrías implementar otras promociones con descuento fijo
    echo json_encode(['descuento' => 0]);
}
?>