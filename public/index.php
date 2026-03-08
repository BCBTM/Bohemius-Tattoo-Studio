<?php
session_start();
include '../../includes/header.php'; // Ajusta la ruta según profundidad
?>

<!-- public/index.html -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bohemius Tattoo Studio</title>
    <link rel="stylesheet" href="../css/styles.css">

    <!--tiopografia-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400..700&display=swap"
        rel="stylesheet">
</head>

<body>
    <!-- Header con logo centrado -->
    <header>
        <div class="logo">
            <img src="../img/logo.png" alt="Bohemius Tattoo Studio Logo">
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="servicios/index.html">Servicios</a></li>
                <li><a href="residentes.html">Residentes</a></li>
                <li><a href="galeria.html">Galería</a></li>
                <li><a href="ubicacion.html">Ubicación</a></li>
                <li><a href="citas/citas.html">Citas</a></li>
                <li><a href="cuidados.html">Cuidados</a></li>

            </ul>
        </nav>
    </header>

    <!-- Sección principal con imagen de fondo -->
    <main>
        <section class="hero">
            <div class="overlay">
                <div class="texto">
                    <h2>Nuestra misión</h2>
                    <p>Para muchos expertos y melómanos son el mayor grupo de pop-rock de todos los tiempos, tanto por
                        la calidad de sus composiciones como por su carácter innovador y revolucionario. En su época se
                        desató la llamada "beatlemania", pero, muchas décadas después, continúan siendo unánimente
                        admirados y se les ve como la mejor representación de los ideales de su época. Muchos de sus
                        hits están en los principales listados de las mejores canciones de la historia.</p>
                    <h2>Nuestra visión</h2>
                    <p>Los orígenes del grupo se remontan al año 1956 en que John Lennon, que estaba fascinado por los
                        ritmos de rock and roll que llegaban de Estados Unidos a través de las emisoras de radio, creó
                        la formación The Quarry Men junto a su amigo Peter Shotton, que la abandonó al poco tiempo.</p>
                </div>
            </div>
        </section>
    </main>

    <body>

    </body>
    <?php include '../../includes/footer.php'; ?>