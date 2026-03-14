<?php
// /app/admin/index.php
require_once __DIR__ . '/../../config.php';
session_start();

// Verificar que sea administrador
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: " . BASE_URL . "/index.php");
    exit;
}

// Obtener nombre del admin desde la sesión (ya debería estar)
$nombre = $_SESSION['nombre'] ?? 'Administrador';

include ROOT_PATH . '/includes/header.php';
?>

<div class="admin-dashboard">
    <h1 class="dashboard-title">Bienvenido, <?= htmlspecialchars($nombre) ?></h1>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Residentes</h3>
            <p class="stat-number">0</p>
            <a href="<?= BASE_URL ?>/app/admin/residentes.php" class="stat-link">Gestionar</a>
        </div>
        <div class="stat-card">
            <h3>Clientes</h3>
            <p class="stat-number">0</p>
            <a href="<?= BASE_URL ?>/app/admin/clientes.php" class="stat-link">Ver todos</a>
        </div>
        <div class="stat-card">
            <h3>Citas hoy</h3>
            <p class="stat-number">0</p>
            <a href="<?= BASE_URL ?>/app/admin/citas.php" class="stat-link">Ver agenda</a>
        </div>
        <div class="stat-card">
            <h3>Ingresos mes</h3>
            <p class="stat-number">$0</p>
            <a href="<?= BASE_URL ?>/app/admin/reportes.php" class="stat-link">Ver reportes</a>
        </div>
    </div>

    <div class="quick-actions">
        <h2>Acciones rápidas</h2>
        <div class="actions-grid">
            <a href="<?= BASE_URL ?>/app/admin/residentes.php?accion=nuevo" class="action-btn">Nuevo residente</a>
            <a href="<?= BASE_URL ?>/app/admin/servicios.php" class="action-btn">Gestionar servicios</a>
            <a href="<?= BASE_URL ?>/app/admin/promociones.php" class="action-btn">Promociones</a>
            <a href="<?= BASE_URL ?>/app/admin/citas.php?estado=pendientes" class="action-btn">Citas pendientes</a>
        </div>
    </div>

    <div class="recent-section">
        <h2>Actividad reciente</h2>
        <p>Aquí podrás ver las últimas citas, registros, etc. (próximamente)</p>
        <!-- Esto se puede llenar con consultas a la BD más adelante -->
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>