<?php
// /app/cliente/nueva_cita.php
require_once __DIR__ . '/../../config.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$diseno_id = isset($_GET['diseno']) ? intval($_GET['diseno']) : null;
$residente_pre = null;
$tipo_pre = null;
$error = isset($_GET['error']) ? urldecode($_GET['error']) : '';

// Variables para diseño disponible
$diseno_info = null;

// Si viene de un diseño disponible, obtenemos sus datos
if ($diseno_id) {
    $stmt = $conn->prepare("SELECT t.*, d.nombre as dificultad_nombre, r.id as residente_id, u.nombre as residente_nombre
                            FROM trabajos t
                            LEFT JOIN dificultades_tatuaje d ON t.dificultad_id = d.id
                            INNER JOIN residentes r ON t.residente_id = r.id
                            INNER JOIN usuarios u ON r.usuario_id = u.id
                            WHERE t.id = ? AND t.tipo = 'disponible'");
    $stmt->bind_param("i", $diseno_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $diseno_info = $result->fetch_assoc();
    $stmt->close();

    if ($diseno_info) {
        $residente_pre = $diseno_info['residente_id'];
        $tipo_pre = 'tatuaje'; // Asumimos que los diseños disponibles son tatuajes
    }
}

// Determinar servicio a mostrar (prioridad: GET > diseño preseleccionado)
$servicio = isset($_GET['servicio']) ? $_GET['servicio'] : $tipo_pre;

include ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <h1>Solicita tu cita</h1>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($diseno_info): ?>
        <div class="alert alert-info">
            Estás solicitando el diseño <strong>"<?= htmlspecialchars($diseno_info['titulo']) ?>"</strong> creado por <strong><?= htmlspecialchars($diseno_info['residente_nombre']) ?></strong>.
        </div>
    <?php endif; ?>

    <?php if (!$diseno_id && !$servicio): ?>
    <!-- Selector de servicio (solo si no viene de un diseño ni hay servicio seleccionado) -->
    <div class="service-selector">
        <h2>Selecciona un Servicio</h2>
        <form method="GET" action="" id="serviceForm">
            <select name="servicio" id="servicio" required onchange="this.form.submit()">
                <option value="">-- Elige un servicio --</option>
                <option value="tatuaje" <?= (isset($_GET['servicio']) && $_GET['servicio'] == 'tatuaje') ? 'selected' : '' ?>>Tatuaje</option>
                <option value="perforacion" <?= (isset($_GET['servicio']) && $_GET['servicio'] == 'perforacion') ? 'selected' : '' ?>>Perforación</option>
            </select>
            <noscript><button type="submit">Ir</button></noscript>
        </form>
    </div>
    <?php endif; ?>

    <?php
    // Incluir el formulario correspondiente
    if ($servicio == 'tatuaje') {
        include 'cita_tatuaje.php';
    } elseif ($servicio == 'perforacion') {
        include 'cita_perforacion.php';
    } elseif ($servicio == 'promocion') {
        include 'cita_promocion.php';
    } elseif (!$diseno_id) {
        echo "<p>Selecciona un servicio para continuar.</p>";
    }
    ?>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>