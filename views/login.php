<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — TecnoSoluciones S.A.</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="login-page">

<div class="login-box">
    <h2>TecnoSoluciones</h2>
    <p class="subtitle">Sistema de Gestión de Proyectos</p>

    <?php if (isset($_GET['registrado'])): ?>
        <div class="success-msg"><i class="fas fa-check-circle"></i> ¡Cuenta creada! Ya puedes ingresar.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i> Correo o contraseña incorrectos.</div>
    <?php endif; ?>

    <form action="index.php?page=auth" method="POST">
        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
            <input type="email" id="email" name="email" required
                   placeholder="usuario@tecnosoluciones.com"
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>
        <button type="submit"><i class="fas fa-sign-in-alt"></i> Ingresar al sistema</button>
    </form>

    <div class="register-link">
        <a href="index.php?page=registro">¿No tienes cuenta? Regístrate aquí</a>
    </div>
</div>

</body>
</html>
