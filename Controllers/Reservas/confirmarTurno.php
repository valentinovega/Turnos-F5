<?php

// Restringe la confirmaciÃ³n a clientes con sesiÃ³n iniciada.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Cancha.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

if (!exigirSesion()) {
    header('Location: ../Auth/login.php');
    exit;
}

if (!exigirCliente()) {
    header('Location: ../index.php');
    exit;
}

// Valida la cancha, fecha y una de las franjas horarias admitidas.
$idCancha = (int) ($_GET['id_cancha'] ?? 0);
$fecha = $_GET['fecha'] ?? '';
$horaInicio = $_GET['hora_inicio'] ?? '';

$horariosPermitidos = [];

for ($hora = 16; $hora < 23; $hora++) {
    $horaFormateada = sprintf('%02d:00', $hora);
    $horariosPermitidos[] = $horaFormateada;
}

$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');
$ahora = new DateTimeImmutable('now', $zonaHoraria);
$hoy = $ahora->format('Y-m-d');

$fechaValidada = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $fecha,
    $zonaHoraria
);

$canchaValida = $idCancha > 0;

$fechaValida =
    $fechaValidada !== false &&
    $fechaValidada->format('Y-m-d') === $fecha;

$fechaDisponible = $fecha >= $hoy;

$horaValida = in_array(
    $horaInicio,
    $horariosPermitidos,
    true
);

$datosValidos =
    $canchaValida &&
    $fechaValida &&
    $fechaDisponible &&
    $horaValida;

if (!$datosValidos) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Comprueba que la cuenta y la cancha sigan disponibles antes de mostrar la confirmaciÃ³n.
$idUsuario = (int) $_SESSION['id_usuario'];

$usuario = Usuario::obtenerPorId($idUsuario);

if ($usuario === null) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

$cancha = Cancha::obtenerPorId($idCancha);

if ($cancha === null) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

if ($cancha->estado !== 'Disponible') {
    header(
        'Location: ../Usuarios/portalUsuario.php' .
        '?fecha=' . $fecha .
        '&resultado=cancha_no_disponible'
    );
    exit;
}

// Revisa la agenda para que no se confirme un horario que ya reservÃ³ otra persona.
$horaInicioCompleta = $horaInicio . ':00';

$partesHora = explode(':', $horaInicio);
$hora = (int) $partesHora[0];
$horaFinCompleta = sprintf('%02d:00:00', $hora + 1);

$turnosDelDia = Turno::obtenerAgendaFecha($fecha);
$turnoEncontrado = null;

foreach ($turnosDelDia as $turno) {
    $canchaSeleccionada =
        (int) $turno->id_cancha === $idCancha;

    if (!$canchaSeleccionada) {
        continue;
    }

    $estaReservado =
        $turno->id_reserva_activa &&
        $turno->hora_inicio < $horaFinCompleta &&
        $turno->hora_fin > $horaInicioCompleta;

    if ($estaReservado) {
        header(
            '../Usuarios/portalUsuario.php' .
            '?fecha=' . $fecha .
            '&resultado=turno_ocupado'
        );
        exit;
    }

    $turnoSeleccionado =
        $turno->hora_inicio === $horaInicioCompleta &&
        $turno->hora_fin === $horaFinCompleta;

    if ($turnoSeleccionado) {
        $turnoEncontrado = $turno;
    }
}

// Impide abrir el formulario de confirmación para una franja que ya comenzó.
$horaActual = $ahora->format('H:i');

$turnoEmpezado =
    $fecha === $hoy &&
    $horaInicio <= $horaActual;

if ($turnoEmpezado) {
    header(
        'Location: ../Usuarios/portalUsuario.php' .
        '?fecha=' . $fecha .
        '&resultado=turno_pasado'
    );
    exit;
}

// Prepara los datos del horario, su tarifa y los mÃ©todos disponibles.
if ($turnoEncontrado !== null) {
    $precio = (float) $turnoEncontrado->precio;
} else {
    $precio = 30000.00;
}

$metodosDePago = MetodoDePago::obtenerTodos();
$tokenCSRF = tokenCSRF();
$fechaSeleccionada = $fecha;
$horaFin = substr($horaFinCompleta, 0, 5);
$esConfirmacionReserva = true;

// Presenta el formulario para revisar los datos antes de reservar.
require_once __DIR__ . '/../../Views/Usuarios/confirmarReserva.view.php';

