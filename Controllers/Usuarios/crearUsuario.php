<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga el modelo y las funciones que necesita el formulario.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Rol.php';

// Limita las altas desde el panel a cuentas Cliente; Administrador se carga en la base.
$rolCliente = Rol::obtenerPorNombre('Cliente');
$roles = $rolCliente ? [$rolCliente] : [];
$tituloPagina = 'Crear usuario Â· Tercer Tiempo';

// Presenta el formulario de alta.
require_once __DIR__ . '/../../Views/Usuarios/create.view.php';

