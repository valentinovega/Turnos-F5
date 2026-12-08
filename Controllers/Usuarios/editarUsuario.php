<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos para buscar la cuenta y las opciones de rol.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Rol.php';

// Valida el identificador recibido por la URL y busca el usuario.
$id_usuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$usuario = $id_usuario ? Usuario::obtenerPorId($id_usuario) : null;
if (!$usuario) {
    header('Location: indexUsuarios.php?resultado=error');
    exit;
}

// Conserva el rol existente; las cuentas Administrador se administran desde la base.
$rolActual = $usuario->rol();
$roles = $rolActual ? [$rolActual] : [];
$tituloPagina = 'Editar usuario Â· Tercer Tiempo';
require_once __DIR__ . '/../../Views/Usuarios/edit.view.php';

