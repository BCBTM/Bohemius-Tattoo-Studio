<?php
require_once 'config.php';

$file = 'perfiles/residente_20_1773937483.png';
$ruta = UPLOAD_PATH . $file;

echo "UPLOAD_PATH: " . UPLOAD_PATH . "<br>";
echo "Ruta completa esperada: " . $ruta . "<br>";
echo "¿Existe? " . (file_exists($ruta) ? 'SÍ' : 'NO') . "<br>";

if (!file_exists($ruta)) {
    echo "Intentando buscar en otras ubicaciones:<br>";
    $alternativas = [
        ROOT_PATH . '/private/uploads/' . $file,
        ROOT_PATH . '/uploads/' . $file,
        ROOT_PATH . '/img/' . $file,
    ];
    foreach ($alternativas as $alt) {
        echo "- $alt: " . (file_exists($alt) ? 'SÍ' : 'NO') . "<br>";
    }
}
?>