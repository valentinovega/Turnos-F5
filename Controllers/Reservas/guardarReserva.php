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
$id_usuario = filter_var($_POST['id_usuario'] ?? null, FILTER_VALIDATE_INT);
$id_turno = filter_var($_POST['id_turno'] ?? null, FILTER_VALIDATE_INT);
$id_metodo_de_pago = filter_var($_POST['id_metodo_de_pago'] ?? null, FILTER_VALIDATE_INT);
$turno = $id_turno ? Turno::obtenerPorId($id_turno) : null;
if (!$id_usuario || !Usuario::obtenerPorId($id_usuario) || !$turno || !$id_metodo_de_pago || !MetodoDePago::obtenerPorId($id_metodo_de_pago)) {
    header('Location: crearReserva.php?resultado=error');
    exit;
}

// Confirma que el turno siga libre para no aceptar una selecciÃ³n desactualizada.
$turnosDisponibles = Turno::obtenerDisponibles();
$idsDisponibles = array_map(function ($turno) { return (int) $turno->id_turno; }, $turnosDisponibles);
if (!in_array((int) $id_turno, $idsDisponibles, true)) {
    header('Location: crearReserva.php?resultado=turno_ocupado');
    exit;
}

// Asigna los datos validados y crea la reserva en estado confirmada.
$reserva = new Reserva();
$reserva->id_usuario = $id_usuario;
$reserva->id_turno = $id_turno;
$reserva->id_metodo_de_pago = $id_metodo_de_pago;
$reserva->estado = 'Confirmada';
$resultado = $reserva->crear();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexReservas.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

