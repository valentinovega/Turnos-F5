<?php
// Usa el título enviado por la vista o uno predeterminado.
$tituloPagina = $tituloPagina ?? 'Panel de gestión · Tercer Tiempo';

// Rutas principales del proyecto.
$baseProyectoUrl = '/Gestion-de-Turnos-F5-main/';
$baseControladores = $baseProyectoUrl . 'Controllers/';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Configura idioma, escala adaptable y título de la pantalla. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapar($tituloPagina) ?></title>

    <!-- Usa la tipografía del sitio cuando hay conexión y conserva fuentes de respaldo. -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Carga los estilos comunes del panel de administración. -->
    <link rel="stylesheet" href="<?= escapar($baseProyectoUrl . 'Resource/Crud.css') ?>">
</head>
<body>
    <!-- Mantiene la navegación a mano en todas las pantallas de gestión. -->
    <header class="barra-superior">
        <a class="marca" href="<?= escapar($baseControladores . 'index.php') ?>">Tercer Tiempo</a>
        <nav aria-label="Gestión del complejo">
            <a href="<?= escapar($baseControladores . 'Usuarios/indexUsuarios.php') ?>">Usuarios</a>
            <a href="<?= escapar($baseControladores . 'Canchas/indexCanchas.php') ?>">Canchas</a>
            <a href="<?= escapar($baseControladores . 'Reservas/indexReservas.php') ?>">Reservas</a>
            <a href="<?= escapar($baseControladores . 'MetodosDePago/indexMetodosDePago.php') ?>">Métodos de pago</a>
            <a href="<?= escapar($baseProyectoUrl . 'Views/Publicidad.php') ?>">Ver complejo</a>
        </nav>
        <div class="sesion-usuario">
            <span><?= escapar($_SESSION['nombre'] ?? 'Administrador') ?></span>
            <form action="<?= escapar($baseControladores . 'cerrarSesion.php') ?>" method="POST">
                <input type="hidden" name="token_csrf" value="<?= escapar(tokenCSRF()) ?>">
                <button class="boton boton-secundario" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <!-- Abre el contenedor común para el contenido de cada vista. -->
    <main class="contenedor">
