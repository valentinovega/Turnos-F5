<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que cancela la reserva y conserva su historial.
require_once __DIR__ . '/../../Models/Reserva.php';

// Acepta la cancelaciÃ³n Ãºnicamente mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexReservas.php');
    exit;
}

// Busca la reserva y cambia su estado a Cancelada.
$idReserva = (int) ($_POST['id_reserva'] ?? 0);
$reserva = null;
$resultado = false;

if ($idReserva > 0) {
    $reserva = Reserva::obtenerPorId($idReserva);

    if ($reserva !== null) {
        $resultado = $reserva->cancelar();
    }
}

// Devuelve al listado con el resultado de la cancelaciÃ³n.
header('Location: indexReservas.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

