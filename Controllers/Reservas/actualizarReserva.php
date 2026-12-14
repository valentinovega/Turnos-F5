<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos para actualizar y validar la disponibilidad del turno.
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';
require_once __DIR__ . '/../../Services/CorreoReserva.php';

// Acepta los cambios Ãºnicamente desde un formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexReservas.php');
    exit;
}

// Busca la reserva y valida los datos recibidos.
$idReserva = (int) ($_POST['id_reserva'] ?? 0);
$idUsuario = (int) ($_POST['id_usuario'] ?? 0);
$idTurno = (int) ($_POST['id_turno'] ?? 0);
$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

$estado = $_POST['estado'] ?? '';

if (
    $idReserva <= 0 ||
    $idUsuario <= 0 ||
    $idTurno <= 0 ||
    $idMetodoPago <= 0
) {
    header('Location: indexReservas.php?resultado=error');
    exit;
}

$reserva = Reserva::obtenerPorId($idReserva);
$usuario = Usuario::obtenerPorId($idUsuario);
$turno = Turno::obtenerPorId($idTurno);
$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);

$estadosPermitidos = [
    'Pendiente',
    'Confirmada',
    'Cancelada'
];

$datosValidos =
    $reserva !== null &&
    $usuario !== null &&
    $turno !== null &&
    $metodoDePago !== null &&
    in_array($estado, $estadosPermitidos, true);

if (!$datosValidos) {
    header('Location: indexReservas.php?resultado=error');
    exit;
}

$estadoAnterior = $reserva->estado;

// Comprueba que el turno elegido estÃ© libre o ya pertenezca a esta reserva.
$turnosDisponibles = Turno::obtenerDisponibles($idReserva);
$turnoDisponible = false;

foreach ($turnosDisponibles as $turnoDisponibleActual) {
    if ((int) $turnoDisponibleActual->id_turno === $idTurno) {
        $turnoDisponible = true;
        break;
    }
}

if (!$turnoDisponible) {
    header('Location: editarReserva.php?id=' . $idReserva . '&resultado=turno_ocupado');
    exit;
}
// Actualiza las claves forÃ¡neas y el estado de la reserva.
$reserva->id_usuario = $idUsuario;
$reserva->id_turno = $idTurno;
$reserva->id_metodo_de_pago = $idMetodoPago;
$reserva->estado = $estado;
$resultado = $reserva->actualizar();

// EnvÃ­a el comprobante actualizado cuando el administrador confirma por primera vez.
if ($resultado && $estado === 'Confirmada' && $estadoAnterior !== 'Confirmada') {
    if (!CorreoReserva::enviar($reserva, 'confirmacion')) {
        header('Location: indexReservas.php?resultado=correo_error');
        exit;
    }
}

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexReservas.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

