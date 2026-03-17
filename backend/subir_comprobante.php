<?php
// /backend/subir_comprobante.php
require_once __DIR__ . '/../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once __DIR__ . '/conexion.php';

$cita_id = intval($_POST['cita_id'] ?? 0);
$cliente_id = $_SESSION['usuario_id'];

// Verificar que la cita pertenezca al cliente y esté en estado pendiente_anticipo
$stmt = $conn->prepare("SELECT id, estado FROM citas WHERE id = ? AND cliente_id = ?");
$stmt->bind_param("ii", $cita_id, $cliente_id);
$stmt->execute();
$result = $stmt->get_result();
$cita = $result->fetch_assoc();
$stmt->close();

if (!$cita || $cita['estado'] != 'pendiente_anticipo') {
    die("No puedes subir un comprobante para esta cita.");
}

// Verificar si ya subió un comprobante (opcional, puedes permitir varios)
$stmt_check = $conn->prepare("SELECT id FROM comprobantes_pago WHERE cita_id = ?");
$stmt_check->bind_param("i", $cita_id);
$stmt_check->execute();
$stmt_check->store_result();
$ya_subio = $stmt_check->num_rows > 0;
$stmt_check->close();

// Obtener residente_id de la cita
$stmt_res = $conn->prepare("SELECT residente_id FROM citas WHERE id = ?");
$stmt_res->bind_param("i", $cita_id);
$stmt_res->execute();
$res_cita = $stmt_res->get_result()->fetch_assoc();
$residente_id_cita = $res_cita['residente_id'];
$stmt_res->close();

// Obtener usuario_id del residente
$stmt_usr = $conn->prepare("SELECT usuario_id FROM residentes WHERE id = ?");
$stmt_usr->bind_param("i", $residente_id_cita);
$stmt_usr->execute();
$usr_res = $stmt_usr->get_result()->fetch_assoc();
$usuario_id_residente = $usr_res['usuario_id'];
$stmt_usr->close();

// Notificar al residente
$mensaje_residente = "El cliente ha subido un comprobante para la cita #$cita_id. Revísalo para confirmar.";
$enlace_residente = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";
$stmt_notif = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) VALUES (?, ?, ?)");
$stmt_notif->bind_param("iss", $usuario_id_residente, $mensaje_residente, $enlace_residente);
$stmt_notif->execute();
$stmt_notif->close();

if ($ya_subio) {
    header("Location: " . BASE_URL . "/app/cliente/mis_citas.php?mensaje=ya_subido");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['comprobante']) && $_FILES['comprobante']['error'] === UPLOAD_ERR_OK) {
        $archivo = $_FILES['comprobante'];
        $nombre_original = $archivo['name'];
        $tipo = $archivo['type'];
        $tmp_name = $archivo['tmp_name'];
        $size = $archivo['size'];

        $permitidos = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if (!in_array($tipo, $permitidos)) {
            $error = "Tipo de archivo no permitido. Solo JPG, PNG, GIF o PDF.";
        } elseif ($size > $max_size) {
            $error = "El archivo excede el tamaño máximo de 5MB.";
        } else {
            $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
            $nombre_unico = 'comprobante_' . $cita_id . '_' . time() . '.' . $extension;
            $ruta_destino = UPLOAD_PATH . 'comprobantes/' . $nombre_unico;
            $ruta_bd = 'comprobantes/' . $nombre_unico;

            // Crear carpeta si no existe
            if (!is_dir(UPLOAD_PATH . 'comprobantes/')) {
                mkdir(UPLOAD_PATH . 'comprobantes/', 0777, true);
            }

            if (move_uploaded_file($tmp_name, $ruta_destino)) {
                $stmt_insert = $conn->prepare("INSERT INTO comprobantes_pago (cita_id, nombre_archivo) VALUES (?, ?)");
                $stmt_insert->bind_param("is", $cita_id, $ruta_bd);
                if ($stmt_insert->execute()) {

                    // Notificar al residente que se subió un comprobante
                    $stmt_res = $conn->prepare("SELECT residente_id FROM citas WHERE id = ?");
                    $stmt_res->bind_param("i", $cita_id);
                    $stmt_res->execute();
                    $res = $stmt_res->get_result()->fetch_assoc();
                    $residente_id = $res['residente_id'];
                    $stmt_res->close();

                    if ($residente_id) {
                        $mensaje_residente = "El cliente ha subido el comprobante de pago para la cita #$cita_id.";
                        $enlace_residente = BASE_URL . "/app/residente/detalle_cita.php?id=$cita_id";
                        $stmt_notif_res = $conn->prepare("INSERT INTO notificaciones (usuario_id, mensaje, enlace) 
                                                        SELECT u.id, ?, ? 
                                                        FROM usuarios u 
                                                        INNER JOIN residentes r ON u.id = r.usuario_id 
                                                        WHERE r.id = ?");
                        $stmt_notif_res->bind_param("ssi", $mensaje_residente, $enlace_residente, $residente_id);
                        $stmt_notif_res->execute();
                        $stmt_notif_res->close();
                    }
                } else {
                    $error = "Error al guardar en la base de datos.";
                }
                $stmt_insert->close();
            } else {
                $error = "Error al mover el archivo.";
            }
        }
    } else {
        $error = "Debes seleccionar un archivo.";
    }
}

// Si hay error, redirigir de vuelta con mensaje
if ($error) {
    header("Location: " . BASE_URL . "/app/cliente/detalle_cita.php?id=$cita_id&error=" . urlencode($error));
    exit;
}
?>