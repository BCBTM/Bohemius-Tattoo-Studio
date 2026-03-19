<?php
// /app/admin/calendario.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

// Obtener todas las citas confirmadas y completadas (o todas las que quieras mostrar)
$sql = "SELECT c.id, c.fecha_deseada, c.hora_deseada, c.estado,
               u.nombre as residente_nombre,
               cl.nombre as cliente_nombre,
               s.nombre as servicio_nombre
        FROM citas c
        INNER JOIN residentes r ON c.residente_id = r.id
        INNER JOIN usuarios u ON r.usuario_id = u.id
        INNER JOIN usuarios cl ON c.cliente_id = cl.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        WHERE c.estado IN ('confirmada', 'completada')  -- o puedes quitar el filtro
        ORDER BY c.fecha_deseada";
$result = $conn->query($sql);
$citas = $result->fetch_all(MYSQLI_ASSOC);

// Preparar eventos para FullCalendar
$eventos = [];
foreach ($citas as $cita) {
    // Formato de fecha y hora para FullCalendar
    $fecha_hora = $cita['fecha_deseada'];
    if (!empty($cita['hora_deseada'])) {
        $fecha_hora .= 'T' . $cita['hora_deseada'];
    }
    // Color según el residente (podrías asignar colores fijos o aleatorios)
    $color = '#' . substr(md5($cita['residente_nombre']), 0, 6);
    $eventos[] = [
        'id' => $cita['id'],
        'title' => $cita['residente_nombre'] . ' - ' . $cita['cliente_nombre'],
        'start' => $fecha_hora,
        'url' => BASE_URL . '/app/admin/detalle_cita.php?id=' . $cita['id'],
        'color' => $color,
        'extendedProps' => [
            'estado' => $cita['estado'],
            'servicio' => $cita['servicio_nombre']
        ]
    ];
}

include ROOT_PATH . '/includes/header.php';
?>

<!-- FullCalendar CSS y JS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

<div class="admin-panel">
    <h1>Calendario general de citas</h1>
    <div id="calendar"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: <?= json_encode($eventos) ?>,
            eventClick: function(info) {
                // Abrir el enlace de la cita (ya viene en 'url')
                if (info.event.url) {
                    window.open(info.event.url, '_self');
                    info.jsEvent.preventDefault(); // prevenir que fullcalendar lo maneje
                }
            }
        });
        calendar.render();
    });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>