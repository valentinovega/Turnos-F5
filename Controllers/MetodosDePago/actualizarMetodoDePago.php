<?php
// Protege la operación y carga el modelo del método de pago.

require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../seguridad.php';
require_once __DIR__ . '/../../Models/MetodoDePago.php';

// Acepta únicamente formularios POST con token CSRF válido.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validarTokenCSRF($_POST['token_csrf'] ?? null)) {
    header('Location: indexMetodosDePago.php');
    exit;
}

// Valida el identificador recibido desde el formulario.
$idMetodoPago = (int) ($_POST['id_metodo_de_pago'] ?? 0);

if ($idMetodoPago <= 0) {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

// Busca el método y obtiene su nuevo nombre.
$metodoDePago = MetodoDePago::obtenerPorId($idMetodoPago);
$tipo = trim($_POST['tipo'] ?? '');

if ($metodoDePago === null || $tipo === '') {
    header('Location: indexMetodosDePago.php?resultado=error');
    exit;
}

// Guarda los cambios y comunica el resultado.
$metodoDePago->tipo = $tipo;
$resultado = $metodoDePago->actualizar();

header('Location: indexMetodosDePago.php?resultado=' . ($resultado ? 'actualizado' : 'error'));
exit;