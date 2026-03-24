<?php
// /app/cliente/cita_perforacion.php

$residentes_perf = $conn->query("SELECT r.id as residente_id, u.nombre, r.especialidad 
                                  FROM usuarios u 
                                  INNER JOIN residentes r ON u.id = r.usuario_id 
                                  WHERE u.rol_id = 2 AND u.activo = 1 AND r.especialidad IN ('Perforador', 'Ambos')
                                  ORDER BY u.nombre");

$zonas_perf = $conn->query("SELECT id, nombre FROM zonas_perforacion ORDER BY orden");
$materiales = $conn->query("SELECT id, nombre FROM materiales_perforacion ORDER BY orden");

// Valores desde GET
$selected_residente = isset($_GET['residente_id']) ? intval($_GET['residente_id']) : ($residente_pre ?? 0);
$selected_zona_perf = isset($_GET['zona_perforacion_id']) ? intval($_GET['zona_perforacion_id']) : 0;
$selected_material = isset($_GET['material_id']) ? intval($_GET['material_id']) : 0;
$fecha_value = isset($_GET['fecha_deseada']) ? $_GET['fecha_deseada'] : '';
$hora_value = isset($_GET['hora_deseada']) ? $_GET['hora_deseada'] : '';
$descripcion_value = isset($_GET['descripcion']) ? urldecode($_GET['descripcion']) : '';
?>

<div class="formulario-cita">
    <h2>Solicitar cita para Perforación</h2>
    <form method="POST" action="<?= BASE_URL ?>/backend/procesar_cita.php" enctype="multipart/form-data">
        <input type="hidden" name="servicio" value="perforacion">
        <input type="hidden" name="diseno_id" value="<?= $diseno_id ?? '' ?>">

        <!-- Residente -->
        <div class="form-group">
            <label>Residente:</label>
            <?php if ($residente_pre): ?>
                <?php
                $stmt = $conn->prepare("SELECT u.nombre FROM residentes r JOIN usuarios u ON r.usuario_id = u.id WHERE r.id = ?");
                $stmt->bind_param("i", $residente_pre);
                $stmt->execute();
                $res = $stmt->get_result()->fetch_assoc();
                $stmt->close();
                ?>
                <p><strong><?= htmlspecialchars($res['nombre'] ?? '') ?></strong> (preseleccionado)</p>
                <input type="hidden" name="residente_id" value="<?= $residente_pre ?>">
            <?php else: ?>
                <select name="residente_id" required>
                    <option value="">-- Selecciona un residente --</option>
                    <?php while ($r = $residentes_perf->fetch_assoc()): ?>
                        <option value="<?= $r['residente_id'] ?>" <?= ($selected_residente == $r['residente_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($r['nombre']) ?> (<?= $r['especialidad'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            <?php endif; ?>
        </div>

        <!-- Zona de perforación -->
        <div class="form-group">
            <label>Zona de perforación:</label>
            <select name="zona_perforacion_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($zp = $zonas_perf->fetch_assoc()): ?>
                    <option value="<?= $zp['id'] ?>" <?= ($selected_zona_perf == $zp['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($zp['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <!-- Material de la pieza -->
        <div class="form-group">
            <label>Material de la pieza:</label>
            <select name="material_id" required>
                <option value="">-- Selecciona --</option>
                <?php while ($mat = $materiales->fetch_assoc()): ?>
                    <option value="<?= $mat['id'] ?>" <?= ($selected_material == $mat['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mat['nombre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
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
            <label>Descripción (opcional):</label>
            <textarea name="descripcion" rows="4" placeholder="Detalles adicionales..."><?= htmlspecialchars($descripcion_value) ?></textarea>
        </div>

        <!-- Archivos adjuntos -->
        <div class="form-group">
            <label>Adjuntar imágenes (opcional):</label>
            <input type="file" name="archivos[]" multiple accept="image/*">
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