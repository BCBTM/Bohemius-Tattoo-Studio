<?php
// /app/residente/calendario.php
require_once __DIR__ . '/../../config.php';
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 2) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$usuario_id = $_SESSION['usuario_id'];

// Obtener el id del residente
$stmt = $conn->prepare("SELECT id FROM residentes WHERE usuario_id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$residente = $result->fetch_assoc();
$residente_id = $residente['id'];
$stmt->close();

// Obtener citas del residente (confirmadas y completadas, o las que quieras mostrar)
$sql = "SELECT c.id, c.fecha_deseada, c.hora_deseada, c.estado,
               u.nombre as cliente_nombre,
               s.nombre as servicio_nombre
        FROM citas c
        INNER JOIN usuarios u ON c.cliente_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        WHERE c.residente_id = ? AND c.estado IN ('confirmada', 'completada')
        ORDER BY c.fecha_deseada";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $residente_id);
$stmt->execute();
$citas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Preparar eventos para FullCalendar
$eventos = [];
foreach ($citas as $cita) {
    $fecha_hora = $cita['fecha_deseada'];
    if (!empty($cita['hora_deseada'])) {
        $fecha_hora .= 'T' . $cita['hora_deseada'];
    }
    $eventos[] = [
        'id' => $cita['id'],
        'title' => $cita['cliente_nombre'] . ' - ' . ($cita['servicio_nombre'] ?? 'Cita'),
        'start' => $fecha_hora,
        'url' => BASE_URL . '/app/residente/detalle_cita.php?id=' . $cita['id'],
        'color' => '#3788d8', // color fijo o podrías variar por estado
        'extendedProps' => [
            'estado' => $cita['estado']
        ]
    ];
}

include ROOT_PATH . '/includes/header.php';
?>

<!-- FullCalendar CSS y JS -->
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>

<div class="residente-panel">
    <h1>Mi calendario de citas</h1>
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
                if (info.event.url) {
                    window.open(info.event.url, '_self');
                    info.jsEvent.preventDefault();
                }
            }
        });
        calendar.render();
    });
</script>

<?php include ROOT_PATH . '/includes/footer.php'; ?>