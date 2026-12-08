<?php

// Restringe la confirmaciÃ³n a clientes con sesiÃ³n iniciada.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Cancha.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';
exigirCliente();

// Valida la cancha, fecha y una de las franjas horarias admitidas.
$idCancha = filter_var($_GET['id_cancha'] ?? null, FILTER_VALIDATE_INT);
$fecha = is_string($_GET['fecha'] ?? null) ? $_GET['fecha'] : '';
$horaInicio = is_string($_GET['hora_inicio'] ?? null) ? $_GET['hora_inicio'] : '';
$horariosPermitidos = [];
for ($hora = 16; $hora < 23; $hora++) {
    $horariosPermitidos[] = sprintf('%02d:00', $hora);
}
$zonaHoraria = new DateTimeZone('America/Argentina/Buenos_Aires');
$ahoraLocal = new DateTimeImmutable('now', $zonaHoraria);
$fechaValidada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $zonaHoraria);
if (!$idCancha || !$fechaValidada || $fechaValidada->format('Y-m-d') !== $fecha
    || $fecha < $ahoraLocal->format('Y-m-d') || !in_array($horaInicio, $horariosPermitidos, true)) {
    header('Location: ../Usuarios/portalUsuario.php?resultado=error');
    exit;
}

// Comprueba que la cuenta y la cancha sigan disponibles antes de mostrar la confirmaciÃ³n.
$usuario = Usuario::obtenerPorId($_SESSION['id_usuario']);
$cancha = Cancha::obtenerPorId($idCancha);
if (!$usuario || !$cancha || strcasecmp(trim((string) $cancha->estado), 'Disponible') !== 0) {
    header('Location: ../Usuarios/portalUsuario.php?fecha=' . urlencode($fecha) . '&resultado=cancha_no_disponible');
    exit;
}

// Revisa la agenda para que no se confirme un horario que ya reservÃ³ otra persona.
$horaInicioSql = $horaInicio . ':00';
$horaFinSql = sprintf('%02d:00:00', (int) substr($horaInicio, 0, 2) + 1);
$turnosFecha = Turno::obtenerAgendaFecha($fecha);
$turnoExistente = null;
foreach ($turnosFecha as $turnoFecha) {
    if ((int) $turnoFecha->id_cancha !== (int) $idCancha) {
        continue;
    }
    if ($turnoFecha->id_reserva_activa
        && $turnoFecha->hora_inicio < $horaFinSql
        && $turnoFecha->hora_fin > $horaInicioSql) {
        header('Location: ../Usuarios/portalUsuario.php?fecha=' . urlencode($fecha) . '&resultado=turno_ocupado');
        exit;
    }
    if ($turnoFecha->hora_inicio === $horaInicioSql && $turnoFecha->hora_fin === $horaFinSql) {
        $turnoExistente = $turnoFecha;
    }
}

// Impide abrir el formulario de confirmaciÃ³n para una franja que ya comenzÃ³.
if ($fecha === $ahoraLocal->format('Y-m-d') && $horaInicio <= $ahoraLocal->format('H:i')) {
    header('Location: ../Usuarios/portalUsuario.php?fecha=' . urlencode($fecha) . '&resultado=turno_pasado');
    exit;
}

// Prepara los datos del horario, su tarifa y los mÃ©todos disponibles.
$precio = $turnoExistente ? (float) $turnoExistente->precio : 30000.00;
$metodosDePago = MetodoDePago::obtenerTodos();
$tokenCSRF = tokenCSRF();
$fechaSeleccionada = $fecha;
$horaFin = substr($horaFinSql, 0, 5);
$tituloPagina = 'Confirmar turno Â· Tercer Tiempo';
$esConfirmacionReserva = true;

// Presenta el formulario para revisar los datos antes de reservar.
require_once __DIR__ . '/../../Views/Usuarios/confirmarReserva.view.php';

