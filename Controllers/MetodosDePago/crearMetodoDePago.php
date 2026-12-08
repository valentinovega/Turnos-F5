<?php

// Restringe la creaciÃ³n de mÃ©todos a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';

// Presenta el formulario de alta del catÃ¡logo.
$tituloPagina = 'Agregar mÃ©todo de pago Â· Tercer Tiempo';
$tokenCSRF = tokenCSRF();
require_once __DIR__ . '/../../Views/MetodosDePago/create.view.php';

