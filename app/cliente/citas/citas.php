<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}
// Resto del código...
?>
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Bohemius Tattoo Studio</title>
    <!-- CSS global -->
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/citas.css">
</head>

<body>
    <section class="citas">
        <div class="cuadro-citas">
            <h2>Selecciona un Servicio</h2>
            <div class="imagenes-citas">
                <div class="opcion">
                    <img src="../../img/citas_tatuaje.png" alt="Cita para tatuaje">
                </div>
                <div class="opcion">
                    <img src="../../img/citas_percing.png" alt="Cita para perforación">
                </div>
            </div>
        </div>
    </section>