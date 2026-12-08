<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Conocé el Complejo Tercer Tiempo, sus canchas de fútbol 5 y horarios de atención.">
  <title>Complejo Tercer Tiempo</title>
  <!-- Se cargan una tipografía deportiva para los títulos y una sans serif elegante para lectura. -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Se carga la hoja de estilos independiente de esta vista. -->
  <link rel="stylesheet" href="../Resource/Publicidad.css">
</head>
<body>
  <main id="tercer-tiempo-view" aria-label="Complejo Tercer Tiempo, fútbol 5">
    <div class="tt-shell">
      <!-- Encabezado con marca, navegación y acceso de usuario. -->
      <header class="tt-header">
        <a class="tt-brand" href="Publicidad.php" aria-label="Complejo Tercer Tiempo, inicio">
          <span class="tt-monogram" aria-hidden="true">3T</span>
        <span class="tt-wordmark"><span>COMPLEJO</span><span>TERCER TIEMPO</span></span>
        </a>
        <!-- Da acceso directo al ingreso o al alta de una cuenta de cliente. -->
        <nav class="tt-nav" aria-label="Acceso a la cuenta">
          <a class="tt-login" href="../Controllers/Auth/login.php">Iniciar sesión</a>
          <a class="tt-register" href="../Controllers/Auth/registro.php">Crear cuenta</a>
        </nav>
      </header>

      <!-- Presentación principal del complejo y cantidad de canchas. -->
      <section class="tt-hero" aria-labelledby="tt-title">
        <div>
          <p class="tt-kicker">Complejo deportivo · Fútbol 5</p>
          <h1 id="tt-title">EL PARTIDO<br />EMPIEZA <span>ACÁ.</span></h1>
          <p class="tt-intro">Juntá a tu equipo y disfrutá el fútbol 5 en Tercer Tiempo.</p>
        </div>
        <div class="tt-count" aria-label="Tres canchas de fútbol 5">
          <span class="tt-count-number" aria-hidden="true">03</span>
          <span class="tt-count-label">Canchas de fútbol 5 para tu próximo partido</span>
        </div>
      </section>

      <!-- Datos generales y ubicación del establecimiento. -->
      <section class="tt-info" aria-label="Información del complejo">
        <div class="tt-info-item">
          <span class="tt-info-label">El complejo</span>
          <span class="tt-info-value">Tercer Tiempo</span>
        </div>
        <div class="tt-info-item">
          <span class="tt-info-label">Deporte</span>
          <span class="tt-info-value">Fútbol 5</span>
        </div>
        <div class="tt-info-item">
          <span class="tt-info-label">Dirección</span>
          <span class="tt-info-value" id="ubicacion">Av. Presidente Perón 5000</span>
        </div>
      </section>

      <!-- Horario de atención, de 15:00 a 23:00. -->
      <section class="tt-hours" id="horarios" aria-labelledby="tt-hours-title">
        <div class="tt-hours-copy">
          <p>Horario de atención</p>
          <h2 id="tt-hours-title">La cancha te espera. Armá el equipo.</h2>
        </div>
        <div aria-label="Abierto de 15:00 a 23:00">
          <div class="tt-hours-range" aria-hidden="true">
            <span>15:00</span><span>—</span><span>23:00</span>
          </div>
          <div class="tt-hours-labels"><span>Apertura</span><span>Cierre</span></div>
        </div>
      </section>

      <!-- Tipos de cancha disponibles en el complejo. -->
      <section class="tt-courts" id="canchas" aria-labelledby="tt-courts-title">
        <div class="tt-section-heading">
          <h2 id="tt-courts-title">Elegí cómo<br />querés jugar.</h2>
          <p>Dos opciones para armar el partido: bajo techo o al aire libre.</p>
        </div>
        <div class="tt-court-grid" role="group" aria-label="Dos opciones de cancha">
          <article class="tt-court">
            <span class="tt-court-number" aria-hidden="true">01</span>
            <h3>Cancha cubierta <span class="tt-court-detail">· 1 cancha</span></h3>
          </article>
          <article class="tt-court">
            <span class="tt-court-number" aria-hidden="true">02</span>
            <h3>Cancha al aire libre <span class="tt-court-detail">· 2 canchas</span></h3>
          </article>
        </div>
      </section>
    </div>
  </main>
</body>
</html>

    </div>
  </main>
</body>
</html>
