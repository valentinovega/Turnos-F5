<?php

require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: indexMetodosDePago.php');
    exit;
}

$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

if ($idMetodoPago <= 0) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);
$tipo = trim($_POST['tipo'] ?? '');

if ($metodoDePago === null || $tipo === '') {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

$metodoDePago->tipo = $tipo;
$resultado = $metodoDePago->actualizar();

header('Location: indexMetodosDePago.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;

