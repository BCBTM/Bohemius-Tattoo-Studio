<?php
if (!defined('ROOT_PATH')) {
    die('Error: configuración no cargada.');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohemius Tattoo Studio</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/styles.css">
    <!-- más CSS si es necesario -->
</head>
<body>
    <!-- Incluir navbar -->
    <?php include ROOT_PATH . '/includes/navbar.php'; ?>
    <main class="container">