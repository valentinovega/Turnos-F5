<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que guarda la cancha.
require_once __DIR__ . '/../../Models/Cancha.php';

// Acepta el alta Ãºnicamente desde un formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexCanchas.php');
    exit;
}

// Lee y valida el nombre, tipo y estado permitidos por el formulario.
$nombre = trim($_POST['nombre'] ?? '');
$tipo = $_POST['tipo'] ?? '';
$estado = $_POST['estado'] ?? '';

$tiposPermitidos = ['Cubierta', 'Al aire libre'];
$estadosPermitidos = ['Disponible', 'Mantenimiento'];

$datosValidos =
    $nombre !== '' &&
    in_array($tipo, $tiposPermitidos, true) &&
    in_array($estado, $estadosPermitidos, true);

if (!$datosValidos) {
    header('Location: crearCancha.php?resultado=error');
    exit;
}

// Asigna los valores al modelo y guarda la cancha.
$cancha = new Cancha();
$cancha->nombre = $nombre;
$cancha->tipo = $tipo;
$cancha->estado = $estado;
$resultado = $cancha->crear();

// Devuelve al listado con el mensaje correspondiente.
header('Location: indexCanchas.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

