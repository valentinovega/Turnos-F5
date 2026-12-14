<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos de la reserva y sus opciones relacionadas.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Valida el identificador de la URL y busca la reserva.
$idReserva = (int) ($_GET['id'] ?? 0);

if ($idReserva <= 0) {
    header('Location: indexReservas.php?resultado=error');
    exit;
}

$reserva = Reserva::obtenerPorId($idReserva);

if ($reserva === null) {
    header('Location: indexReservas.php?resultado=error');
    exit;
}

// Carga los usuarios, turnos disponibles para esta reserva y mÃ©todos de pago.
$usuarios = Usuario::obtenerTodos();
$turnos = Turno::obtenerDisponibles($idReserva);
$turnoReserva = $reserva->turno();
$precioTurno = $turnoReserva ? (float) $turnoReserva->precio : 0.00;
$metodosDePago = MetodoDePago::obtenerTodos();

// Presenta el formulario con los datos vigentes.
require_once __DIR__ . '/../../Views/Reservas/edit.view.php';

