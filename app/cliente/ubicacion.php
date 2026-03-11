<?php
// Incluir configuración y verificar sesión
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que el usuario sea cliente (rol 3), si no, redirigir
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/index.php"); // Sin doble slash
    exit;
}

// Incluir el header (que ya abre <html>, <head>, etc.)
include ROOT_PATH . '/includes/header.php';
?>

<!-- Contenido específico de la página -->
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <h3>Visítanos</h3>
            <p><strong>Bohemius Tatto Studio</strong><br>
            Fraccionamiento Reynosa, Calle 20 de Noviembre #514-C</p>
            <p><strong>Teléfono:</strong> +52 899 467 4499</p>
            <p><strong>Horario:</strong> Lunes a Viernes 10:00 - 20:00</p>
        </div>
        <div class="col-md-8">
            <!-- Aquí va el mapa -->
            <div id="map" style="width: 100%; height: 400px;"></div>
        </div>
    </div>
</div>

<!-- Incluir Leaflet CSS y JS (ya deberían estar en header.php, pero los ponemos aquí por si acaso) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Tu script del mapa -->
<script src="<?= BASE_URL ?>/js/init.js"></script>

<?php
// Incluir footer (cierra <body> y <html>)
include ROOT_PATH . '/includes/footer.php';
?>