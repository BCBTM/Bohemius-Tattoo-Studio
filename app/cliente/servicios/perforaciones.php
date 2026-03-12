<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}
// Resto del código...
require_once __DIR__ . '/../../../config.php';
include ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Perforaciones</h1>
    
    <div class="cards-container">
        <!-- TARJETA 1: ZONA DEL CUERPO -->
        <div class="card">
            <h2>Zona del Cuerpo</h2>
            <ul class="piercing-list">
                <li><strong>Septum</strong> – Acero quirúrgico: $400 | Titanio: $350</li>
                <li><strong>Lengua</strong> – $500</li>
                <li><strong>Nostril</strong> – $350</li>
                <li><strong>Lóbulo</strong> – $350</li>
                <li><strong>Labio</strong> – $450</li>
                <li><strong>Ombligo</strong> – $400</li>
                <!-- Puedes agregar más según tu lista -->
            </ul>
            <div class="special-offer">
                <p> <strong>Perforación para recién nacido</strong> – $200</p>
            </div>
        </div>

        <!-- TARJETA 2: MATERIAL DE PIEZA -->
        <div class="card">
            <h2>Material de Pieza</h2>
            <table class="material-table">
                <thead>
                    <tr>
                        <th>Acero Quirúrgico</th>
                        <th>Titanio</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>$400</td><td>—</td></tr>
                    <tr><td>$350</td><td>—</td></tr>
                    <tr><td>$500</td><td>—</td></tr>
                    <tr><td>$350</td><td>$500</td></tr>
                    <tr><td>$450</td><td>$450</td></tr>
                    <tr><td>$550</td><td>$550</td></tr>
                    <tr><td>$400</td><td>$500</td></tr>
                </tbody>
            </table>
            <p class="table-note">* Los precios son orientativos y pueden variar según la zona y el material seleccionado.</p>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>