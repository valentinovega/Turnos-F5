<?php

// Restringe la cancelaciÃ³n a clientes autenticados y carga el modelo.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Reserva.php';

if (!exigirSesion()) {
    header('Location: ../Auth/login.php');
    exit;
}

if (!exigirCliente()) {
    header('Location: ../index.php');
    exit;
}

// Acepta la cancelaciÃ³n solo desde un formulario POST protegido.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Busca la reserva y comprueba que pertenezca a la sesiÃ³n actual.
$idReserva = (int) ($_POST['id_reserva'] ?? 0);

if ($idReserva <= 0) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

$reserva = Reserva::obtenerPorId($idReserva);

if ($reserva === null) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

$idUsuarioActual = (int) $_SESSION['id_usuario'];

if ((int) $reserva->id_usuario !== $idUsuarioActual) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Marca la reserva como cancelada para conservarla en el historial.
$resultado = $reserva->cancelar();
$turno = $reserva->turno();
$fecha = $turno ? '&fecha=' . $turno->fecha : '';
header('Location: ../Usuarios/portalUsuario.php?resultado=' . ($resultado ? 'cancelada' : 'error') . $fecha);
exit;

