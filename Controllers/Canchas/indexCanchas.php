<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y el modelo de cancha.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Obtiene las canchas registradas para el listado.
$canchas = Cancha::obtenerTodos();
$tituloPagina = 'Canchas Â· Tercer Tiempo';

// Entrega los datos a la vista de canchas.
require_once __DIR__ . '/../../Views/Canchas/index.view.php';

