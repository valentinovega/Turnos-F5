<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y las canchas que se pueden seleccionar.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Trae las canchas para construir el selector del formulario.
$canchas = Cancha::obtenerTodos();
$tituloPagina = 'Crear turno Â· Tercer Tiempo';

// Presenta el formulario de creaciÃ³n de turno.
require_once __DIR__ . '/../../Views/Turnos/create.view.php';

