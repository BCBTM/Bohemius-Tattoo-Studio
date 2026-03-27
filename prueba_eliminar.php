<?php
require_once __DIR__ . '/backend/conexion.php';

$id = 23; // Cambia por el ID que quieres eliminar

// Verificar rol
$stmt = $conn->prepare("SELECT id, rol_id FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
// Después de $stmt->execute(), cambia:
if ($stmt->execute()) {
    $mensaje = "Residente eliminado correctamente";
    header("Location: index.php?mensaje=" . urlencode($mensaje));
} else {
    // Muestra el error en pantalla (solo para depuración)
    die("Error al eliminar: " . $stmt->error);
}
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
if (!$usuario) {
    echo "Usuario no existe.";
    exit;
}
echo "Usuario ID: {$usuario['id']}, rol_id: {$usuario['rol_id']}\n";

// Verificar existencia en residentes
$stmt2 = $conn->prepare("SELECT * FROM residentes WHERE usuario_id = ?");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$residente = $stmt2->get_result()->fetch_assoc();
if ($residente) {
    echo "Residente encontrado:\n";
    print_r($residente);
} else {
    echo "No hay residente asociado a este usuario.\n";
}

// Verificar claves foráneas
$result = $conn->query("SHOW CREATE TABLE residentes");
$row = $result->fetch_assoc();
echo "\nCreación de tabla residentes:\n" . $row['Create Table'] . "\n";
?>