<?php

// Carga seguridad y modelos para crear una cuenta de cliente.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Rol.php';

// Acepta el registro solo desde el formulario protegido por token.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

$tokenValido = validarTokenCSRF($_POST['token_csrf'] ?? null);

if (!$tokenValido) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

// Valida los datos bÃ¡sicos antes de guardar.
$nombre = trim($_POST['nombre'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$password = $_POST['password'] ?? '';

if ($nombre === '' || strlen($nombre) > 100) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

if ($telefono === '' || strlen($telefono) > 20) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

if (strlen($password) < 8) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

// No permite crear cuentas duplicadas con el mismo email.
if (Usuario::existeEmail($email)) {
    header('Location: ../Auth/registro.php?resultado=correo_existente');
    exit;
}

// Asigna el rol Cliente desde la base, nunca desde un campo enviado por la persona.
$rol = Rol::obtenerPorNombre('Cliente');
if (!$rol) {
    header('Location: ../Auth/registro.php?resultado=sin_rol');
    exit;
}

// Guarda el nombre completo en la columna disponible en el esquema actual.
$usuario = new Usuario();
$usuario->id_rol = $rol->id_rol;
$usuario->nombre = $nombre;
$usuario->telefono = $telefono;
$usuario->email = $email;
$usuario->password = password_hash($password, PASSWORD_DEFAULT);
if (!$usuario->crear()) {
    header('Location: ../Auth/registro.php?resultado=registro');
    exit;
}

// Recupera el registro creado, inicia sesiÃ³n y abre el portal de cliente.
$usuario = Usuario::obtenerPorEmail($email);
autenticarUsuario($usuario, $rol);
header('Location: portalUsuario.php');
exit;

