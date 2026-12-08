<?php

// Restringe la solicitud de turno a clientes autenticados.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';
require_once __DIR__ . '/../../Services/CorreoReserva.php';
exigirCliente();

// Valida token y mÃ©todo HTTP para aceptar solo el formulario de la agenda.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Comprueba que cancha, fecha, hora y medio de pago sean vÃ¡lidos.
$idCancha = filter_var($_POST['id_cancha'] ?? null, FILTER_VALIDATE_INT);
$idMetodoDePago = filter_var($_POST['id_metodo_de_pago'] ?? null, FILTER_VALIDATE_INT);
$fecha = is_string($_POST['fecha'] ?? null) ? $_POST['fecha'] : '';
$horaInicio = is_string($_POST['hora_inicio'] ?? null) ? $_POST['hora_inicio'] : '';
$nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
$telefono = is_string($_POST['telefono'] ?? null) ? trim($_POST['telefono']) : '';
$horariosPermitidos = [];
for ($hora = 16; $hora < 23; $hora++) {
    $horariosPermitidos[] = sprintf('%02d:00', $hora);
}
$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');
$hoy = new DateTimeImmutable('today', $zonaHoraria);
$fechaValidada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $zonaHoraria);
if (!$idCancha || !$idMetodoDePago || !MetodoDePago::obtenerPorId($idMetodoDePago)
    || !$fechaValidada || $fechaValidada->format('Y-m-d') !== $fecha || $fecha < $hoy->format('Y-m-d')
    || !in_array($horaInicio, $horariosPermitidos, true) || $nombre === '' || strlen($nombre) > 100
    || $telefono === '' || strlen($telefono) > 20) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Evita registrar una franja que ya comenzÃ³ en el dÃ­a actual.
if ($fecha === $hoy->format('Y-m-d') && $horaInicio <= (new DateTimeImmutable('now', $zonaHoraria))->format('H:i')) {
    header('Location: ../Usuarios/portalUsuario.php?fecha=' . urlencode($fecha) . '&resultado=turno_pasado');
    exit;
}

// Calcula el fin de una hora y reserva en transacciÃ³n para evitar duplicados.
$horaFin = sprintf('%02d:00:00', (int) substr($horaInicio, 0, 2) + 1);
$idReservaCreada = null;
$resultado = Reserva::reservarHorario(
    (int) $_SESSION['id_usuario'],
    $idCancha,
    $idMetodoDePago,
    $fecha,
    $horaInicio . ':00',
    $horaFin,
    $nombre,
    $telefono,
    $idReservaCreada
);

// Actualiza el nombre mostrado en la cabecera despuÃ©s de guardar los nuevos datos.
if ($resultado === 'reservada') {
    $_SESSION['nombre'] = $nombre;
    $reservaCreada = Reserva::obtenerPorId($idReservaCreada);
    if (!$reservaCreada || !CorreoReserva::enviar($reservaCreada, 'solicitud')) {
        $resultado = 'correo_error';
    }
}

// Mantiene la fecha seleccionada y comunica el resultado en la agenda.
header('Location: ../Usuarios/portalUsuario.php?fecha=' . urlencode($fecha) . '&resultado=' . urlencode($resultado));
exit;

