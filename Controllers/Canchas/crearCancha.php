<?php
// Protege las funciones administrativas según el rol de la sesión.
require_once __DIR__ . '/../admin.php';

// Carga las funciones comunes antes de mostrar el formulario.
require_once __DIR__ . '/../funciones.php';

// Define el título y abre el formulario de creación.
require_once __DIR__ . '/../../Views/Canchas/create.view.php';
