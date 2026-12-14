<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos de reserva y de turnos para validar disponibilidad.
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Acepta la creaciÃ³n Ãºnicamente desde el formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexReservas.php');
    exit;
}

// Valida las claves forÃ¡neas; el precio se toma del turno en la base.
$idUsuario = (int) ($_POST['id_usuario'] ?? 0);
$idTurno = (int) ($_POST['id_turno'] ?? 0);
$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

if (
    $idUsuario <= 0 ||
    $idTurno <= 0 ||
    $idMetodoPago <= 0
) {
    header('Location: crearReserva.php?resultado=error');
    exit;
}

$usuario = Usuario::obtenerPorId($idUsuario);
$turno = Turno::obtenerPorId($idTurno);
$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);

if (
    $usuario === null ||
    $turno === null ||
    $metodoDePago === null
) {
    header('Location: crearReserva.php?resultado=error');
    exit;
}

// Confirma que el turno siga libre para no aceptar una selecciÃ³n desactualizada.
$turnosDisponibles = Turno::obtenerDisponibles();
$turnoDisponible = false;

foreach ($turnosDisponibles as $turno) {
    if ((int) $turno->id_turno === $idTurno) {
        $turnoDisponible = true;
        break;
    }
}

if (!$turnoDisponible) {
    header('Location: crearReserva.php?resultado=turno_ocupado');
    exit;
}

// Asigna los datos validados y crea la reserva en estado confirmada.
$reserva = new Reserva();
$reserva->id_usuario = $idUsuario;
$reserva->id_turno = $idTurno;
$reserva->id_metodo_de_pago = $idMetodoPago;
$reserva->estado = 'Confirmada';
$resultado = $reserva->crear();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexReservas.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

