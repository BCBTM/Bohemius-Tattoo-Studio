<?php
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/../config.php';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohemius Tattoo Studio</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/cuidados.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/residentes.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/galeria.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/admin.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/citas.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/cliente.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/servicios.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/ubicacion.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <!-- FontAwesome (iconos) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="<?= isset($body_class) ? $body_class : '' ?>">
<div class="top-header">
        <img src="<?= BASE_URL ?>/img/logo.png" alt="Bohemius Tattoo Studio" class="logo-header" style="max-height: 50px; width: auto;">
    </a>
</div>
    <!-- Navbar principal (se incluye aquí) -->
    <?php include ROOT_PATH . '/includes/navbar.php'; ?>
    
    <main>