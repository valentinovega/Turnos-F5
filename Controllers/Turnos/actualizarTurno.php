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
$id_turno = filter_var($_POST['id_turno'] ?? null, FILTER_VALIDATE_INT);
$turno = $id_turno ? Turno::obtenerPorId($id_turno) : null;
$id_cancha = filter_var($_POST['id_cancha'] ?? null, FILTER_VALIDATE_INT);
$fecha = $_POST['fecha'] ?? '';
$hora_inicio = $_POST['hora_inicio'] ?? '';
$hora_fin = $_POST['hora_fin'] ?? '';
$fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
$horaInicioValida = DateTime::createFromFormat('H:i', $hora_inicio);
$horaFinValida = DateTime::createFromFormat('H:i', $hora_fin);
if (!$turno || !$id_cancha || !Cancha::obtenerPorId($id_cancha) || !$fechaValida || !$horaInicioValida || !$horaFinValida || $hora_fin <= $hora_inicio) {
    header('Location: indexTurnos.php?resultado=error');
    exit;
}

// Impide cruces con otros turnos de la misma cancha, excluyendo el que se edita.
if (Turno::haySuperposicion($id_cancha, $fecha, $hora_inicio, $hora_fin, $id_turno)) {
    header('Location: editarTurno.php?id=' . $id_turno . '&resultado=superpuesto');
    exit;
}

// Asigna los valores y guarda la modificaciÃ³n.
$turno->id_cancha = $id_cancha;
$turno->fecha = $fecha;
$turno->hora_inicio = $hora_inicio;
$turno->hora_fin = $hora_fin;
$resultado = $turno->actualizar();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexTurnos.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

