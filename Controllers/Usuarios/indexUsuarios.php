<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga las clases necesarias para consultar usuarios y sus roles.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';

// Obtiene los registros que se mostrarÃ¡n en el listado.
$usuarios = Usuario::obtenerTodos();
$tituloPagina = 'Usuarios Â· Tercer Tiempo';

// Entrega los datos a la vista de listado.
require_once __DIR__ . '/../../Views/Usuarios/index.view.php';

