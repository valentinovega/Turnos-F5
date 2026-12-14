<?php

// Restringe la solicitud de turno a clientes autenticados.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';
require_once __DIR__ . '/../../Services/CorreoReserva.php';

if (!exigirSesion()) {
    header('Location: ../Auth/login.php');
    exit;
}

if (!exigirCliente()) {
    header('Location: ../index.php');
    exit;
}

// Valida token y mÃ©todo HTTP para aceptar solo el formulario de la agenda.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

$tokenValido = validarTokenCSRF($_POST['token_csrf'] ?? null);

if (!$tokenValido) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Comprueba que cancha, fecha, hora y medio de pago sean vÃ¡lidos.
$idCancha = (int) ($_POST['id_cancha'] ?? 0);
$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

$fecha = $_POST['fecha'] ?? '';
$horaInicio = $_POST['hora_inicio'] ?? '';
$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');

$horariosPermitidos = [];

for ($hora = 16; $hora < 23; $hora++) {
    $horariosPermitidos[] = sprintf('%02d:00', $hora);
}

$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');
$ahora = new DateTimeImmutable('now', $zonaHoraria);
$hoy = $ahora->format('Y-m-d');

$fechaValidada = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $fecha,
    $zonaHoraria
);

$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);

$datosValidos =
    $idCancha > 0 &&
    $idMetodoPago > 0 &&
    $metodoDePago !== null &&
    $fechaValidada !== false &&
    $fechaValidada->format('Y-m-d') === $fecha &&
    $fecha >= $hoy &&
    in_array($horaInicio, $horariosPermitidos, true) &&
    $nombre !== '' &&
    strlen($nombre) <= 100 &&
    $telefono !== '' &&
    strlen($telefono) <= 20;

if (!$datosValidos) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Evita registrar una franja que ya comenzó en el día actual.
$fechaHoy = $hoy;
$horaActual = $ahora->format('H:i');

$turnoEmpezado =
    $fecha === $fechaHoy &&
    $horaInicio <= $horaActual;

if ($turnoEmpezado) {
    header(
        'Location: ../Usuarios/portalUsuario.php' .
        '?fecha=' . $fecha .
        '&resultado=turno_pasado'
    );
    exit;
}

// Calcula el fin de una hora y reserva en transacciÃ³n para evitar duplicados.
$horaFin = sprintf('%02d:00:00', (int) substr($horaInicio, 0, 2) + 1);
$idReservaCreada = null;
$resultado = Reserva::reservarHorario(
    (int) $_SESSION['id_usuario'],
    $idCancha,
    $idMetodoPago,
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

