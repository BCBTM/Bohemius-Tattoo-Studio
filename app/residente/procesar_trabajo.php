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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    $tipo = $_POST['tipo'];
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion'] ?? '');

    $precio = !empty($_POST['precio']) ? floatval($_POST['precio']) : null;
    $duracion = !empty($_POST['duracion']) ? intval($_POST['duracion']) : null;
    $fecha_realizacion = !empty($_POST['fecha_realizacion']) ? $_POST['fecha_realizacion'] : null;
    $comentario_cliente = trim($_POST['comentario_cliente'] ?? '');

    $medida_id = !empty($_POST['medida_id']) ? intval($_POST['medida_id']) : null;
    $zona_tatuaje_id = !empty($_POST['zona_tatuaje_id']) ? intval($_POST['zona_tatuaje_id']) : null;
    $dificultad_id = !empty($_POST['dificultad_id']) ? intval($_POST['dificultad_id']) : null;

    $zona_perforacion_id = !empty($_POST['zona_perforacion_id']) ? intval($_POST['zona_perforacion_id']) : null;
    $material_perforacion_id = !empty($_POST['material_perforacion_id']) ? intval($_POST['material_perforacion_id']) : null;

    // Validaciones según tipo (igual que en agregar)
    if ($tipo == 'propio' || $tipo == 'pedido') {
        if (!$medida_id || !$zona_tatuaje_id || !$dificultad_id) {
            die("Error: Para trabajos realizados, medida, zona y dificultad son obligatorios.");
        }
    }
    if ($tipo == 'disponible' && !$dificultad_id) {
        die("Error: Para diseños disponibles, la dificultad es obligatoria.");
    }
    if ($tipo == 'perforacion' && (!$zona_perforacion_id || !$material_perforacion_id)) {
        die("Error: Para perforaciones, zona y material son obligatorios.");
    }

    if ($accion == 'agregar') {
        // INSERT (código existente)
        $stmt = $conn->prepare("INSERT INTO trabajos 
            (residente_id, tipo, titulo, descripcion, precio, duracion, fecha_realizacion, comentario_cliente,
             medida_id, zona_tatuaje_id, dificultad_id, zona_perforacion_id, material_perforacion_id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdisssiiii", 
            $residente_id, $tipo, $titulo, $descripcion, $precio, $duracion, $fecha_realizacion, $comentario_cliente,
            $medida_id, $zona_tatuaje_id, $dificultad_id, $zona_perforacion_id, $material_perforacion_id);
        $stmt->execute();
        $trabajo_id = $stmt->insert_id;
    } elseif ($accion == 'editar') {
        $trabajo_id = intval($_POST['id']);
        // Verificar que el trabajo pertenezca al residente
        $check = $conn->prepare("SELECT id FROM trabajos WHERE id = ? AND residente_id = ?");
        $check->bind_param("ii", $trabajo_id, $residente_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows == 0) {
            die("No tienes permiso para editar este trabajo.");
        }
        $check->close();

        // UPDATE
        $stmt = $conn->prepare("UPDATE trabajos SET
            tipo = ?, titulo = ?, descripcion = ?, precio = ?, duracion = ?, fecha_realizacion = ?, comentario_cliente = ?,
            medida_id = ?, zona_tatuaje_id = ?, dificultad_id = ?, zona_perforacion_id = ?, material_perforacion_id = ?
            WHERE id = ?");
        $stmt->bind_param("sssdisssiiiii", 
            $tipo, $titulo, $descripcion, $precio, $duracion, $fecha_realizacion, $comentario_cliente,
            $medida_id, $zona_tatuaje_id, $dificultad_id, $zona_perforacion_id, $material_perforacion_id,
            $trabajo_id);
        $stmt->execute();
    }

    // Procesar nuevas imágenes (solo si se subieron)
    if (!empty($_FILES['imagenes']['name'][0])) {
        $imagenes = $_FILES['imagenes'];
        $total = count($imagenes['name']);
        for ($i = 0; $i < $total; $i++) {
            if ($imagenes['error'][$i] === UPLOAD_ERR_OK) {
                $extension = pathinfo($imagenes['name'][$i], PATHINFO_EXTENSION);
                $nombre_unico = 'trabajo_' . $trabajo_id . '_' . time() . '_' . $i . '.' . $extension;
                $ruta_destino = UPLOAD_PATH . 'trabajos/' . $nombre_unico;
                $ruta_bd = 'trabajos/' . $nombre_unico;

                if (move_uploaded_file($imagenes['tmp_name'][$i], $ruta_destino)) {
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
    header("Location: trabajo_nuevo.php");
    exit;
}
?>