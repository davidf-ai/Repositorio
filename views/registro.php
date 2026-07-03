<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta — TecnoSoluciones S.A.</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="login-page">

<div class="login-box">
    <h2>Crear Cuenta</h2>
    <p class="subtitle">Regístrate para acceder al sistema</p>

    <?php if (isset($_GET['error'])): ?>
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i> El correo ya está registrado.</div>
    <?php endif; ?>

    <form action="index.php?page=guardar_registro" method="POST">
        <div class="form-group">
            <label for="nombre"><i class="fas fa-user"></i> Nombre completo</label>
            <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre">
        </div>
        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
            <input type="email" id="email" name="email" required
                   placeholder="usuario@tecnosoluciones.com">
        </div>
        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
            <input type="password" id="password" name="password" required
                   placeholder="Mínimo 6 caracteres">
        </div>
        <button type="submit" style="background:linear-gradient(135deg,#065f46,#10b981)">
            <i class="fas fa-user-plus"></i> Crear cuenta
        </button>
    </form>

    <div class="register-link">
        <a href="index.php?page=login">¿Ya tienes cuenta? Inicia sesión</a>
    </div>
</div>

</body>
</html>
