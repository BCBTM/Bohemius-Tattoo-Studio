<?php
$servidor = "localhost";
$usuario = "root";        // tu usuario de MySQL
$password = "";           // tu contraseña (vacío en XAMPP)
$base_datos = "bohemius_db";

$conn = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Para que las consultas usen UTF-8
$conn->set_charset("utf8mb4");
?>