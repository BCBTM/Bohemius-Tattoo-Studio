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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Bohemius</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Alatsi&family=Dancing+Script:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="<?= BASE_URL ?>/img/logocompleto.png" alt="Bohemius" class="login-logo">
                <h2>Bienvenido</h2>
                <p>Inicia sesión en tu cuenta</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" class="login-form">
                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" placeholder="ejemplo@gmail.com" required>
                </div>
                <div style="position: relative;">
                    <label>Contraseña:</label>
                    <input type="password" name="password" id="password" required>
                    <i class="fas fa-eye" id="togglePassword" style="position: absolute; right: 10px; top: 70%; transform: translateY(-50%); cursor: pointer;"></i>
                </div>
                <button type="submit" class="btn-login">Entrar</button>
            </form>

            <div class="login-footer">
                <p>¿No tienes cuenta? <a href="signup.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>