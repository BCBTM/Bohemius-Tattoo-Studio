<?php
// /app/cliente/cita_tatuaje.php
// Este archivo se incluye desde nueva_cita.php, ya tenemos la sesión y conexión.

// Obtener residentes (tatuadores o ambos)
$residentes = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                            FROM usuarios u 
                            INNER JOIN residentes r ON u.id = r.usuario_id 
                            WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Tatuador', 'Ambos')
                            ORDER BY u.nombre");

// Obtener medidas, zonas y dificultades
$medidas = $conn->query("SELECT id, nombre FROM medidas_tatuaje ORDER BY orden");
$zonas = $conn->query("SELECT id, nombre, tipo_zona FROM zonas_tatuaje ORDER BY tipo_zona, orden");
$dificultades = $conn->query("SELECT id, nombre, nivel FROM dificultades_tatuaje ORDER BY nivel");

// Valores desde GET (para rellenar después de un error)
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : ($residente_pre ?? 0);
$selected_medida = isset($_GET['medida_id']) ? intval($_GET['medida_id']) : 0;
$selected_zona = isset($_GET['zona_id']) ? intval($_GET['zona_id']) : 0;
$selected_dificultad = isset($_GET['dificultad_id']) ? intval($_GET['dificultad_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';

// Si hay un diseño disponible, usamos sus valores
if ($diseno_info) {
    $selected_residente = $diseno_info['residente_id'];
    $selected_dificultad = $diseno_info['dificultad_id'];
    // La dificultad ya viene del diseño, no se puede cambiar
}
?>

<div class="formulario-cita">
    <h2>Cita para un tatuaje</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="tatuaje">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <!-- Residente (select) -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <p><strong><?= htmlspecialchars($diseno_info['residente_nombre'] ?? $residente_pre) ?></strong> (preseleccionado)</p>
                <input type="hidden" name="residente_id" id="residente_id" value="<?= $residente_pre ?>">
            <?php else: ?>
                <select name="residente_id" id="residente_id" required>
                    <option value="">-- Selecciona un residente --</option>
                    <?php while ($r = $residentes->fetch_assoc()): ?>
                        <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
        </div>
        <!-- Medida -->
        <div class="form-group">
            <label>Medida:</label>
            <select name="medida_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($m = $medidas->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>" <?= ($selected_medida == $m['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Zona del cuerpo -->
        <div class="form-group">
            <label>Zona del cuerpo:</label>
            <select name="zona_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($z = $zonas->fetch_assoc()): ?>
                    <option value="<?= $z['id'] ?>" <?= ($selected_zona == $z['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($z['nombre']) ?> (<?= $z['tipo_zona'] ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Grado de dificultad -->
        <div class="form-group">
            <label>Grado de dificultad:</label>
            <?php if ($diseno_info): ?>
                <p><strong><?= htmlspecialchars($diseno_info['dificultad_nombre']) ?></strong> (fijado por el diseño)</p>
                <input type="hidden" name="dificultad_id" value="<?= $diseno_info['dificultad_id'] ?>">
            <?php else: ?>
                <select name="dificultad_id" required>
                    <option value="">-- Selecciona --</option>
                    <?php while ($d = $dificultades->fetch_assoc()): ?>
                        <option value="<?= $d['id'] ?>" <?= ($selected_dificultad == $d['id']) ? 'selected' : '' ?>>
                            Nivel <?= $d['nivel'] ?> - <?= htmlspecialchars($d['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
        </div>

        <!-- Fecha deseada -->
        <div class="form-group">
            <label>Fecha deseada:</label>
            <input type="date" name="fecha_deseada" id="fecha_deseada" min="<?= date('Y-m-d') ?>" value="<?= $fecha_value ?>" required>
        </div>

        <!-- Hora deseada (selector personalizado) -->
        <div class="form-group">
            <label>Hora deseada:</label>
            <div id="horas-container" class="horas-grid"></div>
            <input type="hidden" name="hora_deseada" id="hora_deseada" required>
            <div id="horas-loading" style="display:none;">Cargando horarios...</div>
        </div>

        <!-- Descripción -->
        <div class="form-group">
            <label>Descripción de la idea:</label>
            <textarea name="descripcion" rows="4" placeholder="Cuéntanos tu idea, referencias, etc."><?= htmlspecialchars($descripcion_value) ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional, máximo 5):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
            <small>Puedes subir hasta 5 imágenes.</small>
        </div>

        <button type="submit" class="btn">Solicitar cita</button>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const residenteSelect = document.getElementById('residente_id');
    const fechaInput = document.getElementById('fecha_deseada');
    const horasContainer = document.getElementById('horas-container');
    const horaHidden = document.getElementById('hora_deseada');
    const loading = document.getElementById('horas-loading');

    function cargarHoras() {
        const residenteId = residenteSelect ? residenteSelect.value : (document.querySelector('input[name="residente_id"]') ? document.querySelector('input[name="residente_id"]').value : null);
        const fecha = fechaInput.value;

        if (!residenteId || !fecha) {
            horasContainer.innerHTML = '<p>Selecciona residente y fecha para ver horarios.</p>';
            return;
        }

        loading.style.display = 'block';
        fetch(`<?= BASE_URL ?>/backend/obtener_horas_disponibles.php?residente_id=${residenteId}&fecha=${fecha}`)
            .then(response => response.json())
            .then(horas => {
                loading.style.display = 'none';
                if (horas.length === 0) {
                    horasContainer.innerHTML = '<p>No hay horarios disponibles para esta fecha.</p>';
                    return;
                }
                horasContainer.innerHTML = '';
                horas.forEach(hora => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'hora-boton';
                    btn.textContent = hora;
                    btn.addEventListener('click', () => {
                        // Remover clase 'seleccionada' de todos
                        document.querySelectorAll('.hora-boton').forEach(b => b.classList.remove('seleccionada'));
                        btn.classList.add('seleccionada');
                        horaHidden.value = hora;
                    });
                    horasContainer.appendChild(btn);
                });
            })
            .catch(error => {
                loading.style.display = 'none';
                horasContainer.innerHTML = '<p>Error al cargar horarios.</p>';
                console.error(error);
            });
    }

    if (residenteSelect) residenteSelect.addEventListener('change', cargarHoras);
    fechaInput.addEventListener('change', cargarHoras);
    // Si hay valores precargados (por error del formulario), cargar también
    cargarHoras();
});
</script>