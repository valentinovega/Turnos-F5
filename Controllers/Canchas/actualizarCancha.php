<?php

require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta cambios Ãºnicamente desde un formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexCanchas.php');
    exit;
}

// Valida el identificador, comprueba el registro y valida los campos del formulario.
$idCancha = (int) ($_POST['id_cancha'] ?? 0);
$cancha = Cancha::obtenerPorId($idCancha);

$nombre = trim($_POST['nombre'] ?? '');
$tipo = $_POST['tipo'] ?? '';
$estado = $_POST['estado'] ?? '';

$tiposPermitidos = ['Cubierta', 'Al aire libre'];
$estadosPermitidos = ['Disponible', 'Mantenimiento'];

$datosValidos =
    $idCancha > 0 &&
    $cancha !== null &&
    $nombre !== '' &&
    in_array($tipo, $tiposPermitidos) &&
    in_array($estado, $estadosPermitidos);

if (!$datosValidos) {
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

