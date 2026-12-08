<?php

// Carga la sesiÃ³n y los modelos para verificar las credenciales.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/Usuario.php';

// Acepta el acceso Ãºnicamente desde el formulario POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: login.php?resultado=credenciales');
    exit;
}

// Busca la cuenta por email y verifica la contraseÃ±a almacenada como hash.
$email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
$usuario = filter_var($email, FILTER_VALIDATE_EMAIL) ? Usuario::obtenerPorEmail($email) : null;
$passwordValida = $usuario && password_verify($password, $usuario->password);

// Migra al formato seguro las contraseÃ±as antiguas que estaban guardadas en texto.
if ($usuario && !$passwordValida && $password !== '' && hash_equals((string) $usuario->password, $password)) {
    $nuevoHash = password_hash($password, PASSWORD_DEFAULT);
    if ($usuario->actualizarPassword($nuevoHash)) {
        $usuario->password = $nuevoHash;
        $passwordValida = true;
    }
}

if (!$usuario || !$passwordValida) {
    header('Location: login.php?resultado=credenciales');
    exit;
}

// Obtiene el rol relacionado y crea una sesiÃ³n nueva para la cuenta autenticada.
$rol = $usuario->rol();
if (!$rol || !in_array(strtolower(trim($rol->nombre)), ['administrador', 'cliente'], true)) {
    header('Location: login.php?resultado=credenciales');
    exit;
}
autenticarUsuario($usuario, $rol);

// Dirige a la persona al panel habilitado por su rol.
redirigirSegunRol();

