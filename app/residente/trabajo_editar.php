<?php
// /app/residente/trabajo_editar.php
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

$trabajo_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$trabajo_id) {
    header("Location: trabajos.php");
    exit;
}

// Obtener datos del trabajo, asegurando que pertenezca al residente
$stmt = $conn->prepare("SELECT * FROM trabajos WHERE id = ? AND residente_id = ?");
$stmt->bind_param("ii", $trabajo_id, $residente_id);
$stmt->execute();
$result = $stmt->get_result();
$trabajo = $result->fetch_assoc();
$stmt->close();

if (!$trabajo) {
    header("Location: trabajos.php");
    exit;
}

// Obtener imágenes asociadas
$imagenes = $conn->query("SELECT id, imagen FROM trabajos_imagenes WHERE trabajo_id = $trabajo_id");

// Cargar datos para selects (igual que en nuevo)
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas_tatuaje = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");
$zonas_perforacion = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Editar trabajo</h1>
    <a href="trabajos.php" class="btn-volver">← Volver a mis trabajos</a>

    <form id="formTrabajo" method="POST" action="procesar_trabajo.php" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= $trabajo['id'] ?>">

        <div class="form-group">
            <label>Tipo de trabajo:</label>
            <select name="tipo" id="tipo" required onchange="mostrarCampos()">
                <option value="">-- Selecciona --</option>
                <option value="propio" <?= $trabajo['tipo'] == 'propio' ? 'selected' : '' ?>>Diseño Propio (ya realizado)</option>
                <option value="disponible" <?= $trabajo['tipo'] == 'disponible' ? 'selected' : '' ?>>Diseño Disponible (a la venta)</option>
                <option value="pedido" <?= $trabajo['tipo'] == 'pedido' ? 'selected' : '' ?>>Diseño Pedido (personalizado realizado)</option>
                <option value="perforacion" <?= $trabajo['tipo'] == 'perforacion' ? 'selected' : '' ?>>Perforación Realizada</option>
            </select>
        </div>

        <!-- Campos comunes -->
        <div class="form-group">
            <label>Título:</label>
            <input type="text" name="titulo" value="<?= htmlspecialchars($trabajo['titulo']) ?>" required>
        </div>
        <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion" rows="3"><?= htmlspecialchars($trabajo['descripcion'] ?? '') ?></textarea>
        </div>

        <!-- Campos específicos para tatuajes -->
        <div id="campos_tatuaje" style="display: <?= in_array($trabajo['tipo'], ['propio','disponible','pedido']) ? 'block' : 'none' ?>;">
            <h3>Detalles del tatuaje</h3>
            <div id="campo_dificultad_tatuaje" class="form-group">
                <label>Grado de dificultad:</label>
                <select name="dificultad_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($d = $dificultades->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>" <?= $d['id'] == $trabajo['dificultad_id'] ? 'selected' : '' ?>>
                            Nivel <?= $d['nivel'] ?> - <?= $d['nombre'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div id="campo_medida_tatuaje" class="form-group">
                <label>Medida:</label>
                <select name="medida_id">
                    <option value="">-- Selecciona --</option>
                    <?php 
                    $medidas->data_seek(0);
                    while($m = $medidas->fetch_assoc()): 
                    ?>
                        <option value="<?= $m['id'] ?>" <?= $m['id'] == $trabajo['medida_id'] ? 'selected' : '' ?>>
                            <?= $m['nombre'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div id="campo_zona_tatuaje" class="form-group">
                <label>Zona del cuerpo:</label>
                <select name="zona_tatuaje_id">
                    <option value="">-- Selecciona --</option>
                    <?php 
                    $zonas_tatuaje->data_seek(0);
                    while($z = $zonas_tatuaje->fetch_assoc()): 
                    ?>
                        <option value="<?= $z['id'] ?>" <?= $z['id'] == $trabajo['zona_tatuaje_id'] ? 'selected' : '' ?>>
                            <?= $z['nombre'] ?> (<?= $z['tipo_zona'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Campos específicos para perforaciones -->
        <div id="campos_perforacion" style="display: <?= $trabajo['tipo'] == 'perforacion' ? 'block' : 'none' ?>;">
            <h3>Detalles de la perforación</h3>
            <div class="form-group">
                <label>Zona de perforación:</label>
                <select name="zona_perforacion_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($zp = $zonas_perforacion->fetch_assoc()): ?>
                        <option value="<?= $zp['id'] ?>" <?= $zp['id'] == $trabajo['zona_perforacion_id'] ? 'selected' : '' ?>>
                            <?= $zp['nombre'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Material de la pieza:</label>
                <select name="material_perforacion_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($mat = $materiales->fetch_assoc()): ?>
                        <option value="<?= $mat['id'] ?>" <?= $mat['id'] == $trabajo['material_perforacion_id'] ? 'selected' : '' ?>>
                            <?= $mat['nombre'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Campos adicionales -->
        <div id="campo_precio" style="display: <?= $trabajo['precio'] !== null ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label>Precio (en $):</label>
                <input type="number" step="0.01" name="precio" value="<?= $trabajo['precio'] ?>">
            </div>
        </div>
        <div id="campo_duracion" style="display: <?= $trabajo['duracion'] !== null ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label>Duración (minutos):</label>
                <input type="number" name="duracion" value="<?= $trabajo['duracion'] ?>">
            </div>
        </div>
        <div id="campo_fecha_realizacion" style="display: <?= $trabajo['fecha_realizacion'] !== null ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label>Fecha de realización:</label>
                <input type="date" name="fecha_realizacion" value="<?= $trabajo['fecha_realizacion'] ?>">
            </div>
        </div>
        <div id="campo_comentario_cliente" style="display: <?= !empty($trabajo['comentario_cliente']) ? 'block' : 'none' ?>;">
            <div class="form-group">
                <label>Comentario del cliente:</label>
                <textarea name="comentario_cliente" rows="2"><?= htmlspecialchars($trabajo['comentario_cliente'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Imágenes existentes -->
        <?php if ($imagenes->num_rows > 0): ?>
        <div class="form-group">
            <label>Imágenes actuales:</label>
            <div class="imagenes-grid">
                <?php while($img = $imagenes->fetch_assoc()): ?>
                <div class="imagen-item">
                    <img src="<?= BASE_URL ?>/ver_trabajo.php?file=<?= urlencode($img['imagen']) ?>" alt="Trabajo" style="max-width: 100px;">
                    <br>
                    <a href="eliminar_imagen.php?id=<?= $img['id'] ?>&trabajo=<?= $trabajo_id ?>" onclick="return confirm('¿Eliminar esta imagen?')">Eliminar</a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Subida de nuevas imágenes -->
        <div class="form-group">
            <label>Agregar más imágenes (opcional):</label>
            <input type="file" name="imagenes[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Guardar cambios</button>
    </form>
</div>

<script>
// Misma función mostrarCampos() que en trabajo_nuevo.php, pero adaptada para que al cargar la página se muestren los campos correctos según el tipo seleccionado.
function mostrarCampos() {
    var tipo = document.getElementById('tipo').value;
    var camposTatuaje = document.getElementById('campos_tatuaje');
    var camposPerforacion = document.getElementById('campos_perforacion');
    var campoDificultad = document.getElementById('campo_dificultad_tatuaje');
    var campoMedida = document.getElementById('campo_medida_tatuaje');
    var campoZona = document.getElementById('campo_zona_tatuaje');
    var campoPrecio = document.getElementById('campo_precio');
    var campoDuracion = document.getElementById('campo_duracion');
    var campoFecha = document.getElementById('campo_fecha_realizacion');
    var campoComentario = document.getElementById('campo_comentario_cliente');

    // Ocultar todos
    camposTatuaje.style.display = 'none';
    camposPerforacion.style.display = 'none';
    campoPrecio.style.display = 'none';
    campoDuracion.style.display = 'none';
    campoFecha.style.display = 'none';
    campoComentario.style.display = 'none';

    if (tipo == 'propio') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block';
        campoMedida.style.display = 'block';
        campoZona.style.display = 'block';
        campoPrecio.style.display = 'block';
        campoDuracion.style.display = 'block';
        campoFecha.style.display = 'block';
        campoComentario.style.display = 'block';
    } else if (tipo == 'disponible') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block';
        campoMedida.style.display = 'none';
        campoZona.style.display = 'none';
        campoPrecio.style.display = 'block';
        campoDuracion.style.display = 'none';
        campoFecha.style.display = 'none';
        campoComentario.style.display = 'none';
    } else if (tipo == 'pedido') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block';
        campoMedida.style.display = 'block';
        campoZona.style.display = 'block';
        campoPrecio.style.display = 'block';
        campoDuracion.style.display = 'block';
        campoFecha.style.display = 'block';
        campoComentario.style.display = 'block';
    } else if (tipo == 'perforacion') {
        camposPerforacion.style.display = 'block';
        campoPrecio.style.display = 'block';
        campoDuracion.style.display = 'block';
        campoFecha.style.display = 'block';
        campoComentario.style.display = 'block';
    }
}
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>