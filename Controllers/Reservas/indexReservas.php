<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes y el modelo de reservas.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Reserva.php';

// Prepara el token que protege el formulario del informe mensual.
$tokenCSRF = tokenCSRF();

// Obtiene las reservas para mostrar sus relaciones en el listado.
$reservas = Reserva::obtenerTodos();

// Prepara los datos que necesita la tabla de reservas.
$reservasMostrar = [];
foreach ($reservas as $reserva) {
    $usuario = $reserva->usuario();
    $turno = $reserva->turno();
    $cancha = $turno ? $turno->cancha() : null;
    $metodo = $reserva->metodoDePago();

    $reservasMostrar[] = [
        'id' => $reserva->id_reserva,
        'nombreUsuario' => $usuario ? $usuario->nombre : 'Usuario eliminado',
        'nombreCancha' => $cancha ? $cancha->nombre : 'Cancha no disponible',
        'nombreMetodo' => $metodo ? $metodo->tipo : 'Sin método',
        'precio' => $turno ? (float) $turno->precio : 0,
        'estado' => $reserva->estado,
        'fecha' => $turno ? $turno->fecha : '',
        'horaInicio' => $turno ? substr($turno->hora_inicio, 0, 5) : '',
        'horaFin' => $turno ? substr($turno->hora_fin, 0, 5) : '',
        'puedeCancelar' => $reserva->estado !== 'Cancelada'
    ];
}

// Entrega los registros a la vista de reservas.
require_once __DIR__ . '/../../Views/Reservas/index.view.php';

