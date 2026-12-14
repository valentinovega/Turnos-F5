<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos necesarios para comprobar relaciones antes de borrar.
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta la eliminaciÃ³n Ãºnicamente mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexCanchas.php');
    exit;
}

// Busca la cancha y evita borrar en cascada los turnos que dependen de ella.
$idCancha = (int) ($_POST['id_cancha'] ?? 0);

if ($idCancha <= 0) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

$cancha = Cancha::obtenerPorId($idCancha);

if ($cancha === null) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

$turnos = $cancha->turnos();

if (count($turnos) > 0) {
    header('Location: indexCanchas.php?resultado=en_uso');
    exit;
}

// Elimina la cancha solo cuando no tiene turnos asociados.
$resultado = $cancha->eliminar();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexCanchas.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

