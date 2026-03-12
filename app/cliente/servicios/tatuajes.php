<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}

// Resto del código...
require_once __DIR__ . '/../../../config.php';

// Opcional: verificar que el usuario sea cliente (rol 3) o permitir acceso público
// if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
//     header("Location: " . BASE_URL . "/index.php");
//     exit;
// }

include ROOT_PATH . '/includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Tatuajes - Cotización Estimada</h1>
    
    <div class="cards-container">
        <!-- RECUADRO 1: MEDIDA -->
        <div class="card">
            <h2>Medida</h2>
            <ul class="card-list">
                <li><strong>Mini</strong> – Hasta 5 cm, ideal para símbolos pequeños, iniciales, microtatuajes</li>
                <li><strong>Pequeño</strong> – 6 a 10 cm, diseños simples con pocos detalles</li>
                <li><strong>Mediano</strong> – 11 a 20 cm, diseños con más detalle y sombra básica</li>
                <li><strong>Grande</strong> – 21 a 30 cm, diseños con alto nivel de detalle o varias figuras</li>
                <li><strong>Extra Grande</strong> – 31 a 40 cm</li>
                <li><strong>Proyecto Especial</strong> – Más de 40 cm (media manga, manga completa, espalda, pierna completa, etc.)</li>
            </ul>
        </div>

        <!-- RECUADRO 2: ZONA DEL CUERPO -->
        <div class="card">
            <h2>Zona del Cuerpo</h2>
            <h3>Zona Tipo A – Zona Fácil</h3>
            <ul class="card-list">
                <li>Antebrazo externo</li>
                <li>Pantorrilla</li>
                <li>Muslo</li>
                <li>Hombro</li>
                <li>Espalda alta</li>
            </ul>
            <h3>Zona Tipo B – Zona Intermedia</h3>
            <ul class="card-list">
                <li>Bíceps</li>
                <li>Antebrazo interno</li>
                <li>Pecho</li>
                <li>Omóplato</li>
                <li>Costado alto</li>
            </ul>
            <h3>Zona Tipo C – Zona Compleja</h3>
            <ul class="card-list">
                <li>Costillas</li>
                <li>Manos</li>
                <li>Dedos</li>
                <li>Cuello</li>
                <li>Rodillas</li>
                <li>Tobillo</li>
                <li>Pie</li>
                <li>Cara</li>
            </ul>
        </div>

        <!-- RECUADRO 3: GRADO DE DIFICULTAD -->
        <div class="card">
            <h2>Grado de Dificultad</h2>
            <h3>Nivel 1 – Básico</h3>
            <ul class="card-list">
                <li>Líneas simples, símbolos, letras pequeñas, sin sombra o sombra mínima</li>
            </ul>
            <h3>Nivel 2 – Intermedio</h3>
            <ul class="card-list">
                <li>Sombras, algunos detalles, varias líneas, figuras combinadas</li>
            </ul>
            <h3>Nivel 3 – Avanzado</h3>
            <ul class="card-list">
                <li>Realismo, retratos, alto nivel de detalle, microrealismo, precisión extrema</li>
            </ul>
            <h3>Nivel 4 – Complejo / Artístico</h3>
            <ul class="card-list">
                <li>Realismo a color, cover up, diseños personalizados grandes, composiciones completas (media manga, manga completa)</li>
            </ul>
        </div>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>