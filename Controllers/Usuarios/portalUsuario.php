<?php

// Restringe este portal a cuentas con rol Cliente.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Cancha.php';
require_once __DIR__ . '/../../Models/Turno.php';

// Comprueba la sesión y el rol antes de cargar el portal.
if (!exigirSesion()) {
    header('Location: ../Auth/login.php');
    exit;
}

if (!exigirCliente()) {
    header('Location: ../index.php');
    exit;
}

// Recupera la cuenta desde la sesión y cierra el acceso si dejó de existir.
$usuario = Usuario::obtenerPorId($_SESSION['id_usuario']);
if (!$usuario) {
    // Limpia una sesión cuyo usuario dejó de existir en la base.
    session_unset();
    session_destroy();
    header('Location: ../Auth/login.php');
    exit;
}

// Valida la fecha elegida y evita mostrar dÃ­as anteriores al actual.
$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');

$ahora = new DateTimeImmutable('now', $zonaHoraria);
$hoy = $ahora->format('Y-m-d');

$fechaSeleccionada = $_GET['fecha'] ?? $hoy;

if (!is_string($fechaSeleccionada)) {
    $fechaSeleccionada = $hoy;
}

$fechaValidada = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $fechaSeleccionada,
    $zonaHoraria
);

$fechaCorrecta =
    $fechaValidada !== false &&
    $fechaValidada->format('Y-m-d') === $fechaSeleccionada;

$fechaInvalida = !$fechaCorrecta || $fechaSeleccionada < $hoy;

if ($fechaInvalida) {
    $fechaSeleccionada = $hoy;
}

// Carga las tres partes de la agenda: canchas, reservas y mÃ©todos de pago.
$canchas = Cancha::obtenerTodos();
$turnosFecha = Turno::obtenerAgendaFecha($fechaSeleccionada);
$misReservas = $usuario->reservas();
$tokenCSRF = tokenCSRF();

// Construye siete franjas de una hora para cada cancha, de 16:00 a 23:00.
$agenda = [];

for ($hora = 16; $hora < 23; $hora++) {
    $horaInicio = sprintf('%02d:00:00', $hora);
    $horaFin = sprintf('%02d:00:00', $hora + 1);

    foreach ($canchas as $cancha) {
        $idCancha = $cancha->id_cancha;

        if (!isset($agenda[$idCancha])) {
            $agenda[$idCancha] = [
                'cancha' => $cancha,
                'turnos' => []
            ];
        }

        $agenda[$idCancha]['turnos'][$horaInicio] = [
            'inicio' => $horaInicio,
            'fin' => $horaFin,
            'id_turno' => null,
            'precio' => 30000.00,
            'reservado' => false
        ];
    }
}

// Vincula los registros de la base con la franja correspondiente y bloquea cruces reservados.
foreach ($turnosFecha as $turno) {
    $idCancha = $turno->id_cancha;

    if (!isset($agenda[$idCancha])) {
        continue;
    }

    foreach ($agenda[$idCancha]['turnos'] as &$franja) {
        if (
            $turno->hora_inicio === $franja['inicio'] &&
            $turno->hora_fin === $franja['fin']
        ) {
            $franja['id_turno'] = (int) $turno->id_turno;
            $franja['precio'] = (float) $turno->precio;
        }

        if (
            $turno->id_reserva_activa &&
            $turno->hora_inicio < $franja['fin'] &&
            $turno->hora_fin > $franja['inicio']
        ) {
            $franja['reservado'] = true;
        }
    }

    unset($franja);
}

// Define el estado visible de cada espacio segÃºn cancha, reserva y hora local.
$horaActual = $ahora->format('H:i');
$esHoy = $fechaSeleccionada === $hoy;

foreach ($agenda as &$datosCancha) {
    $canchaDisponible = $datosCancha['cancha']->estado === 'Disponible';

    foreach ($datosCancha['turnos'] as &$franja) {
        if (!$canchaDisponible) {
            $franja['estado'] = 'cancha_no_disponible';
        } elseif ($franja['reservado']) {
            $franja['estado'] = 'reservado';
        } elseif ($esHoy && substr($franja['fin'], 0, 5) <= $horaActual) {
            $franja['estado'] = 'pasado';
        } elseif ($esHoy && substr($franja['inicio'], 0, 5) <= $horaActual) {
            $franja['estado'] = 'en_curso';
        } else {
            $franja['estado'] = 'disponible';
        }
    }

    unset($franja);
}

unset($datosCancha);

// Presenta el portal de reservas de cliente.
require_once __DIR__ . '/../../Views/Usuarios/portal.view.php';

