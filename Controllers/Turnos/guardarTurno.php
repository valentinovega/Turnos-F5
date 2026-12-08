<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo de turnos para insertar el registro.
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta el alta Ãºnicamente desde el formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexTurnos.php');
    exit;
}

// Valida la cancha, fecha y horas recibidas.
$id_cancha = filter_var($_POST['id_cancha'] ?? null, FILTER_VALIDATE_INT);
$fecha = $_POST['fecha'] ?? '';
$hora_inicio = $_POST['hora_inicio'] ?? '';
$hora_fin = $_POST['hora_fin'] ?? '';
$fechaValida = DateTime::createFromFormat('Y-m-d', $fecha);
$horaInicioValida = DateTime::createFromFormat('H:i', $hora_inicio);
$horaFinValida = DateTime::createFromFormat('H:i', $hora_fin);
if (!$id_cancha || !Cancha::obtenerPorId($id_cancha) || !$fechaValida || $fecha < date('Y-m-d') || !$horaInicioValida || !$horaFinValida || $hora_fin <= $hora_inicio) {
    header('Location: crearTurno.php?resultado=error');
    exit;
}

// Impide asignar dos turnos que se superpongan para la misma cancha.
if (Turno::haySuperposicion($id_cancha, $fecha, $hora_inicio, $hora_fin)) {
    header('Location: crearTurno.php?resultado=superpuesto');
    exit;
}

// Asigna los valores validados y guarda el turno.
$turno = new Turno();
$turno->id_cancha = $id_cancha;
$turno->fecha = $fecha;
$turno->hora_inicio = $hora_inicio;
$turno->hora_fin = $hora_fin;
$turno->precio = 30000.00;
$resultado = $turno->crear();

// Vuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexTurnos.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

