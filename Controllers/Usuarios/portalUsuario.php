<?php

// Restringe este portal a cuentas con rol Cliente.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Cancha.php';
require_once __DIR__ . '/../../Models/Turno.php';

// Recupera la cuenta desde la sesiÃ³n y cierra el acceso si dejÃ³ de existir.
exigirCliente();
$usuario = Usuario::obtenerPorId($_SESSION['id_usuario']);
if (!$usuario) {
    // Limpia una sesiÃ³n cuyo usuario dejÃ³ de existir en la base.
    session_unset();
    session_destroy();
    header('Location: ../Auth/login.php');
    exit;
}

// Valida la fecha elegida y evita mostrar dÃ­as anteriores al actual.
$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');
$ahoraLocal = new DateTimeImmutable('now', $zonaHoraria);
$hoy = $ahoraLocal->format('Y-m-d');
$fechaSolicitada = $_GET['fecha'] ?? $hoy;
$fechaValida = is_string($fechaSolicitada)
    ? DateTimeImmutable::createFromFormat('!Y-m-d', $fechaSolicitada, $zonaHoraria)
    : false;
$fechaInvalida = !$fechaValida || $fechaValida->format('Y-m-d') !== $fechaSolicitada || $fechaSolicitada < $hoy;
$fechaSeleccionada = $fechaInvalida ? $hoy : $fechaSolicitada;

// Carga las tres partes de la agenda: canchas, reservas y mÃ©todos de pago.
$canchas = Cancha::obtenerTodos();
$turnosFecha = Turno::obtenerAgendaFecha($fechaSeleccionada);
$misReservas = $usuario->reservas();
$tokenCSRF = tokenCSRF();

// Construye siete franjas de una hora para cada cancha, de 16:00 a 23:00.
$agenda = [];
for ($hora = 16; $hora < 23; $hora++) {
    $inicio = sprintf('%02d:00:00', $hora);
    $fin = sprintf('%02d:00:00', $hora + 1);
    $clave = $inicio;
    foreach ($canchas as $cancha) {
        if (!isset($agenda[$cancha->id_cancha])) {
            $agenda[$cancha->id_cancha] = ['cancha' => $cancha, 'turnos' => []];
        }
        $agenda[$cancha->id_cancha]['turnos'][$clave] = [
            'inicio' => $inicio,
            'fin' => $fin,
            'id_turno' => null,
            'precio' => 30000.00,
            'reservado' => false
        ];
    }
}

// Vincula los registros de la base con la franja correspondiente y bloquea cruces reservados.
foreach ($turnosFecha as $turno) {
    if (!isset($agenda[$turno->id_cancha])) {
        continue;
    }
    foreach ($agenda[$turno->id_cancha]['turnos'] as $clave => &$franja) {
        if ($turno->hora_inicio === $franja['inicio'] && $turno->hora_fin === $franja['fin']) {
            $franja['id_turno'] = (int) $turno->id_turno;
            $franja['precio'] = (float) $turno->precio;
        }
        if ($turno->id_reserva_activa && $turno->hora_inicio < $franja['fin'] && $turno->hora_fin > $franja['inicio']) {
            $franja['reservado'] = true;
        }
    }
    unset($franja);
}

// Define el estado visible de cada espacio segÃºn cancha, reserva y hora local.
foreach ($agenda as &$datosCancha) {
    foreach ($datosCancha['turnos'] as &$franja) {
        if (strcasecmp(trim((string) $datosCancha['cancha']->estado), 'Disponible') !== 0) {
            $franja['estado'] = 'cancha_no_disponible';
        } elseif ($franja['reservado']) {
            $franja['estado'] = 'reservado';
        } elseif ($fechaSeleccionada === $hoy && substr($franja['fin'], 0, 5) <= $ahoraLocal->format('H:i')) {
            $franja['estado'] = 'pasado';
        } elseif ($fechaSeleccionada === $hoy && substr($franja['inicio'], 0, 5) <= $ahoraLocal->format('H:i')) {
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

