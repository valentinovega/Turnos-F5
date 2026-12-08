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
$id_reserva = filter_var($_POST['id_reserva'] ?? null, FILTER_VALIDATE_INT);
$reserva = $id_reserva ? Reserva::obtenerPorId($id_reserva) : null;
$id_usuario = filter_var($_POST['id_usuario'] ?? null, FILTER_VALIDATE_INT);
$id_turno = filter_var($_POST['id_turno'] ?? null, FILTER_VALIDATE_INT);
$id_metodo_de_pago = filter_var($_POST['id_metodo_de_pago'] ?? null, FILTER_VALIDATE_INT);
$turno = $id_turno ? Turno::obtenerPorId($id_turno) : null;
$estado = $_POST['estado'] ?? '';
$estadoAnterior = $reserva ? $reserva->estado : '';
if (!$reserva || !$id_usuario || !Usuario::obtenerPorId($id_usuario) || !$turno || !$id_metodo_de_pago || !MetodoDePago::obtenerPorId($id_metodo_de_pago) || !in_array($estado, ['Pendiente', 'Confirmada', 'Cancelada'], true)) {
    header('Location: indexReservas.php?resultado=error');
    exit;
}

// Comprueba que el turno elegido estÃ© libre o ya pertenezca a esta reserva.
$turnosDisponibles = Turno::obtenerDisponibles($id_reserva);
$idsDisponibles = array_map(function ($turno) { return (int) $turno->id_turno; }, $turnosDisponibles);
if (!in_array((int) $id_turno, $idsDisponibles, true)) {
    header('Location: editarReserva.php?id=' . $id_reserva . '&resultado=turno_ocupado');
    exit;
}

// Actualiza las claves forÃ¡neas y el estado de la reserva.
$reserva->id_usuario = $id_usuario;
$reserva->id_turno = $id_turno;
$reserva->id_metodo_de_pago = $id_metodo_de_pago;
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

