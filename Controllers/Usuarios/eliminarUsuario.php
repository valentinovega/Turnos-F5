<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que permite eliminar la cuenta.
require_once __DIR__ . '/../../Models/Usuario.php';

// Restringe la eliminaciÃ³n al envÃ­o POST del formulario del listado.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexUsuarios.php');
    exit;
}

// Busca el usuario indicado y ejecuta su eliminaciÃ³n.
$idUsuario = (int) ($_POST['id_usuario'] ?? 0);
$resultado = false;

if ($idUsuario > 0) {
    $usuario = Usuario::obtenerPorId($idUsuario);

    if ($usuario !== null) {
        $resultado = $usuario->eliminar();
    }
}

// Devuelve el resultado al listado de usuarios.
header('Location: indexUsuarios.php?resultado=' . ($resultado ? 'eliminado' : 'error'));
exit;

