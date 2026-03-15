<?php
require_once __DIR__ . '/../../config.php'; // Ajusta los niveles según necesidad
session_start();

include ROOT_PATH . '/includes/header.php';
?>
<?php 
    if (!isset($_SESSION['usuario_id'])): ?>
        <!-- Hero para no logueados -->
        <section class="hero-registro">
            <h2>Únete a Bohemius Tattoo Studio</h2>
            <p>Regístrate y agenda tu cita con los mejores artistas</p>
            <a href="<?= BASE_URL ?>/backend/signup.php" class="btn-registro">Crear cuenta gratis</a>
        </section>

<?php 
endif; 
?>
<?php
// Al principio del archivo, después de verificar sesión
$conn = new mysqli("localhost", "root", "", "bohemius_db"); // o incluye tu conexion.php

$sql = "SELECT mision, vision FROM info_estudio WHERE id = 1 LIMIT 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$mision = $row['mision'] ?? 'Misión no disponible';
$vision = $row['vision'] ?? 'Visión no disponible';

// Obtener datos de info_estudio (asumiendo que solo hay una fila)
$query = "SELECT banner_principal FROM info_estudio LIMIT 1";
$resultado = $conn->query($query);
$row = $resultado->fetch_assoc();
$banner = $row['banner_principal'] ?? 'img/default-banner.jpg';
?>

<!-- public/index.html -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohemius Tattoo Studio</title>
    <link rel="stylesheet" href="/css/style.css"> 

    <!--tiopografia-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400..700&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Sección principal con imagen de fondo -->
    <main>
        <section class="hero">
            <div class="overlay">
                <div class="texto">
                    <h3>Nuestra misión</h3>
                    <p><?= htmlspecialchars($mision) ?></p>

                    <h3>Nuestra visión</h3>
                    <p><?= htmlspecialchars($vision) ?></p>                </div>
            </div>
            <div class="banner">
                <img src="<?= BASE_URL ?>/<?= $banner ?>" alt="Banner Bohemius">
            </div>
        </section>
    </main>

</body>
<?php include ROOT_PATH . '/includes/footer.php'; ?>