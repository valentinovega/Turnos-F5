<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos que participan en la actualizaciÃ³n.
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Rol.php';

// Acepta cambios solamente mediante el formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexUsuarios.php');
    exit;
}

// Busca el registro original para conservar la contraseÃ±a si el campo queda vacÃ­o.
$id_usuario = filter_var($_POST['id_usuario'] ?? null, FILTER_VALIDATE_INT);
$usuario = $id_usuario ? Usuario::obtenerPorId($id_usuario) : null;
if (!$usuario) {
    header('Location: indexUsuarios.php?resultado=error');
    exit;
}

// Valida los datos editables y comprueba la contraseÃ±a solo cuando se desea cambiar.
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$nuevaPassword = $_POST['password'] ?? '';
$id_rol = filter_var($_POST['id_rol'] ?? null, FILTER_VALIDATE_INT);
// Evita cambiar el rol de cuentas existentes desde este formulario.
$rolActual = $usuario->rol();
$rolEnviado = $id_rol ? Rol::obtenerPorId($id_rol) : null;
if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$rolActual || !$rolEnviado || (int) $rolEnviado->id_rol !== (int) $rolActual->id_rol || ($nuevaPassword !== '' && strlen($nuevaPassword) < 8)) {
    header('Location: editarUsuario.php?id=' . $id_usuario . '&resultado=error');
    exit;
}

// Permite conservar el email propio, pero no duplicarlo en otra cuenta.
if (Usuario::existeEmail($email, $id_usuario)) {
    header('Location: editarUsuario.php?id=' . $id_usuario . '&resultado=error');
    exit;
}

// Actualiza los atributos del modelo y cifra una nueva contraseÃ±a si se indicÃ³.
$usuario->id_rol = $id_rol;
$usuario->nombre = $nombre;
$usuario->telefono = trim($_POST['telefono'] ?? '');
$usuario->email = $email;
if ($nuevaPassword !== '') {
    $usuario->password = password_hash($nuevaPassword, PASSWORD_DEFAULT);
}

// Guarda la modificaciÃ³n y redirige al listado.
$resultado = $usuario->actualizar();
header('Location: indexUsuarios.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

