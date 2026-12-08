<?php

// Restringe el guardado del catÃ¡logo a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Acepta el alta Ãºnicamente por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: indexMetodosDePago.php');
    exit;
}

// Valida el nombre permitido por la columna tipo.
$tipo = trim($_POST['tipo'] ?? '');
if ($tipo === '' || mb_strlen($tipo) > 255) {
    header('Location: crearMetodoDePago.php?resultado=error');
    exit;
}

// Crea el mÃ©todo y vuelve al listado.
$metodoDePago = new MetodoDePago();
$metodoDePago->tipo = $tipo;
$resultado = $metodoDePago->crear();
header('Location: indexMetodosDePago.php?resultado=' . ($resultado ? 'creado' : 'error'));
exit;

