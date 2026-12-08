<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que persiste la modificaciÃ³n.
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta cambios Ãºnicamente desde un formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexCanchas.php');
    exit;
}

// Valida el identificador, comprueba el registro y valida los campos del formulario.
$id_cancha = filter_var($_POST['id_cancha'] ?? null, FILTER_VALIDATE_INT);
$cancha = $id_cancha ? Cancha::obtenerPorId($id_cancha) : null;
$nombre = trim($_POST['nombre'] ?? '');
$tipo = $_POST['tipo'] ?? '';
$estado = $_POST['estado'] ?? '';
if (!$cancha || $nombre === '' || !in_array($tipo, ['Cubierta', 'Al aire libre'], true) || !in_array($estado, ['Disponible', 'Mantenimiento'], true)) {
    header('Location: indexCanchas.php?resultado=error');
    exit;
}

// Actualiza el objeto y persiste los cambios.
$cancha->nombre = $nombre;
$cancha->tipo = $tipo;
$cancha->estado = $estado;
$resultado = $cancha->actualizar();

// Devuelve al listado con el resultado de la operaciÃ³n.
header('Location: indexCanchas.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

