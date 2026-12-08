<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes antes de mostrar el formulario.
require_once __DIR__ . '/../funciones.php';

// Define el tÃ­tulo y abre el formulario de creaciÃ³n.
$tituloPagina = 'Crear cancha Â· Tercer Tiempo';
require_once __DIR__ . '/../../Views/Canchas/create.view.php';

