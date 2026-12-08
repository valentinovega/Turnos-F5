<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y el modelo de reservas.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Reserva.php';

// Obtiene las reservas para mostrar sus relaciones en el listado.
$reservas = Reserva::obtenerTodos();
$tituloPagina = 'Reservas Â· Tercer Tiempo';

// Entrega los registros a la vista de reservas.
require_once __DIR__ . '/../../Views/Reservas/index.view.php';

