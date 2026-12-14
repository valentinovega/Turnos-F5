<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que permite verificar y eliminar el turno.
require_once __DIR__ . '/../../Models/Turno.php';

// Acepta la eliminaciÃ³n Ãºnicamente mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexTurnos.php');
    exit;
}

// Busca el turno solicitado y bloquea la eliminaciÃ³n si todavÃ­a tiene reservas.
$idTurno = (int) ($_POST['id_turno'] ?? 0);

if ($idTurno <= 0) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

$turno = Turno::obtenerPorId($idTurno);

if ($turno === null) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

if (count($turno->reservas()) > 0) {
    header('Location: indexTurnos.php?resultado=en_uso');
    exit;
}

// Elimina solo los turnos que no afectan reservas existentes.
$resultado = $turno->eliminar();

// Vuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexTurnos.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

