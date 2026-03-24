<?php
// /backend/obtener_horas_disponibles.php
require_once __DIR__ . '/../config.php';

// Cualquier usuario logueado puede ver horas (cliente o residente)
if (!isset($_SESSION['usuario_id'])) {
    http_response_code(403);
    exit;
}

require_once __DIR__ . '/conexion.php';

$residente_id = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : 0;
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';

if (!$residente_id || !$fecha) {
    http_response_code(400);
    exit;
}

// Validar formato fecha YYYY-MM-DD
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    http_response_code(400);
    exit;
}

// Configuración
$inicio = 10;      // 10:00
$fin = 22;         // 22:00
$duracion = 40;    // minutos por cita

// Generar todas las horas posibles (cada $duracion minutos)
$horas_posibles = [];
$actual = strtotime("$fecha $inicio:00");
$fin_timestamp = strtotime("$fecha $fin:00");
while ($actual < $fin_timestamp) {
    $horas_posibles[] = date('H:i', $actual);
    $actual = strtotime("+$duracion minutes", $actual);
}

// Obtener citas ocupadas para ese residente y fecha (estados que bloquean)
$sql = "SELECT hora_deseada FROM citas 
        WHERE residente_id = ? 
        AND fecha_deseada = ? 
        AND estado IN ('pendiente_anticipo', 'confirmada')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $residente_id, $fecha);
$stmt->execute();
$result = $stmt->get_result();
$ocupadas = [];
while ($row = $result->fetch_assoc()) {
    $ocupadas[] = $row['hora_deseada'];
}
$stmt->close();

// Calcular horas disponibles (las que no están ocupadas y están dentro del rango)
$disponibles = array_diff($horas_posibles, $ocupadas);

header('Content-Type: application/json');
echo json_encode(array_values($disponibles));
?>