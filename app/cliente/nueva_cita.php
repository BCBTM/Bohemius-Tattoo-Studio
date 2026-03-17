<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}

// /app/cliente/nueva_cita.php
require_once __DIR__ . '/../../config.php';

// Solo clientes logueados pueden acceder
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

require_once ROOT_PATH . '/backend/conexion.php';

$diseno_id = isset($_GET['diseno']) ? intval($_GET['diseno']) : null;
$residente_pre = null;
$tipo_pre = null;

// Si viene de un diseño disponible, obtenemos sus datos
if ($diseno_id) {
    $stmt = $conn->prepare("SELECT residente_id, tipo FROM trabajos WHERE id = ? AND tipo = 'disponible'");
    $stmt->bind_param("i", $diseno_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $diseno = $result->fetch_assoc();
    if ($diseno) {
        $residente_pre = $diseno['residente_id']; // Esto ya es residente.id
        // El tipo de servicio será el mismo que el diseño (tatuaje o perforación)
        // Asumimos que los diseños disponibles son de tatuajes, pero podría haber de perforación? Según tu diseño, los disponibles son tatuajes, pero igual.
        $tipo_pre = 'tatuaje'; // O podríamos determinarlo por la presencia de campos
    }
    $stmt->close();
}

// Recuperar datos de sesión si hay error
$datos_previos = $_SESSION['datos_cita'] ?? [];
$error_cita = $_SESSION['error_cita'] ?? '';
unset($_SESSION['datos_cita'], $_SESSION['error_cita']);

include ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <h1>Solicita tu cita</h1>
    <?php if ($error_cita): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($error_cita) ?>
    </div>
    <?php endif; ?>

    <?php if (!$diseno_id): ?>
    <!-- Selector de servicio (solo si no viene de un diseño) -->
    <div class="service-selector">
        <h2>Selecciona un Servicio</h2>
        <form method="GET" action="" id="serviceForm">
            <select name="servicio" id="servicio" required onchange="this.form.submit()">
                <option value="">-- Elige un servicio --</option>
                <option value="tatuaje" <?= (isset($_GET['servicio']) && $_GET['servicio'] == 'tatuaje') ? 'selected' : '' ?>>Tatuaje</option>
                <option value="perforacion" <?= (isset($_GET['servicio']) && $_GET['servicio'] == 'perforacion') ? 'selected' : '' ?>>Perforación</option>
                <option value="promocion" <?= (isset($_GET['servicio']) && $_GET['servicio'] == 'promocion') ? 'selected' : '' ?>>Promoción</option>
            </select>
            <noscript><button type="submit">Ir</button></noscript>
        </form>
    </div>
    <?php endif; ?>

    <?php
    // Determinar qué formulario incluir
    $servicio = isset($_GET['servicio']) ? $_GET['servicio'] : $tipo_pre;
    if ($servicio) {
        if ($servicio == 'tatuaje') {
            include 'cita_tatuaje.php';
        } elseif ($servicio == 'perforacion') {
            include 'cita_perforacion.php';
        } elseif ($servicio == 'promocion') {
            include 'cita_promocion.php';
        }
    } elseif (!$diseno_id) {
        echo "<p>Selecciona un servicio para continuar.</p>";
    }
    ?>
</div>



<?php include ROOT_PATH . '/includes/footer.php'; ?>
