<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga funciones comunes y el modelo de cancha.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Valida el identificador y busca la cancha solicitada.
$idCancha = (int) ($_GET['id'] ?? 0);

if ($idCancha <= 0) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

$cancha = Cancha::obtenerPorId($idCancha);

if ($cancha === null) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

require_once __DIR__ . '/../../Views/Canchas/edit.view.php';

