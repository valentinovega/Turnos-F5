<?php

require_once __DIR__ . '/../Libraries/FPDF/fpdf.php';

// Genera el informe mensual en memoria para adjuntarlo al correo.
class InformeMensualPdf
{
    public static function generar($informe, $mes, $anio)
    {
        $pdf = new FPDF();
        $pdf->SetMargins(18, 18, 18);
        $pdf->SetAutoPageBreak(true, 18);
        $pdf->AddPage();

        $pdf->SetFillColor(36, 35, 34);
        $pdf->Rect(0, 0, 210, 42, 'F');
        $pdf->SetTextColor(255, 255, 255);
        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->SetXY(18, 14);
        $pdf->Cell(0, 8, self::texto('COMPLEJO TERCER TIEMPO'));

        $pdf->SetTextColor(36, 35, 34);
        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->SetXY(18, 57);
        $pdf->Cell(0, 10, self::texto('Informe mensual'));

        $pdf->SetFont('Helvetica', '', 11);
        $pdf->SetXY(18, 69);
        $pdf->Cell(0, 7, self::texto('Período: ' . self::nombreMes($mes) . ' de ' . $anio));

        $resumen = $informe['resumen'];

        self::titulo($pdf, 'Resumen general', 88);
        $datos = [
            'Total recaudado' => '$' . number_format((float) $resumen['recaudado'], 2, ',', '.'),
            'Total de reservas' => (int) $resumen['total_reservas'],
            'Reservas confirmadas' => (int) $resumen['confirmadas'],
            'Reservas pendientes' => (int) $resumen['pendientes'],
            'Reservas canceladas' => (int) $resumen['canceladas']
        ];

        $y = 100;
        foreach ($datos as $etiqueta => $valor) {
            $pdf->SetXY(18, $y);
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->Cell(55, 7, self::texto($etiqueta));
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(100, 7, self::texto((string) $valor));
            $y += 8;
        }

        self::titulo($pdf, 'Métodos de pago utilizados', 148);
        $y = 160;
        foreach ($informe['metodos'] as $metodo) {
            $pdf->SetXY(18, $y);
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(0, 7, self::texto($metodo['nombre'] . ': ' . $metodo['cantidad'] . ' reservas'));
            $y += 7;
        }

        self::titulo($pdf, 'Canchas utilizadas', $y + 7);
        $y += 19;
        foreach ($informe['canchas'] as $cancha) {
            $pdf->SetXY(18, $y);
            $pdf->SetFont('Helvetica', '', 10);
            $pdf->Cell(0, 7, self::texto($cancha['nombre'] . ': ' . $cancha['cantidad'] . ' reservas'));
            $y += 7;
        }

        $pdf->SetFont('Helvetica', 'I', 8);
        $pdf->SetXY(18, 270);
        $pdf->Cell(174, 6, self::texto('Informe generado automáticamente.'), 0, 0, 'C');

        return $pdf->Output('S');
    }

    // Imprime un título de sección del informe.
    private static function titulo($pdf, $texto, $y)
    {
        $pdf->SetXY(18, $y);
        $pdf->SetFont('Helvetica', 'B', 12);
        $pdf->Cell(0, 8, self::texto($texto));
    }

    // Devuelve el nombre del mes en español.
    private static function nombreMes($mes)
    {
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];

        return $meses[(int) $mes];
    }

    // Convierte texto UTF-8 al formato que utiliza FPDF.
    private static function texto($texto)
    {
        $convertido = iconv('UTF-8', 'Windows-1252//TRANSLIT', (string) $texto);
        return $convertido === false ? (string) $texto : $convertido;
    }
}
