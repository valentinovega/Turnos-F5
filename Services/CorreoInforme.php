<?php

require_once __DIR__ . '/../Libraries/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

// Envía el informe mensual en formato PDF al administrador.
class CorreoInforme
{
    public static function enviar($email, $nombre, $pdf, $mes, $anio)
    {
        $configuracion = require __DIR__ . '/../config/correo.php';

        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL)
            || $configuracion['username'] === ''
            || $configuracion['password'] === ''
            || $configuracion['from_email'] === ''
        ) {
            error_log('Informe no enviado: falta configuración SMTP o correo válido.');
            return false;
        }

        try {
            $correo = new PHPMailer(true);
            $correo->isSMTP();
            $correo->Host = $configuracion['host'];
            $correo->SMTPAuth = true;
            $correo->Username = $configuracion['username'];
            $correo->Password = $configuracion['password'];
            $correo->Port = $configuracion['port'];
            $correo->CharSet = 'UTF-8';
            $correo->SMTPDebug = 0;
            $correo->SMTPSecure = strtolower($configuracion['encryption']) === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;

            $correo->setFrom($configuracion['from_email'], $configuracion['from_name']);
            $correo->addAddress($email, $nombre);
            $correo->isHTML(true);
            $correo->Subject = 'Informe mensual - Tercer Tiempo';
            $correo->Body = '<p>Hola ' . htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p>Adjuntamos el informe mensual de ' . self::nombreMes($mes) . ' de ' . $anio . '.</p>'
                . '<p>Complejo Tercer Tiempo</p>';
            $correo->AltBody = 'Adjuntamos el informe mensual del complejo.';
            $correo->addStringAttachment(
                $pdf,
                'informe-mensual-' . $anio . '-' . $mes . '.pdf',
                'base64',
                'application/pdf'
            );

            $correo->send();
            return true;
        } catch (Exception $error) {
            error_log('No se pudo enviar el informe mensual: ' . $error->getMessage());
            return false;
        }
    }

    // Devuelve el nombre del mes para el texto del correo.
    private static function nombreMes($mes)
    {
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];

        return $meses[(int) $mes];
    }
}
