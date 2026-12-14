<?php

// Protege las rutas del panel para que solo las use una cuenta administradora.
require_once __DIR__ . '/seguridad.php';

if (!exigirSesion()) {
    header('Location: Auth/login.php');
    exit;
}

if (!exigirAdministrador()) {
    header('Location: Usuarios/portalUsuario.php');
    exit;
}
