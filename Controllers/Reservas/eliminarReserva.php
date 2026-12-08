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
$id_reserva = filter_var($_POST['id_reserva'] ?? null, FILTER_VALIDATE_INT);
$reserva = $id_reserva ? Reserva::obtenerPorId($id_reserva) : null;
$resultado = $reserva ? $reserva->eliminar() : false;

// Devuelve al listado con el resultado de la cancelaciÃ³n.
header('Location: indexReservas.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

