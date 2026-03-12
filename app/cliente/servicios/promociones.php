<?php
require_once __DIR__ . '/../../../config.php';
session_start();
// Para que solo clientes puedan ver esta página:
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}
include ROOT_PATH . '/includes/header.php';
?>
<!-- Resto del código-->
<div class="container">
    <h1 class="page-title">Promociones</h1>
    
    <div class="promo-container">
        <!-- SECCIÓN: DE TEMPORADA -->
        <div class="promo-section">
            <h2 class="section-title">De Temporada</h2>
            <div class="promo-card">
                <h3>Temporada Navideña</h3>
                <p class="promo-dates">1 - 31 Diciembre</p>
                <div class="promo-item">
                    <h4>Tattoos 2x1 - Individual</h4>
                    <ul>
                        <li>2 tatuajes sencillos</li>
                        <li>Diseño en línea tradicional o línea fina</li>
                        <li>Comisión extra por ser sombreado o relleno</li>
                        <li>Medida máxima de 6 cm</li>
                        <li>2 tintas a elegir por tatuaje</li>
                    </ul>
                </div>
                <div class="promo-item">
                    <h4>Tattoos Dúo</h4>
                    <ul>
                        <li>1 tatuaje por persona</li>
                        <li>Diseño en línea tradicional o línea fina</li>
                        <li>Comisión extra por ser sombreado o relleno</li>
                        <li>Medida máxima de 6 cm</li>
                        <li>2 tintas a elegir por tatuaje</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- SECCIÓN: ESPECIALES -->
        <div class="promo-section">
            <h2 class="section-title">Especiales</h2>
            <div class="promo-card">
                <h3>Tarjeta de Cliente Frecuente</h3>
                <ul>
                    <li>Acumula 1 sello por visita</li>
                    <li>Cada sello equivale a 10% de descuento acumulable</li>
                    <li>Máximo 5 sellos (50%)</li>
                    <li>Al usar la tarjeta, se reinicia</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Botón para solicitar cita (opcional) -->
    <div class="text-center">
        <a href="<?= BASE_URL ?>/app/cliente/nueva_cita.php" class="btn-solicitar">Solicitar Cita</a>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>