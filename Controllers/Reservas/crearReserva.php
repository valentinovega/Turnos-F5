<?php
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';

// Carga los modelos necesarios para completar los selectores del formulario.
require_once __DIR__ . '/../funciones.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Models/Turno.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Trae usuarios, turnos libres y mÃ©todos de pago disponibles.
$usuarios = Usuario::obtenerTodos();
$turnos = Turno::obtenerDisponibles();
$metodosDePago = MetodoDePago::obtenerTodos();
$tituloPagina = 'Crear reserva Â· Tercer Tiempo';

// Presenta el formulario para crear una reserva.
require_once __DIR__ . '/../../Views/Reservas/create.view.php';

