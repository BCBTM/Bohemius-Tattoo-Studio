<?php
// /app/residente/procesar_trabajo.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$residente_id = $_SESSION['residente_id'] ?? null;
if (!$residente_id) {
    $stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $residente_id = $row['id'];
    $_SESSION['residente_id'] = $residente_id;
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['accion'] == 'agregar') {
    $tipo = $_POST['tipo'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion'] ?? '');

    // Campos comunes opcionales
    $precio = !empty($_POST['precio']) ? floatval($_POST['precio']) : null;
    $duracion = !empty($_POST['duracion']) ? intval($_POST['duracion']) : null;
    $fecha_realizacion = !empty($_POST['fecha_realizacion']) ? $_POST['fecha_realizacion'] : null;
    $comentario_cliente = trim($_POST['comentario_cliente'] ?? '');

    // Campos específicos (tatuaje)
    $medida_id = !empty($_POST['medida_id']) ? intval($_POST['medida_id']) : null;
    $zona_tatuaje_id = !empty($_POST['zona_tatuaje_id']) ? intval($_POST['zona_tatuaje_id']) : null;
    $dificultad_id = !empty($_POST['dificultad_id']) ? intval($_POST['dificultad_id']) : null;

    // Campos específicos (perforación)
    $zona_perforacion_id = !empty($_POST['zona_perforacion_id']) ? intval($_POST['zona_perforacion_id']) : null;
    $material_perforacion_id = !empty($_POST['material_perforacion_id']) ? intval($_POST['material_perforacion_id']) : null;

    // Insertar en tabla trabajos
    $stmt = $conn->prepare("INSERT INTO trabajos 
        (residente_id, tipo, titulo, descripcion, precio, duracion, fecha_realizacion, comentario_cliente,
         medida_id, zona_tatuaje_id, dificultad_id, zona_perforacion_id, material_perforacion_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssdisssiiii", 
        $residente_id, $tipo, $titulo, $descripcion, $precio, $duracion, $fecha_realizacion, $comentario_cliente,
        $medida_id, $zona_tatuaje_id, $dificultad_id, $zona_perforacion_id, $material_perforacion_id);

    if ($stmt->execute()) {
        $trabajo_id = $stmt->insert_id;

        // Procesar imágenes
        if (!empty($_FILES['imagenes']['name'][0])) {
            $imagenes = $_FILES['imagenes'];
            $total = count($imagenes['name']);
            for ($i = 0; $i < $total; $i++) {
                $nombre_original = $imagenes['name'][$i];
                $tipo_img = $imagenes['type'][$i];
                $tmp_name = $imagenes['tmp_name'][$i];
                $error = $imagenes['error'][$i];

                if ($error === UPLOAD_ERR_OK) {
                    $extension = pathinfo($nombre_original, PATHINFO_EXTENSION);
                    $nombre_unico = 'trabajo_' . $trabajo_id . '_' . time() . '_' . $i . '.' . $extension;
                    $ruta_destino = UPLOAD_PATH . 'trabajos/' . $nombre_unico;
                    $ruta_bd = 'trabajos/' . $nombre_unico;

                    if (move_uploaded_file($tmp_name, $ruta_destino)) {
                        // Insertar en trabajos_imagenes
                        $stmt_img = $conn->prepare("INSERT INTO trabajos_imagenes (trabajo_id, imagen) VALUES (?, ?)");
                        $stmt_img->bind_param("is", $trabajo_id, $ruta_bd);
                        $stmt_img->execute();
                        $stmt_img->close();
                    }
                }
            }
        }
        header("Location: trabajos.php?mensaje=ok");
        exit;
    } else {
        die("Error al guardar: " . $conn->error);
    }
}
?>