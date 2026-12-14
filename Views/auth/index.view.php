<?php
// Traduce los resultados de autenticación a mensajes claros.
$mensajes = [
    'credenciales' => 'El correo o la contraseña no son correctos.',
    'registro' => 'No se pudo crear la cuenta. Registrate nuevamente.',
    'correo_existente' => 'Ese correo ya tiene una cuenta. Iniciá sesión.',
    'sin_rol' => 'La base no tiene cargado el rol Cliente. Contactá a quien administra el sistema.'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configura la pantalla de acceso con las fuentes y colores del complejo. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · Complejo Tercer Tiempo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../Resource/auth.css">
</head>
<body>
    <!-- Ofrece un camino de vuelta a la publicidad principal. -->
    <header class="auth-barra">
        <a class="auth-marca" href="../../Views/Publicidad.php">3T · Tercer Tiempo</a>
        <a class="auth-volver" href="../../Views/Publicidad.php">Volver al complejo</a>
    </header>

    <main class="auth-contenedor">
        <!-- Presenta el ingreso para clientes y administradores. -->
        <section class="auth-intro">
            <p class="auth-etiqueta">Complejo deportivo · Fútbol 5</p>
            <h1>Iniciá sesión.</h1>
            <p>Ingresá con el correo y la contraseña de tu cuenta.</p>
        </section>

        <!-- Informa errores sin exponer datos internos. -->
        <?php
        $resultado = $_GET['resultado'] ?? null;
        if (is_string($resultado) && isset($mensajes[$resultado])):
        ?>
            <p class="auth-aviso auth-error" role="alert">
                <?= htmlspecialchars($mensajes[$resultado], ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <!-- Valida credenciales con el controlador de acceso. -->
        <section class="auth-panel" aria-labelledby="titulo-login">
            <h2 id="titulo-login">Iniciar sesión</h2>
            <form class="auth-form" action="iniciarSesion.php" method="POST">
                <input type="hidden" name="token_csrf" value="<?= htmlspecialchars($tokenCSRF ?? '', ENT_QUOTES, 'UTF-8') ?>">

                <div class="auth-campo">
                    <label for="email-login">Correo electrónico</label>
                    <input id="email-login" name="email" type="email" autocomplete="email" maxlength="100" required>
                </div>

                <div class="auth-campo">
                    <label for="password-login">Contraseña</label>
                    <input id="password-login" name="password" type="password" autocomplete="current-password" required>
                </div>

                <button class="auth-boton" type="submit">Ingresar</button>
            </form>
        </section>

        <!-- Enlaza el alta de clientes; las cuentas administrador se cargan en la base de datos. -->
        <p class="auth-nota">
            ¿Todavía no tenés cuenta? <a class="auth-volver" href="registro.php">Crear una cuenta de cliente</a>
        </p>
    </main>
</body>
</html>
