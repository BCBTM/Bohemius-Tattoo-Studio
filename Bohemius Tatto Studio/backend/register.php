<?php
include("conexion.php");

// Validar método de solicitud
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    exit("Acceso no permitido");
}

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$rol_id = 1;

// Verificar correo
$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo "Este correo ya está registrado";
    exit();
}
$stmt->close();

// Insertar usuario
$stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $nombre, $email, $password, $rol_id);

if ($stmt->execute()) {
    echo "Registro exitoso";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>