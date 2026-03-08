<?php
// header.php
// Iniciamos sesión si no está iniciada (para poder acceder a $_SESSION)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Definir la URL base del proyecto (ajusta según tu carpeta)
// Si tu proyecto está en http://localhost/Bohemius-Tatto-Studio/
define('BASE_URL', 'http://localhost/Bohemius-Tatto-Studio');

// Si estás en un subdirectorio, puedes usar rutas relativas
// Pero con esta variable te aseguras de que todos los enlaces funcionen
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohemius Tattoo Studio</title>
    
    <!-- Enlaces a CSS -->
    <link rel="stylesheet" href="http://localhost/Bohemius-Tatto-Studio/css/styles.css">
    <link rel="stylesheet" href="http://localhost/Bohemius-Tatto-Studio/css/citas.css">
    <link rel="stylesheet" href="http://localhost/Bohemius-Tatto-Studio/css/servicios.css">
    <link rel="stylesheet" href="http://localhost/Bohemius-Tatto-Studio/css/ubicacion.css">
    
    <!-- Tipografías de Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400..700&display=swap" rel="stylesheet">
    
    <!-- Favicon (opcional) -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>/img/favicon.ico">
</head>
<body>
    <!-- Logo (puede ir antes o dentro del navbar) -->
    <div class="logo-container">
        <a href="http://localhost/Bohemius-Tatto-Studio/app/cliente/index.php">
            <img src="http://localhost/Bohemius-Tatto-Studio/img/Logo.png" alt="Bohemius Tattoo Studio Logo" class="logo">
        </a>
    </div>

    <!-- Incluimos el navbar -->
    <?php include 'http://localhost/Bohemius-Tatto-Studio/includes/navbar.php'; ?>

    <!-- Contenedor principal (opcional, puede ir en cada página) -->
    <main class="container">