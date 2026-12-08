<?php

// Restringe la ediciÃ³n del catÃ¡logo a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Valida el identificador y busca el mÃ©todo solicitado.
$id_metodo_de_pago = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$metodoDePago = $id_metodo_de_pago ? MetodoDePago::obtenerPorId($id_metodo_de_pago) : null;
if (!$metodoDePago) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

// Presenta el formulario de ediciÃ³n.
$tituloPagina = 'Editar mÃ©todo de pago Â· Tercer Tiempo';
$tokenCSRF = tokenCSRF();
require_once __DIR__ . '/../../Views/MetodosDePago/edit.view.php';

