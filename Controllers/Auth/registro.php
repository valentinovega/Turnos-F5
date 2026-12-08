<?php

// Carga la seguridad y decide si la cuenta actual puede abrir el registro.
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../funciones.php';
iniciarSesionSegura();
redirigirSegunRol();

// Prepara el token que protege el formulario de alta de clientes.
$tokenCSRF = tokenCSRF();

// Presenta el formulario de registro independiente.
require_once __DIR__ . '/../../Views/Auth/registro.view.php';

