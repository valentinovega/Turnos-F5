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
$idCancha = (int) ($_POST['id_cancha'] ?? 0);

$fecha = $_POST['fecha'] ?? '';
$horaInicio = $_POST['hora_inicio'] ?? '';
$horaFin = $_POST['hora_fin'] ?? '';

if ($idCancha <= 0) {
    header('Location: crearTurno.php?resultado=error');
    exit;
}

$cancha = Cancha::obtenerPorId($idCancha);

if ($cancha === null) {
    header('Location: crearTurno.php?resultado=error');
    exit;
}

$fechaValida = DateTime::createFromFormat('!Y-m-d', $fecha);
$horaInicioValida = DateTime::createFromFormat('!H:i', $horaInicio);
$horaFinValida = DateTime::createFromFormat('!H:i', $horaFin);

$datosValidos =
    $fechaValida !== false &&
    $fechaValida->format('Y-m-d') === $fecha &&
    $fecha >= date('Y-m-d') &&
    $horaInicioValida !== false &&
    $horaFinValida !== false &&
    $horaFin > $horaInicio;

if (!$datosValidos) {
    header('Location: crearTurno.php?resultado=error');
    exit;
}

// Impide asignar dos turnos que se superpongan para la misma cancha.
if (Turno::haySuperposicion($idCancha, $fecha, $horaInicio, $horaFin)) {
    header('Location: crearTurno.php?resultado=superpuesto');
    exit;
}

// Asigna los valores validados y guarda el turno.
$turno = new Turno();
$turno->id_cancha = $idCancha;
$turno->fecha = $fecha;
$turno->hora_inicio = $horaInicio;
$turno->hora_fin = $horaFin;
$turno->precio = 30000.00;
$resultado = $turno->crear();

// Vuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexTurnos.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

