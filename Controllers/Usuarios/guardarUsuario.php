<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo que permite persistir el usuario.
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Rol.php';

// Acepta el alta Ãºnicamente cuando se envÃ­a desde el formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: indexUsuarios.php');
    exit;
}

// Valida que los campos obligatorios tengan contenido.
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$idRol = (int) ($_POST['id_rol'] ?? 0);

$rol = Rol::obtenerPorId($idRol);

$nombreValido =
    $nombre !== '';

$emailValido =
    filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

$passwordValida =
    strlen($password) >= 8;

$rolValido =
    $rol !== null &&
    strtolower(trim($rol->nombre)) === 'cliente';

$datosValidos =
    $nombreValido &&
    $emailValido &&
    $passwordValida &&
    $rolValido;

if (!$datosValidos) {
    header('Location: crearUsuario.php?resultado=error');
    exit;
}

// Evita que la restricciÃ³n Ãºnica de email provoque un error al persistir.
if (Usuario::existeEmail($email)) {
    header('Location: crearUsuario.php?resultado=error');
    exit;
}

// Asigna los datos validados y cifra la contraseÃ±a antes de guardarla.
$usuario = new Usuario();
$usuario->id_rol = $rol->id_rol;
$usuario->nombre = $nombre;
$usuario->telefono = trim($_POST['telefono'] ?? '');
$usuario->email = $email;
$usuario->password = password_hash($password, PASSWORD_DEFAULT);

// Ejecuta el alta y vuelve al listado con un mensaje de resultado.
$resultado = $usuario->crear();
header('Location: indexUsuarios.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

