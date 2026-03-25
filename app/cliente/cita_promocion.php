<?php
// /app/cliente/cita_promocion.php
// Se incluye desde nueva_cita.php. Ya tenemos $conn, $cliente_id, etc.

// Obtener promociones activas
$promociones = $conn->query("SELECT id, nombre, descripcion_corta, precio FROM promociones WHERE activo = 1 ORDER BY tipo, nombre");

// Obtener residentes (tatuadores y perforadores) para los selects
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1
                            ORDER BY u.nombre");

// Obtener catálogos para tatuaje y perforación
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas_tatuaje = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");
$zonas_perf = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");

// Para calcular descuento anticipado si se elige la tarjeta frecuente
$descuento_estimado = 0;
$citas_completadas = 0;
if (isset($_SESSION['usuario_id'])) {
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM citas WHERE cliente_id = ? AND estado IN ('completada', 'confirmada')");
    $stmt->bind_param("i", $_SESSION['usuario_id']);
    $stmt->execute();
    $citas_completadas = $stmt->get_result()->fetch_assoc()['total'];
    $descuento_estimado = min(floor($citas_completadas * 10), 50);
}

// Valores desde GET (para errores)
$selected_promocion = isset($_GET['promocion_id']) ? intval($_GET['promocion_id']) : 0;
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : 0;
$selected_servicio = isset($_GET['servicio']) ? $_GET['servicio'] : '';
$selected_medida = isset($_GET['medida_id']) ? intval($_GET['medida_id']) : 0;
$selected_zona = isset($_GET['zona_id']) ? intval($_GET['zona_id']) : 0;
$selected_dificultad = isset($_GET['dificultad_id']) ? intval($_GET['dificultad_id']) : 0;
$selected_zona_perf = isset($_GET['zona_perforacion_id']) ? intval($_GET['zona_perforacion_id']) : 0;
$selected_material = isset($_GET['material_id']) ? intval($_GET['material_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';
?>

<div class="formulario-cita">
    <h2>Solicitar cita con Promoción</h2>

    <?php if ($descuento_estimado > 0): ?>
        <div class="alert alert-info">
            <strong>¡Buenas noticias!</strong> Tienes <?= $citas_completadas ?> cita(s) completada(s) en tu historial.<br>
            Al usar la <strong>Tarjeta de Cliente Frecuente</strong> obtendrías un <strong><?= $descuento_estimado ?>% de descuento</strong> en tu próxima cita.
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="promocion">

        <!-- Promoción -->
        <div class="form-group">
            <label>Promoción:</label>
            <select name="promocion_id" id="promocion_id" required onchange="mostrarInfoPromo()">
                <option value="">-- Selecciona una promoción --</option>
                <?php while ($p = $promociones->fetch_assoc()): ?>
                    <option value="<?= $p['id'] ?>" <?= ($selected_promocion == $p['id']) ? 'selected' : '' ?>
                        data-nombre="<?= htmlspecialchars($p['nombre']) ?>">
                        <?= htmlspecialchars($p['nombre']) ?> - $<?= $p['precio'] ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Información extra de la promoción (se muestra con JS) -->
        <div id="info_promo" style="display:none; background:#f9f9f9; padding:10px; margin-bottom:15px; border-radius:5px;"></div>

        <!-- Servicio (tatuaje o perforación) -->
        <div class="form-group">
            <label>Servicio que deseas:</label>
            <select name="servicio_detalle" id="servicio_detalle" required onchange="toggleCamposServicio()">
                <option value="">-- Selecciona --</option>
                <option value="tatuaje" <?= ($selected_servicio == 'tatuaje') ? 'selected' : '' ?>>Tatuaje</option>
                <option value="perforacion" <?= ($selected_servicio == 'perforacion') ? 'selected' : '' ?>>Perforación</option>
            </select>
        </div>

        <!-- Campos específicos de tatuaje (ocultos por defecto) -->
        <div id="campos_tatuaje" style="display:none;">
            <div class="form-group">
                <label>Medida:</label>
                <select name="medida_id">
                    <option value="">-- Selecciona --</option>
                    <?php while ($m = $medidas->fetch_assoc()): ?>
                        <option value="<?= $m['id'] ?>" <?= ($selected_medida == $m['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Zona del cuerpo:</label>
                <select name="zona_id">
                    <option value="">-- Selecciona --</option>
                    <?php while ($z = $zonas_tatuaje->fetch_assoc()): ?>
                        <option value="<?= $z['id'] ?>" <?= ($selected_zona == $z['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($z['nombre']) ?> (<?= $z['tipo_zona'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Grado de dificultad:</label>
                <select name="dificultad_id">
                    <option value="">-- Selecciona --</option>
                    <?php while ($d = $dificultades->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>" <?= ($selected_dificultad == $d['id']) ? 'selected' : '' ?>>
                            Nivel <?= $d['nivel'] ?> - <?= htmlspecialchars($d['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Campos específicos de perforación (ocultos por defecto) -->
        <div id="campos_perforacion" style="display:none;">
            <div class="form-group">
                <label>Zona de perforación:</label>
                <select name="zona_perforacion_id">
                    <option value="">-- Selecciona --</option>
                    <?php while ($zp = $zonas_perf->fetch_assoc()): ?>
                        <option value="<?= $zp['id'] ?>" <?= ($selected_zona_perf == $zp['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($zp['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Material de la pieza:</label>
                <select name="material_id">
                    <option value="">-- Selecciona --</option>
                    <?php while ($mat = $materiales->fetch_assoc()): ?>
                        <option value="<?= $mat['id'] ?>" <?= ($selected_material == $mat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($mat['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <!-- Residente (opcional) -->
        <div class="form-group">
            <label>Residente (opcional):</label>
            <select name="residente_id">
                <option value="">-- Cualquier residente disponible --</option>
                <?php while ($r = $residentes->fetch_assoc()): ?>
                    <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Fecha y hora -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" id="fecha_deseada" min="<?= date('Y-m-d') ?>" value="<?= $fecha_value ?>" required>
        </div>

        <div class="form-group">
            <label>Hora deseada (10:00 a 22:00):</label>
            <input type="time" name="hora_deseada" min="10:00" max="22:00" value="<?= $hora_value ?>" required>
        </div>

        <!-- Descripción / comentarios -->
        <div class="form-group">
            <label>Descripción de la idea / Comentarios:</label>
            <textarea name="descripcion" rows="4" placeholder="Cuéntanos tu idea, referencias, etc."><?= htmlspecialchars($descripcion_value) ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional, máximo 5):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
            <small>Puedes subir hasta 5 imágenes como referencia.</small>
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>

<script>
function mostrarInfoPromo() {
    const select = document.getElementById('promocion_id');
    const selected = select.options[select.selectedIndex];
    const nombre = selected.getAttribute('data-nombre');
    const divInfo = document.getElementById('info_promo');
    if (nombre === 'Tarjeta de Cliente Frecuente' && <?= $descuento_estimado ?> > 0) {
        divInfo.innerHTML = '<strong>Promoción activa:</strong> Obtendrías un <strong><?= $descuento_estimado ?>% de descuento</strong> sobre el precio final.';
        divInfo.style.display = 'block';
    } else {
        divInfo.style.display = 'none';
    }
}

function toggleCamposServicio() {
    const servicio = document.getElementById('servicio_detalle').value;
    document.getElementById('campos_tatuaje').style.display = servicio === 'tatuaje' ? 'block' : 'none';
    document.getElementById('campos_perforacion').style.display = servicio === 'perforacion' ? 'block' : 'none';
}

// Llamar funciones al cargar la página si hay valores preseleccionados
document.addEventListener('DOMContentLoaded', function() {
    mostrarInfoPromo();
    toggleCamposServicio();
});
</script>