<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrarse | Complejo Tercer Tiempo</title>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../Resource/Registrarse.css">
</head>
<body>
  <main class="pantalla-registro">
    <section class="tarjeta-registro" aria-labelledby="titulo-registro">
      <a class="logo_3T" href="../../Views/Publicidad.php" aria-label="Volver al inicio">
        <span class="v" aria-hidden="true">3T</span>
        <span class="nombre-registro">
          <span>COMPLEJO</span>
          <span>TERCER TIEMPO</span>
        </span>
      </a> 

      <div class="encabezado-registro">
        <p class="etiqueta-registro">Crear una cuenta</p>
        <h1 id="titulo-registro">Registrarse</h1>
        <p>Completá tus datos para gestionar tus reservas.</p>
      </div>

      <form class="formulario-registro" action="../Usuarios/altaDeUsuarios.php" method="POST">
        <input type="hidden" name="token_csrf" value="<?= htmlspecialchars($tokenCSRF ?? '', ENT_QUOTES, 'UTF-8') ?>">
        <div class="campo-registro">
          <label for="nombre">Nombre y apellido</label>
          <input type="text" id="nombre" name="nombre" autocomplete="name" maxlength="100" required>
        </div>

        <div class="campo-registro">
          <label for="telefono">Teléfono</label>
          <input type="tel" id="telefono" name="telefono" autocomplete="tel" required>
        </div>

        <div class="campo-registro">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" autocomplete="email" required>
        </div>

        <div class="campo-registro">
          <label for="password">Contraseña</label>
          <input type="password" id="password" name="password" autocomplete="new-password" required>
        </div>

        <button class="boton-registro" type="submit">Crear cuenta</button>
      </form>

      <p class="ayuda-registro">
        ¿Ya tenés una cuenta? <a href="login.php">Iniciá sesión</a>.
      </p>
    </section>
  </main>
</body>
</html>
