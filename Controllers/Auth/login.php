<?php

// Se incluyen los siguientes archivos
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../seguridad.php';

// Evita mostrar el formulario si la persona ya inicia sesion
iniciarSesion();
if (($_SESSION['rol'] ?? '') === 'administrador') {
    header('Location: ../index.php');
    exit;
}

if (($_SESSION['rol'] ?? '') === 'cliente') {
    header('Location: ../Usuarios/portalUsuario.php');
    exit;
}

// Prepara el token del formulario de acceso.
$tokenCSRF = tokenCSRF();

// Presenta los formularios de inicio de sesion y registro.
require_once __DIR__ . '/../../Views/auth/index.view.php';

