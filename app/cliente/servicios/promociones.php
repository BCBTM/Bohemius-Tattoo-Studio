<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}
// Resto del código...
?>

<head>
    <meta charset="UTF-8">
    <title>Promociones - Bohemius Tattoo Studio</title>
    <!-- CSS global -->
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/promociones.css">
</head>

<body>
    
</body>