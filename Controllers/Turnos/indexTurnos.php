<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y los modelos de turnos.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Turno.php';

// Obtiene todos los turnos para el listado.
$turnos = Turno::obtenerTodos();
$tituloPagina = 'Turnos Â· Tercer Tiempo';

// Entrega los registros a la vista de turnos.
require_once __DIR__ . '/../../Views/Turnos/index.view.php';

