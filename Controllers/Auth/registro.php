<?php

// Carga la seguridad y decide si la cuenta actual puede abrir el registro.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';

iniciarSesion();

if (($_SESSION['rol'] ?? '') === 'administrador') {
    header('Location: ../index.php');
    exit;
}

if (($_SESSION['rol'] ?? '') === 'cliente') {
    header('Location: ../Usuarios/portalUsuario.php');
    exit;
}

// Prepara el token que protege el formulario de alta de clientes.
$tokenCSRF = tokenCSRF();

// Presenta el formulario de registro independiente.
require_once __DIR__ . '/../../Views/auth/registro.view.php';

