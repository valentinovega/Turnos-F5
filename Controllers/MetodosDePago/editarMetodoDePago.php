<?php

// Restringe la ediciÃ³n del catÃ¡logo a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Valida el identificador y busca el mÃ©todo solicitado.
$idMetodoPago = (int) ($_GET['id'] ?? 0);

if ($idMetodoPago <= 0) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);

if ($metodoDePago === null) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

// Presenta el formulario de ediciÃ³n.
$tokenCSRF = tokenCSRF();
require_once __DIR__ . '/../../Views/MetodosDePago/edit.view.php';

