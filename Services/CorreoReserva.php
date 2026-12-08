<?php

require_once __DIR__ . '/../Libraries/PHPMailer/src/Exception.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/../Libraries/PHPMailer/src/SMTP.php';
require_once __DIR__ . '/ComprobantePdf.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Envía el comprobante con el PDF adjunto al cliente de una reserva.
class CorreoReserva
{
    public static function enviar(Reserva $reserva, $tipo = 'solicitud')
    {
        $configuracion = require __DIR__ . '/../config/correo.php';
        $usuario = $reserva->usuario();
        if (!$usuario || !filter_var($usuario->email, FILTER_VALIDATE_EMAIL) || $configuracion['username'] === '' || $configuracion['password'] === '' || $configuracion['from_email'] === '') {
            error_log('Correo de reserva no enviado: falta configuración SMTP o el email del cliente.');
            return false;
        }

        try {
            $pdf = ComprobantePdf::generar($reserva);
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $configuracion['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $configuracion['username'];
            $mail->Password = $configuracion['password'];
            $mail->Port = $configuracion['port'];
            $mail->CharSet = 'UTF-8';
            $mail->SMTPDebug = 0;
            $mail->SMTPSecure = strtolower($configuracion['encryption']) === 'ssl'
                ? PHPMailer::ENCRYPTION_SMTPS
                : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->setFrom($configuracion['from_email'], $configuracion['from_name']);
            $mail->addAddress($usuario->email, $usuario->nombre);
            $mail->isHTML(true);
            $mail->Subject = $tipo === 'confirmacion'
                ? 'Reserva confirmada - Complejo Tercer Tiempo'
                : 'Comprobante de reserva - Complejo Tercer Tiempo';
            $mail->Body = self::mensaje($reserva, $tipo);
            $mail->AltBody = 'Adjuntamos el comprobante de tu reserva N° ' . $reserva->id_reserva . '.';
            $mail->addStringAttachment($pdf, 'comprobante-reserva-' . $reserva->id_reserva . '.pdf', 'base64', 'application/pdf');
            $mail->send();
            return true;
        } catch (Exception $error) {
            error_log('No se pudo enviar el comprobante de la reserva ' . $reserva->id_reserva . ': ' . $error->getMessage());
            return false;
        } catch (Throwable $error) {
            error_log('No se pudo generar el comprobante de la reserva ' . $reserva->id_reserva . ': ' . $error->getMessage());
            return false;
        }
    }

    private static function mensaje(Reserva $reserva, $tipo)
    {
        $turno = $reserva->turno();
        $cancha = $turno ? $turno->cancha() : null;
        $saludo = htmlspecialchars($reserva->usuario()->nombre, ENT_QUOTES, 'UTF-8');
        $estado = htmlspecialchars($reserva->estado, ENT_QUOTES, 'UTF-8');
        $detalle = htmlspecialchars(($cancha ? $cancha->nombre : 'Cancha') . ' - ' . $turno->fecha . ' - ' . substr($turno->hora_inicio, 0, 5) . ' a ' . substr($turno->hora_fin, 0, 5), ENT_QUOTES, 'UTF-8');
        $introduccion = $tipo === 'confirmacion'
            ? 'El complejo confirmó tu reserva.'
            : 'Recibimos tu solicitud de reserva.';
        return '<p>Hola ' . $saludo . ',</p><p>' . $introduccion . '</p><p><strong>Reserva N° ' . (int) $reserva->id_reserva . '</strong><br>' . $detalle . '<br>Estado: ' . $estado . '</p><p>Adjuntamos el comprobante en formato PDF.</p><p>Complejo Tercer Tiempo</p>';
    }
}
