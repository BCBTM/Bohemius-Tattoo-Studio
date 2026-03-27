<?php
// /app/admin/residentes/cambiar_estado.php
require_once __DIR__ . '/../../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = intval($_GET['id'] ?? 0);
$accion = $_GET['accion'] ?? '';

if ($usuario_id <= 0 || !in_array($accion, ['activar', 'desactivar'])) {
    header("Location: index.php?error=Parámetros inválidos");
    exit;
}

// Obtener residente_id
$stmt_res = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt_res->bind_param("i", $usuario_id);
$stmt_res->execute();
$res = $stmt_res->get_result()->fetch_assoc();
if (!$res) {
    header("Location: index.php?error=Residente no encontrado");
    exit;
}
$residente_id = $res['id'];
$stmt_res->close();

if ($accion == 'desactivar') {
    // Verificar si tiene citas pendientes (no completadas ni rechazadas)
    $stmt_check = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE residente_id = ? AND estado NOT IN ('completada', 'rechazada')");
    $stmt_check->bind_param("i", $residente_id);
    $stmt_check->execute();
    $total = $stmt_check->get_result()->fetch_assoc()['total'];
    $stmt_check->close();

    if ($total > 0) {
        $error = "No se puede desactivar al residente porque tiene $total cita(s) pendientes. Debe completarlas o rechazarlas primero.";
        header("Location: index.php?error=" . urlencode($error));
        exit;
    }

    // Desactivar usuario
    $stmt = $conn->prepare("UPDATE usuarios SET activo = 0 WHERE id = ? AND rol_id = 2");
    $stmt->bind_param("i", $usuario_id);
    if ($stmt->execute()) {
        $mensaje = "Residente desactivado correctamente";
        header("Location: index.php?mensaje=" . urlencode($mensaje));
    } else {
        $error = "Error al desactivar: " . $stmt->error;
        header("Location: index.php?error=" . urlencode($error));
    }
    $stmt->close();

} elseif ($accion == 'activar') {
    // Activar usuario (sin restricciones)
    $stmt = $conn->prepare("UPDATE usuarios SET activo = 1 WHERE id = ? AND rol_id = 2");
    $stmt->bind_param("i", $usuario_id);
    if ($stmt->execute()) {
        $mensaje = "Residente activado correctamente";
        header("Location: index.php?mensaje=" . urlencode($mensaje));
    } else {
        $error = "Error al activar: " . $stmt->error;
        header("Location: index.php?error=" . urlencode($error));
    }
    $stmt->close();
}

exit;
?>