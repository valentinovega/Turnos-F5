<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que actualiza el turno.
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta la actualizaciÃ³n Ãºnicamente desde un formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexTurnos.php');
    exit;
}

// Busca el turno y valida los datos enviados.
$idTurno = (int) ($_POST['id_turno'] ?? 0);
$idCancha = (int) ($_POST['id_cancha'] ?? 0);
$fecha = $_POST['fecha'] ?? '';
$horaInicio = $_POST['hora_inicio'] ?? '';
$horaFin = $_POST['hora_fin'] ?? '';

if ($idTurno <= 0 || $idCancha <= 0) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

$turno = Turno::obtenerPorId($idTurno);
$cancha = Cancha::obtenerPorId($idCancha);

if ($turno === null || $cancha === null) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

$fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);
$horaInicioValida = DateTime::createFromFormat('!H:i', $horaInicio);
$horaFinValida = DateTime::createFromFormat('!H:i', $horaFin);

$datosValidos =
    $fechaValida !== false &&
    $fechaValida->format('Y-m-d') === $fecha &&
    $horaInicioValida !== false &&
    $horaFinValida !== false &&
    $horaFin > $horaInicio;

if (!$datosValidos) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

// Impide cruces con otros turnos de la misma cancha, excluyendo el que se edita.
$haySuperposicion = Turno::haySuperposicion(
    $idCancha,
    $fecha,
    $horaInicio,
    $horaFin,
    $idTurno
);

if ($haySuperposicion) {
    header(
        'Location: editarTurno.php' .
        '?id=' . $idTurno .
        '&resultado=superpuesto'
    );
    exit;
}

// Asigna los valores y guarda la modificaciÃ³n.
$turno->id_cancha = $idCancha;
$turno->fecha = $fecha;
$turno->hora_inicio = $horaInicio;
$turno->hora_fin = $horaFin;
$resultado = $turno->actualizar();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexTurnos.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

