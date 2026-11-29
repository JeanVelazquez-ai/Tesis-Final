
<?php
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mensaje = "El sistema de autenticación se habilitará en la siguiente etapa del desarrollo.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Gestión de Riesgos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login-body">

<div class="login-wrapper">

    <div class="login-side">

        <a href="index.php" class="brand login-brand">
            <div class="brand-icon">GR</div>
            <div>
                <strong>Gestión de Riesgos</strong>
                <small>Comunidad Segura</small>
            </div>
        </a>

        <div class="login-side-content">
            <span class="eyebrow">PREVENCIÓN COMUNITARIA</span>

            <h1>
                Trabajamos juntos
                <span>por una comunidad más segura.</span>
            </h1>

            <p>
                Gestiona información, registra incidentes y contribuye
                a fortalecer la prevención comunitaria.
            </p>
        </div>

        <div class="login-side-footer">
            Gestión Comunitaria de Riesgos · Guayaquil
        </div>

    </div>

    <div class="login-main">

        <div class="login-card">

            <a href="index.php" class="back-link">
                ← Volver al inicio
            </a>

            <div class="login-heading">
                <span class="login-icon">GR</span>
                <h2>Bienvenido</h2>
                <p>Ingresa tus datos para acceder a la plataforma.</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="notice">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <div class="form-group">
                    <label for="usuario">Usuario o correo electrónico</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresa tu usuario o correo"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tipo_usuario">Tipo de usuario</label>
                    <select id="tipo_usuario" name="tipo_usuario" required>
                        <option value="">Selecciona tu tipo de acceso</option>
                        <option value="morador">Morador</option>
                        <option value="lider">Líder barrial</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary login-button">
                    Iniciar sesión
                </button>

            </form>

            <div class="login-bottom">
                <p>
                    ¿No tienes una cuenta?
                    <span>El registro estará disponible próximamente.</span>
                </p>
            </div>

            <div class="security-note">
                <span>●</span>
                Plataforma de gestión comunitaria
            </div>

        </div>

    </div>

</div>

</body>
</html>
