<?php

// Restringe la cancelaciÃ³n a clientes autenticados y carga el modelo.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Reserva.php';
exigirCliente();

// Acepta la cancelaciÃ³n solo desde un formulario POST protegido.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Busca la reserva y comprueba que pertenezca a la sesiÃ³n actual.
$id_reserva = filter_var($_POST['id_reserva'] ?? null, FILTER_VALIDATE_INT);
$reserva = $id_reserva ? Reserva::obtenerPorId($id_reserva) : null;
if (!$reserva || (int) $reserva->id_usuario !== (int) $_SESSION['id_usuario']) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Marca la reserva como cancelada para conservarla en el historial.
$resultado = $reserva->eliminar();
$turno = $reserva->turno();
$fecha = $turno ? '&fecha=' . urlencode($turno->fecha) : '';
header('Location: ../Usuarios/portalUsuario.php?resultado=' . ($resultado ? 'cancelada' : 'error') . $fecha);
exit;

