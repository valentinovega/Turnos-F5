<?php
// Carga la seguridad de sesión y el modelo de usuarios.

require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Usuario.php';

// Devuelve al formulario cuando las credenciales no son válidas.
function volverAlLogin()
{
    header('Location: login.php?resultado=credenciales');
    exit;
}

// Acepta únicamente formularios POST con token CSRF válido.
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !validarTokenCSRF($_POST['token_csrf'] ?? null)
) {
    volverAlLogin();
}

// Lee y limpia las credenciales recibidas.
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $password === ''
) {
    volverAlLogin();
}

// Busca la cuenta asociada al correo.
$usuario = Usuario::obtenerPorEmail($email);

if (!$usuario) {
    volverAlLogin();
}

$passwordValida = password_verify(
    $password,
    $usuario->password
);

if (!$passwordValida) {
    volverAlLogin();
}

$rol = $usuario->rol();
$rolesPermitidos = ['administrador', 'cliente'];
$nombreRol = strtolower(trim((string) ($rol->nombre ?? '')));

if (
    !$rol ||
    !in_array($nombreRol, $rolesPermitidos, true)
) {
    volverAlLogin();
}

autenticarUsuario($usuario, $rol);

if ($nombreRol === 'administrador') {
    header('Location: ../index.php');
    exit;
}

header('Location: ../Usuarios/portalUsuario.php');
exit;