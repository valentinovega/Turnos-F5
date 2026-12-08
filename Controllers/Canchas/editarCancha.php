<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga funciones comunes y el modelo de cancha.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Valida el identificador y busca la cancha solicitada.
$id_cancha = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$cancha = $id_cancha ? Cancha::obtenerPorId($id_cancha) : null;
if (!$cancha) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

// Abre el formulario con los datos actuales de la cancha.
$tituloPagina = 'Editar cancha Â· Tercer Tiempo';
require_once __DIR__ . '/../../Views/Canchas/edit.view.php';

