<?php
// Usar ruta del sistema, no URL
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/conexion.php';
// Si ya está logueado, redirigir según rol
if (isset($_SESSION['usuario_id'])) {
    switch ($_SESSION['rol_id']) {
        case 1: header("Location: ../app/admin/"); break;
        case 2: header("Location: ../app/residente/"); break;
        case 3: header("Location: ../app/cliente/"); break;
        default: header("Location: ../public/index.php");
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Ingresa email y contraseña.";
    } else {
        $stmt = $conn->prepare("SELECT id, nombre, password, rol_id FROM usuarios WHERE email = ? AND activo = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $nombre, $hashed, $rol_id);
            $stmt->fetch();

            if ($hashed && password_verify($password, $hashed)) {
                $_SESSION['usuario_id'] = $id;
                $_SESSION['nombre'] = $nombre;
                $_SESSION['rol_id'] = $rol_id;

                switch ($rol_id) {
                    case 1: header("Location: ../app/admin/"); break;
                    case 2: header("Location: ../app/residente/"); break;
                    case 3: header("Location: ../app/cliente/"); break;
                    default: header("Location: ../public/index.php");
                }
                exit;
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
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Bohemius</title>
    <!-- Ajusta la ruta del CSS según tu estructura; como login.php está en /backend/, subimos un nivel -->
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <!-- Si tienes un header.php en includes, puedes incluirlo, pero asegúrate de usar ruta del sistema -->
    <!-- Por simplicidad, no incluyo header aquí, pero puedes agregarlo después -->
    <div class="container">
        <h2>Iniciar sesión</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (isset($_SESSION['registro_exitoso'])): ?>
            <div class="alert alert-success"><?= $_SESSION['registro_exitoso']; unset($_SESSION['registro_exitoso']); ?></div>
        <?php endif; ?>
        <form method="post">
            <div>
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div>
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Entrar</button>
        </form>
        <p>¿No tienes cuenta? <a href="signup.php">Regístrate</a></p>
    </div>
    <!-- Si tienes footer.php, puedes incluirlo aquí -->
</body>
</html>