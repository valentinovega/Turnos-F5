<?php
// Abre el documento y comparte la identidad del cliente en el portal.
$tituloPagina = $tituloPagina ?? 'Mi cuenta · Tercer Tiempo';
$rutaScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$marcaControladores = '/Controllers/';
$posicionControladores = strpos($rutaScript, $marcaControladores);
$baseProyecto = $posicionControladores === false ? '' : substr($rutaScript, 0, $posicionControladores);
$baseProyectoUrl = $baseProyecto === '' ? '' : $baseProyecto . '/';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configura idioma, escala adaptable y título de la página. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($tituloPagina) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= escapar($baseProyectoUrl . 'Resource/Crud.css') ?>">
</head>
<body>
    <!-- Navegación a las acciones disponibles para el cliente. -->
    <header class="barra-superior">
        <a class="marca" href="<?= escapar($baseProyectoUrl . 'Controllers/Usuarios/portalUsuario.php') ?>">Tercer Tiempo</a>
        <nav aria-label="Mi cuenta">
            <?php if (!empty($esConfirmacionReserva)) { ?>
                <a href="<?= escapar($baseProyectoUrl . 'Controllers/Usuarios/portalUsuario.php?fecha=' . urlencode($fechaSeleccionada)) ?>#disponibles">Volver a turnos</a>
                <a href="<?= escapar($baseProyectoUrl . 'Controllers/Usuarios/portalUsuario.php?fecha=' . urlencode($fechaSeleccionada)) ?>#mis-reservas">Mis reservas</a>
            <?php } else { ?>
                <a href="#disponibles">Reservar turno</a><a href="#mis-reservas">Mis reservas</a>
            <?php } ?>
            <a href="<?= escapar($baseProyectoUrl . 'Views/Publicidad.php') ?>">Ver complejo</a>
        </nav>
        <div class="sesion-usuario"><span><?= escapar($_SESSION['nombre'] ?? '') ?></span>
            <form action="<?= escapar($baseProyectoUrl . 'Controllers/cerrarSesion.php') ?>" method="POST"><input type="hidden" name="token_csrf" value="<?= escapar($tokenCSRF) ?>"><button class="boton boton-secundario" type="submit">Cerrar sesión</button></form>
        </div>
    </header>
    <main class="contenedor">
