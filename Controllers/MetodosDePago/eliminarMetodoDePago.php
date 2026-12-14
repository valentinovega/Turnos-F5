<?php

// Restringe la eliminaciÃ³n del catÃ¡logo a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Acepta la eliminaciÃ³n Ãºnicamente por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: indexMetodosDePago.php');
    exit;
}

// Busca la opciÃ³n y evita borrar referencias usadas por reservas.
$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

if ($idMetodoPago <= 0) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);

if ($metodoDePago === null) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

$reservas = $metodoDePago->reservas();

if (count($reservas) > 0) {
    header('Location: indexMetodosDePago.php?resultado=en_uso');
    exit;
}

// Elimina el metodo solo cuando ninguna reserva lo utiliza.
$resultado = $metodoDePago->eliminar();
header('Location: indexMetodosDePago.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

