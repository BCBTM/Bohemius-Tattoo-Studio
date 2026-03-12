<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol_id'] != 3) {
    header("Location: " . BASE_URL . "/backend/login.php");
    exit;
}
// Resto del código...
require_once __DIR__ . '/../../config.php';
include ROOT_PATH . '/includes/header.php';
?>


<div class="container">
    <h1 class="page-title">Cuidados posteriores</h1>
    
    <div class="cuidados-grid">
        <!-- SECCIÓN TATUAJES -->
        <section class="cuidados-card">
            <h2 class="section-title">Tatuajes</h2>
            
            <div class="instrucciones">
                <h3>Instrucciones post tatuaje</h3>
                <ol class="numbered-list">
                    <li><strong>Retira el plástico protector</strong> – Retíralo 3 horas después de haber terminado tu tatuaje.</li>
                    <li><strong>Lava tu tatuaje correctamente</strong>
                        <ul>
                            <li>Lava con jabón neutro.</li>
                            <li>Seca con servilleta limpia o deja secar al aire.</li>
                            <li>No frotes.</li>
                        </ul>
                    </li>
                    <li><strong>Aplica bálsamo</strong>
                        <ul>
                            <li>Espera 10 minutos después del lavado.</li>
                            <li>Aplica una ligera capa de bálsamo (no en exceso).</li>
                        </ul>
                    </li>
                    <li><strong>Rutina diaria de cuidado</strong>
                        <ul>
                            <li>Lava tu tatuaje con jabón neutro 2 veces al día durante 2 semanas.</li>
                            <li>Aplica bálsamo 3 veces al día durante 3 semanas o hasta completar un mes, según el proceso de cicatrización.</li>
                        </ul>
                    </li>
                </ol>
            </div>

            <div class="precauciones">
                <h3>Precauciones</h3>
                <ul class="precauciones-list">
                    <li><strong>Durante los primeros 5 días:</strong>
                        <ul>
                            <li>Evita comer carne de puerco.</li>
                            <li>Evita consumir bebidas alcohólicas. (Podrían provocar reacción o afectar la cicatrización).</li>
                        </ul>
                    </li>
                    <li><strong>Durante los primeros 10 días:</strong>
                        <ul>
                            <li>Evita actividades físicas intensas. (Pueden causar mala cicatrización, daño o infección).</li>
                        </ul>
                    </li>
                    <li><strong>Durante las primeras 2 semanas:</strong>
                        <ul>
                            <li>No nadar en albercas, playas o ríos.</li>
                            <li>No exponer el tatuaje directamente al sol.</li>
                        </ul>
                    </li>
                    <li><strong>En todo momento:</strong>
                        <ul>
                            <li>No toques tu tatuaje con manos sucias.</li>
                            <li>No rasques ni retires costras.</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </section>

        <!-- SECCIÓN PERFORACIONES -->
        <section class="cuidados-card">
            <h2 class="section-title">Perforaciones</h2>
            
            <div class="instrucciones">
                <h3>Instrucciones post perforación</h3>
                <ol class="numbered-list">
                    <li><strong>Lava tus manos antes de tocar la perforación</strong> – Siempre limpia tus manos antes de realizar cualquier cuidado.</li>
                    <li><strong>Limpieza diaria</strong>
                        <ul>
                            <li>Limpia la perforación 2 veces al día.</li>
                            <li>Usa solución salina estéril o suero fisiológico.</li>
                            <li>Aplica con una gasa limpia (no algodón, deja residuos).</li>
                            <li>No gires ni muevas la pieza innecesariamente.</li>
                        </ul>
                    </li>
                    <li><strong>Mantén la zona seca</strong>
                        <ul>
                            <li>Después de limpiar, seca con gasa limpia o deja secar al aire.</li>
                            <li>Evita humedad constante.</li>
                        </ul>
                    </li>
                    <li><strong>Deja la pieza original</strong> – No retires ni cambies la joyería hasta que esté completamente cicatrizada.</li>
                </ol>
            </div>

            <div class="precauciones">
                <h3>Precauciones</h3>
                <ul class="precauciones-list">
                    <li>No tocar con manos sucias.</li>
                    <li>No girar ni jugar con la pieza.</li>
                    <li>No aplicar alcohol, agua oxigenada, pomadas o remedios caseros.</li>
                    <li>No retirar costras.</li>
                    <li>Evitar golpes o presión constante.</li>
                    <li>Evitar albercas, playas y jacuzzis durante las primeras semanas.</li>
                    <li>Evitar dormir sobre la perforación (si es en oreja).</li>
                </ul>
            </div>

            <div class="tiempo-cicatrizacion">
                <h3>Tiempo aproximado de cicatrización</h3>
                <ul>
                    <li><strong>Lóbulo:</strong> 6–8 semanas</li>
                    <li><strong>Cartílago:</strong> 3–6 meses</li>
                    <li><strong>Ombligo:</strong> 6–12 meses</li>
                    <li><strong>Nariz:</strong> 2–4 meses</li>
                </ul>
            </div>

            <div class="alerta">
                <h3>Acude al estudio si presentas:</h3>
                <ul>
                    <li>Inflamación excesiva.</li>
                    <li>Dolor intenso.</li>
                    <li>Secreción amarilla/verde con mal olor.</li>
                    <li>Fiebre.</li>
                </ul>
            </div>
        </section>
    </div>
</div>

<?php include ROOT_PATH . '/includes/footer.php'; ?>
