<?php
require 'conexion.php';
session_start();

// Si ya está logueado, redirigir según su rol
if (isset($_SESSION['usuario_id'])) {
    redirigirPorRol($_SESSION['rol_id']);
}

function redirigirPorRol($rol_id) {
    switch ($rol_id) {
        case 1: header("Location: admin/"); break;
        case 2: header("Location: residente/"); break;
        case 3: header("Location: cliente/"); break;
        default: header("Location: index.php");
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Ingresa email y contraseña.";
    } else {
        $stmt = $conn->prepare("SELECT id, nombre, password, rol_id FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $nombre, $hashed, $rol_id);
            $stmt->fetch();
            if (password_verify($password, $hashed)) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['nombre'] = $nombre;
                $_SESSION['rol_id'] = $rol_id;
                redirigirPorRol($rol_id);
            } else {
                $error = "Contraseña incorrecta.";
            }
        } else {
            $error = "Usuario no encontrado o inactivo.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Bohemius</title>
</head>
<body>
    <h2>Iniciar sesión</h2>
    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    <?php if (isset($_SESSION['registro_exitoso'])) {
        echo "<p style='color:green'>".$_SESSION['registro_exitoso']."</p>";
        unset($_SESSION['registro_exitoso']);
    } ?>
    <form method="post" action="">
        <label>Email:</label><br>
        <input type="email" name="email" required><br>
        <label>Contraseña:</label><br>
        <input type="password" name="password" required><br>
        <button type="submit">Entrar</button>
    </form>
    <p>¿No tienes cuenta? <a href="signup.php">Regístrate</a></p>
</body>
</html>