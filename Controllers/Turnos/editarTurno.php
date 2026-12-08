<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones y los modelos necesarios para editar el turno.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Valida el identificador y busca el turno.
$id_turno = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$turno = $id_turno ? Turno::obtenerPorId($id_turno) : null;
if (!$turno) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

// Carga las canchas disponibles para el selector.
$canchas = Cancha::obtenerTodos();
$tituloPagina = 'Editar turno Â· Tercer Tiempo';

// Presenta el formulario con los datos actuales del turno.
require_once __DIR__ . '/../../Views/Turnos/edit.view.php';

