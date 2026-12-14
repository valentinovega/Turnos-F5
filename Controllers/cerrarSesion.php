<?php

// Carga y finaliza la sesión activa.
require_once __DIR__ . '/seguridad.php';
iniciarSesion();

// Acepta el cierre mediante POST y token para evitar envíos externos.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Auth/login.php');
    exit;
}

$tokenValido = validarTokenCSRF($_POST['token_csrf'] ?? null);

if (!$tokenValido) {
    header('Location: Auth/login.php');
    exit;
}

// Vacía la sesión y elimina su cookie del navegador.
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $parametrosCookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $parametrosCookie['path'], $parametrosCookie['domain'], $parametrosCookie['secure'], $parametrosCookie['httponly']);
}
session_destroy();

// Vuelve a la vista pública después de salir.
header('Location: ../Views/publicidad.php');
exit;
