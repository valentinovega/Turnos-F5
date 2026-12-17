<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y los modelos de turnos.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Obtiene todos los turnos para el listado.
$turnos = Turno::obtenerTodos();
$canchas = Cancha::obtenerTodos();

// Lee los filtros enviados desde el formulario.
$fechaFiltro = is_string($_GET['fecha'] ?? null) ? trim($_GET['fecha']) : '';
$idCanchaFiltro = filter_input(INPUT_GET, 'id_cancha', FILTER_VALIDATE_INT);

// Conserva solo los turnos que coinciden con los filtros seleccionados.
$turnosFiltrados = [];
foreach ($turnos as $turno) {
    if ($fechaFiltro !== '' && $turno->fecha !== $fechaFiltro) {
        continue;
    }

    if ($idCanchaFiltro && (int) $turno->id_cancha !== $idCanchaFiltro) {
        continue;
    }

    $turnosFiltrados[] = $turno;
}

// Ordena los turnos desde la fecha y hora más próximas.
usort($turnosFiltrados, function ($turnoA, $turnoB) {
    return strcmp(
        $turnoA->fecha . ' ' . $turnoA->hora_inicio,
        $turnoB->fecha . ' ' . $turnoB->hora_inicio
    );
});

// Marca los turnos que ya pasaron para diferenciarlos en la tabla.
foreach ($turnosFiltrados as $turno) {
    $turno->pasado = strtotime($turno->fecha . ' ' . $turno->hora_inicio) < time();
}

$turnos = $turnosFiltrados;
$hayFiltros = $fechaFiltro !== '' || $idCanchaFiltro;

// Entrega los registros a la vista de turnos.
require_once __DIR__ . '/../../Views/Turnos/index.view.php';

