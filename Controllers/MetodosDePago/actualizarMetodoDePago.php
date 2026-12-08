<?php

// Restringe la actualizaciÃ³n del catÃ¡logo a administradores.
// Protege las funciones administrativas segÃºn el rol de la sesiÃ³n.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Acepta cambios Ãºnicamente por POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: indexMetodosDePago.php');
    exit;
}

// Busca el mÃ©todo y valida el nombre actualizado.
$id_metodo_de_pago = filter_var($_POST['id_metodo_de_pago'] ?? null, FILTER_VALIDATE_INT);
$metodoDePago = $id_metodo_de_pago ? MetodoDePago::obtenerPorId($id_metodo_de_pago) : null;
$tipo = trim($_POST['tipo'] ?? '');
if (!$metodoDePago || $tipo === '' || mb_strlen($tipo) > 255) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

// Actualiza y persiste la opciÃ³n del catÃ¡logo.
$metodoDePago->tipo = $tipo;
$resultado = $metodoDePago->actualizar();
header('Location: indexMetodosDePago.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

