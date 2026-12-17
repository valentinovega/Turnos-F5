<?php

// Permite acceder al informe solamente al administrador.
require_once __DIR__ . '/../admin.php';
require_once __DIR__ . '/../../Models/Reserva.php';
require_once __DIR__ . '/../../Models/Usuario.php';
require_once __DIR__ . '/../../Services/InformeMensualPdf.php';
require_once __DIR__ . '/../../Services/CorreoInforme.php';

// Comprueba que la solicitud venga del formulario protegido.
if (
    $_SERVER['REQUEST_METHOD'] !== 'POST'
    || !validarTokenCSRF($_POST['token_csrf'] ?? null)
) {
    header('Location: indexReservas.php?resultado=informe_error');
    exit;
}

// Lee y valida el mes y el año solicitados.
$mes = filter_var($_POST['mes'] ?? null, FILTER_VALIDATE_INT);
$anio = filter_var($_POST['anio'] ?? null, FILTER_VALIDATE_INT);

if (!$mes || !$anio || $mes < 1 || $mes > 12 || $anio < 2024 || $anio > (int) date('Y')) {
    header('Location: indexReservas.php?resultado=informe_error');
    exit;
}

// Obtiene los datos del período seleccionado.
$informe = Reserva::obtenerInformeMensual($mes, $anio);
$administrador = Usuario::obtenerPorId($_SESSION['id_usuario']);

if (!$informe || !$administrador || !filter_var($administrador->email, FILTER_VALIDATE_EMAIL)) {
    header('Location: indexReservas.php?resultado=informe_error');
    exit;
}

// Genera el PDF y lo envía al correo del administrador.
$pdf = InformeMensualPdf::generar($informe, $mes, $anio);
$enviado = CorreoInforme::enviar(
    $administrador->email,
    $administrador->nombre,
    $pdf,
    $mes,
    $anio
);

header('Location: indexReservas.php?resultado=' . ($enviado ? 'informe_enviado' : 'informe_error'));
exit;
