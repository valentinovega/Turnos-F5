<?php

require_once __DIR__ . '/../Libraries/FPDF/fpdf.php';
require_once __DIR__ . '/../Models/Reserva.php';

// Genera el comprobante en memoria para poder adjuntarlo sin crear archivos públicos.
class ComprobantePdf
{
    public static function generar(Reserva $reserva)
    {
        $usuario = $reserva->usuario();
        $turno = $reserva->turno();
        $cancha = $turno ? $turno->cancha() : null;
        $metodo = $reserva->metodoDePago();

        if (!$usuario || !$turno || !$cancha || !$metodo) {
            throw new RuntimeException('No se pudieron cargar todos los datos del comprobante.');
        }

        $pdf = new FPDF();
        $pdf->SetMargins(18, 18, 18);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->AddPage();

        // Encabezado visual basado en la paleta de publicidad.php.
        $pdf->SetFillColor(36, 35, 34);
        $pdf->Rect(0, 0, 210, 48, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 25);
        $pdf->SetXY(18, 14);
        $pdf->Cell(22, 10, '3T');
        $pdf->SetFont('Helvetica', 'B', 15);
        $pdf->SetXY(48, 13);
        $pdf->Cell(0, 8, self::texto('COMPLEJO TERCER TIEMPO'));
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetXY(48, 24);
        $pdf->Cell(0, 6, self::texto('Comprobante de reserva')); 

        $pdf->SetTextColor(36, 35, 34);
        $pdf->SetFont('Helvetica', 'B', 20);
        $pdf->SetXY(18, 62);
        $pdf->Cell(0, 10, self::texto('Comprobante de reserva'));

        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(95, 95, 95);
        $pdf->SetXY(18, 74);
        $pdf->Cell(0, 6, self::texto('Reserva N° ' . $reserva->id_reserva));

        $estado = trim((string) $reserva->estado);
        $colorEstado = $estado === 'Confirmada' ? [52, 99, 48] : ($estado === 'Cancelada' ? [154, 54, 54] : [153, 106, 27]);
        $pdf->SetFillColor($colorEstado[0], $colorEstado[1], $colorEstado[2]);
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->SetXY(145, 69);
        $pdf->Cell(47, 10, self::texto($estado), 0, 0, 'C', true);

        $pdf->SetTextColor(36, 35, 34);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetXY(18, 94);
        $pdf->Cell(0, 7, self::texto('Datos del cliente'));
        self::linea($pdf, 18, 104, 'Nombre', $usuario->nombre);
        self::linea($pdf, 18, 113, 'Correo', $usuario->email);
        self::linea($pdf, 18, 122, 'Teléfono', $usuario->telefono ?: 'No informado');

        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetXY(18, 141);
        $pdf->Cell(0, 7, self::texto('Datos de la reserva'));
        self::linea($pdf, 18, 151, 'Cancha', $cancha->nombre);
        self::linea($pdf, 18, 160, 'Fecha', self::fecha($turno->fecha));
        self::linea($pdf, 18, 169, 'Horario', substr($turno->hora_inicio, 0, 5) . ' - ' . substr($turno->hora_fin, 0, 5));
        self::linea($pdf, 18, 178, 'Método de pago', $metodo->tipo);

        $pdf->SetFillColor(238, 240, 231);
        $pdf->SetTextColor(36, 35, 34);
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->SetXY(18, 193);
        $pdf->Cell(174, 14, self::texto('Total: $' . number_format((float) $turno->precio, 2, ',', '.')), 0, 0, 'R', true);

        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(95, 95, 95);
        $pdf->SetXY(18, 222);
        $pdf->MultiCell(174, 5, self::texto('Conservá este comprobante. La reserva queda sujeta al estado indicado en este documento.'), 0, 'L');
        $pdf->SetY(260);
        $pdf->SetDrawColor(210, 210, 210);
        $pdf->Line(18, 258, 192, 258);
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->Cell(0, 6, self::texto('Complejo Tercer Tiempo - Comprobante generado automáticamente'), 0, 0, 'C');

        return $pdf->Output('S');
    }

    private static function linea($pdf, $x, $y, $etiqueta, $valor)
    {
        $pdf->SetXY($x, $y);
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->SetTextColor(95, 95, 95);
        $pdf->Cell(38, 6, self::texto($etiqueta));
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(36, 35, 34);
        $pdf->Cell(136, 6, self::texto($valor));
    }

    private static function fecha($fecha)
    {
        $fechaFormateada = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        return $fechaFormateada ? $fechaFormateada->format('d/m/Y') : $fecha;
    }

    private static function texto($texto)
    {
        $convertido = iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) $texto);
        return $convertido === false ? (string) $texto : $convertido;
    }
}
