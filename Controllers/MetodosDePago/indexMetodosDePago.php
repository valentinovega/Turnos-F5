<?php

// Restringe el catÃ¡logo de mÃ©todos de pago a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Obtiene las opciones del catÃ¡logo para mostrarlas.
$metodosDePago = MetodoDePago::obtenerTodos();
$tokenCSRF = tokenCSRF();
$tituloPagina = 'MÃ©todos de pago Â· Tercer Tiempo';

// Entrega los registros a la vista del catÃ¡logo.
require_once __DIR__ . '/../../Views/MetodosDePago/index.view.php';

