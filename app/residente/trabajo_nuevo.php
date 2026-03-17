<?php
// /app/residente/trabajo_nuevo.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener residente_id
$usuario_id = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$residente_id = $row['id'];
$_SESSION['residente_id'] = $residente_id;
$stmt->close();

// Cargar datos para selects
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas_tatuaje = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");
$zonas_perforacion = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");

include ROOT_PATH . '/includes/header.php';
?>

<div class="residente-panel">
    <h1>Agregar nuevo trabajo</h1>
    <a href="trabajos.php" class="btn-volver">← Volver a mis trabajos</a>

    <form id="formTrabajo" method="POST" action="procesar_trabajo.php" enctype="multipart/form-data">
        <input type="hidden" name="accion" value="agregar">

        <div class="form-group">
            <label>Tipo de trabajo:</label>
            <select name="tipo" id="tipo" required onchange="mostrarCampos()">
                <option value="">-- Selecciona --</option>
                <option value="propio">Diseño Propio (ya realizado)</option>
                <option value="disponible">Diseño Disponible (a la venta)</option>
                <option value="pedido">Diseño Pedido (personalizado realizado)</option>
                <option value="perforacion">Perforación Realizada</option>
            </select>
        </div>

        <!-- Campos comunes a todos -->
        <div class="form-group">
            <label>Título:</label>
            <input type="text" name="titulo" required>
        </div>

        <div class="form-group">
            <label>Descripción:</label>
            <textarea name="descripcion" rows="3"></textarea>
        </div>

        <!-- Campos específicos para tatuajes (propio, disponible, pedido) -->
        <div id="campos_tatuaje" style="display:none;">
            <h3>Detalles del tatuaje</h3>
            
            <div id="campo_dificultad_tatuaje" class="form-group">
                <label>Grado de dificultad (obligatorio para disponibles):</label>
                <select name="dificultad_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($d = $dificultades->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>">Nivel <?= $d['nivel'] ?> - <?= $d['nombre'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div id="campo_medida_tatuaje" class="form-group">
                <label>Medida (obligatorio para propio/pedido):</label>
                <select name="medida_id">
                    <option value="">-- Selecciona --</option>
                    <?php 
                    $medidas->data_seek(0);
                    while($m = $medidas->fetch_assoc()): 
                    ?>
                        <option value="<?= $m['id'] ?>"><?= $m['nombre'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div id="campo_zona_tatuaje" class="form-group">
                <label>Zona del cuerpo (obligatorio para propio/pedido):</label>
                <select name="zona_tatuaje_id">
                    <option value="">-- Selecciona --</option>
                    <?php 
                    $zonas_tatuaje->data_seek(0);
                    while($z = $zonas_tatuaje->fetch_assoc()): 
                    ?>
                        <option value="<?= $z['id'] ?>"><?= $z['nombre'] ?> (<?= $z['tipo_zona'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Campos específicos para perforaciones -->
        <div id="campos_perforacion" style="display:none;">
            <h3>Detalles de la perforación</h3>
            <div class="form-group">
                <label>Zona de perforación:</label>
                <select name="zona_perforacion_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($zp = $zonas_perforacion->fetch_assoc()): ?>
                        <option value="<?= $zp['id'] ?>"><?= $zp['nombre'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Material de la pieza:</label>
                <select name="material_perforacion_id">
                    <option value="">-- Selecciona --</option>
                    <?php while($mat = $materiales->fetch_assoc()): ?>
                        <option value="<?= $mat['id'] ?>"><?= $mat['nombre'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Campos adicionales comunes a varios tipos -->
        <div id="campo_precio" style="display:none;">
            <div class="form-group">
                <label>Precio (en $, sin comas):</label>
                <input type="number" step="0.01" name="precio" placeholder="Ej: 250.00">
            </div>
        </div>

        <div id="campo_duracion" style="display:none;">
            <div class="form-group">
                <label>Duración (en minutos):</label>
                <input type="number" name="duracion" placeholder="Ej: 90 (1 hora y media)">
            </div>
        </div>

        <div id="campo_fecha_realizacion" style="display:none;">
            <div class="form-group">
                <label>Fecha de realización:</label>
                <input type="date" name="fecha_realizacion">
            </div>
        </div>

        <div id="campo_comentario_cliente" style="display:none;">
            <div class="form-group">
                <label>Comentario del cliente (opcional):</label>
                <textarea name="comentario_cliente" rows="2"></textarea>
            </div>
        </div>

        <!-- Subida de imágenes -->
        <div class="form-group">
            <label>Imágenes del trabajo (puedes subir varias):</label>
            <input type="file" name="imagenes[]" multiple accept="image/*">
        </div>

        <button type="submit" class="btn">Guardar trabajo</button>
    </form>
</div>

<script>
function mostrarCampos() {
    var tipo = document.getElementById('tipo').value;
    
    // Contenedores principales
    var camposTatuaje = document.getElementById('campos_tatuaje');
    var camposPerforacion = document.getElementById('campos_perforacion');
    
    // Campos específicos dentro de tatuaje
    var campoDificultad = document.getElementById('campo_dificultad_tatuaje');
    var campoMedida = document.getElementById('campo_medida_tatuaje');
    var campoZona = document.getElementById('campo_zona_tatuaje');
    
    // Campos adicionales
    var campoPrecio = document.getElementById('campo_precio');
    var campoDuracion = document.getElementById('campo_duracion');
    var campoFecha = document.getElementById('campo_fecha_realizacion');
    var campoComentario = document.getElementById('campo_comentario_cliente');

    // Ocultar todos primero
    camposTatuaje.style.display = 'none';
    camposPerforacion.style.display = 'none';
    campoPrecio.style.display = 'none';
    campoDuracion.style.display = 'none';
    campoFecha.style.display = 'none';
    campoComentario.style.display = 'none';

    // Reglas según tipo
    if (tipo == 'propio') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block'; // obligatorio
        campoMedida.style.display = 'block'; // obligatorio
        campoZona.style.display = 'block'; // obligatorio
        campoPrecio.style.display = 'block'; // opcional
        campoDuracion.style.display = 'block'; // opcional
        campoFecha.style.display = 'block'; // obligatorio
        campoComentario.style.display = 'block'; // opcional
    }
    else if (tipo == 'disponible') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block'; // obligatorio
        campoMedida.style.display = 'none'; // NO
        campoZona.style.display = 'none'; // NO
        campoPrecio.style.display = 'block'; // opcional (precio base)
        campoDuracion.style.display = 'none'; // NO
        campoFecha.style.display = 'none'; // NO
        campoComentario.style.display = 'none'; // NO
    }
    else if (tipo == 'pedido') {
        camposTatuaje.style.display = 'block';
        campoDificultad.style.display = 'block'; // obligatorio
        campoMedida.style.display = 'block'; // obligatorio
        campoZona.style.display = 'block'; // obligatorio
        campoPrecio.style.display = 'block'; // obligatorio
        campoDuracion.style.display = 'block'; // opcional
        campoFecha.style.display = 'block'; // obligatorio
        campoComentario.style.display = 'block'; // opcional
    }
    else if (tipo == 'perforacion') {
        camposPerforacion.style.display = 'block';
        campoPrecio.style.display = 'block'; // obligatorio
        campoDuracion.style.display = 'block'; // opcional
        campoFecha.style.display = 'block'; // obligatorio
        campoComentario.style.display = 'block'; // opcional
    }
}
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>