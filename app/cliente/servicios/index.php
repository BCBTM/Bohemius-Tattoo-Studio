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
<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Bohemius Tattoo Studio</title>
    <!-- CSS global -->
    <link rel="stylesheet" href="../../css/styles.css">
    <link rel="stylesheet" href="../../css/servicios.css">
</head>

<body>
    </head>
    <main>
        <nav class="menu-servicios">
            <ul>
                <li><a href="../../../tatuajes.php">Tatuajes</a></li>
                <li><a href="../../../perforaciones.php">Perforaciones</a></li>
                <li><a href="../../../promociones.php">Promociones</a></li>
            </ul>
        </nav>
        <!--imagenes-->
        <section class="servicios">
            <div class="opcion">
                <a href="tatuajes.html">
                    <img src="../../img/servicio_tatuaje.png" alt="Ejemplo de tatuaje">
                </a>
            </div>

            <div class="opcion">
                <a href="perforaciones.html">
                    <img src="../../img/servicio_percing.png" alt="Ejemplo de perforación">
                </a>
            </div>

            <div class="opcion">
                <a href="promociones.html">
                    <img src="../../img/servicio_promocion.png" alt="Ejemplo de promoción">
                </a>
            </div>
        </section>



        </section>
    </main>
</body>