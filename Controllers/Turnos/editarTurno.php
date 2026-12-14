<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones y los modelos necesarios para editar el turno.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Valida el identificador y busca el turno.
$idTurno = (int) ($_GET['id'] ?? 0);

if ($idTurno <= 0) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

$turno = Turno::obtenerPorId($idTurno);

if ($turno === null) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

// Carga las canchas disponibles para el selector.
$canchas = Cancha::obtenerTodos();

// Presenta el formulario con los datos actuales del turno.
require_once __DIR__ . '/../../Views/Turnos/edit.view.php';

