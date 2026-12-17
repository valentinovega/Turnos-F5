<?php
// Protege las funciones administrativas según el rol de la sesión.
require_once __DIR__ . '/admin.php';
require_once __DIR__ . '/funciones.php';

// Establece el título que muestra la cabecera común.
$tituloPagina = 'Panel de gestión · Tercer Tiempo';

// Incluye la estructura común y muestra todos los módulos administrables.
require_once __DIR__ . '/../Views/Partials/cabecera.php';
?>
<!-- Presenta enlaces a los módulos administrables del proyecto. -->
<section class="encabezado-pagina">
    <p class="sobrelinea">Administración</p>
    <h1>Panel de gestión</h1>
    <p>Elegí qué información del complejo querés administrar.</p>
</section>

<!-- Cada tarjeta dirige al listado principal de una sección. -->
<section class="modulos" aria-label="Módulos de gestión">
    <a class="modulo" href="Canchas/indexCanchas.php"><span>01</span><h2>Canchas</h2><p>Administrar tipos y disponibilidad.</p></a>
    <a class="modulo" href="Turnos/indexTurnos.php"><span>02</span><h2>Turnos</h2><p>Organizar fechas y horarios disponibles.</p></a>
    <a class="modulo" href="Reservas/indexReservas.php"><span>03</span><h2>Reservas</h2><p>Consultar, modificar o cancelar reservas.</p></a>
    <a class="modulo" href="Usuarios/indexUsuarios.php"><span>04</span><h2>Usuarios</h2><p>Administrar cuentas y roles.</p></a>
    <a class="modulo" href="MetodosDePago/indexMetodosDePago.php"><span>05</span><h2>Métodos de pago</h2><p>Administrar las opciones del catálogo.</p></a>
</section>
<?php

// Cierra la estructura común de la pantalla.
require_once __DIR__ . '/../Views/Partials/pie.php';
