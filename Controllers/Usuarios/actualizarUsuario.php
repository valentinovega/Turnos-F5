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
$idUsuario = (int) ($_POST['id_usuario'] ?? 0);

if ($idUsuario <= 0) {
    header('Location: indexUsuarios.php?resultado=error');
    exit;
}

$usuario = Usuario::obtenerPorId($idUsuario);

if ($usuario === null) {
    header('Location: indexUsuarios.php?resultado=error');
    exit;
}

// Valida los datos editables y comprueba la contraseÃ±a solo cuando se desea cambiar.
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$nuevaPassword = $_POST['password'] ?? '';
$idRol = (int) ($_POST['id_rol'] ?? 0);

$rolActual = $usuario->rol();
$rolEnviado = Rol::obtenerPorId($idRol);

$nombreValido = $nombre !== '';
$emailValido = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

$rolValido =
    $rolActual !== null &&
    $rolEnviado !== null &&
    (int) $rolActual->id_rol === (int) $rolEnviado->id_rol;

$passwordValida =
    $nuevaPassword === '' ||
    strlen($nuevaPassword) >= 8;

$datosValidos =
    $nombreValido &&
    $emailValido &&
    $rolValido &&
    $passwordValida;

if (!$datosValidos) {
    header(
        'Location: editarUsuario.php?id=' .
        $idUsuario .
        '&resultado=error'
    );
    exit;
}

// Permite conservar el email propio, pero no duplicarlo en otra cuenta.
if (Usuario::existeEmail($email, $idUsuario)) {
    header('Location: editarUsuario.php?id=' . $idUsuario . '&resultado=error');
    exit;
}

// Actualiza los atributos del modelo y cifra una nueva contraseÃ±a si se indicÃ³.
$usuario->id_rol = $idRol;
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

