<?php

// Carga funciones, sesiÃ³n y modelos necesarios para mostrar el acceso.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../seguridad.php';

// Evita mostrar el formulario si la persona ya iniciÃ³ sesiÃ³n.
iniciarSesionSegura();
redirigirSegunRol();

// Prepara el token del formulario de acceso.
$tokenCSRF = tokenCSRF();

// Presenta los formularios de inicio de sesiÃ³n y registro.
require_once __DIR__ . '/../../Views/Auth/index.view.php';

