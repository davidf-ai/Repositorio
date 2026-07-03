<?php

require_once "libs/fpdf.php";

class PDF extends FPDF {

    function Header() {
        
        $this->SetFillColor(15, 23, 42);        
        $this->Rect(0, 0, 210, 22, 'F');

        $this->SetTextColor(248, 250, 252);      
        $this->SetFont('Arial', 'B', 16);
        $this->SetY(5);
        $this->Cell(0, 8, 'TECNOSOLUCIONES S.A.', 0, 1, 'C');

        $this->SetFont('Arial', 'I', 9);
        $this->SetTextColor(100, 116, 139);      
        $this->Cell(0, 5, utf8_decode('Reporte Ejecutivo de Proyectos'), 0, 1, 'C');

        $this->Ln(6);

        
        $this->SetFillColor(30, 41, 59);         
        $this->SetTextColor(148, 163, 184);      
        $this->SetFont('Arial', 'B', 9);

        $this->SetDrawColor(51, 65, 85);

        $this->Cell(12,  9, 'ID',          1, 0, 'C', true);
        $this->Cell(52,  9, 'CLIENTE',     1, 0, 'L', true);
        $this->Cell(62,  9, 'PROYECTO',    1, 0, 'L', true);
        $this->Cell(30,  9, 'F. INICIO',   1, 0, 'C', true);
        $this->Cell(34,  9, 'ESTADO',      1, 1, 'C', true);

        $this->SetTextColor(15, 23, 42);
    }

    function Footer() {
        $this->SetY(-14);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(148, 163, 184);

        $fecha = date('d/m/Y H:i');
        $this->Cell(95, 8, utf8_decode("Generado el: $fecha"), 0, 0, 'L');
        $this->Cell(95, 8, utf8_decode('Página ') . $this->PageNo() . '/{nb}', 0, 0, 'R');
    }
}


$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetFont('Arial', '', 9);

$lineas = 0;
$rowPar = true; 

foreach ($proyectos as $p) {
    
    if ($rowPar) {
        $pdf->SetFillColor(30, 41, 59);   
    } else {
        $pdf->SetFillColor(22, 33, 53);   
    }

    
    switch ($p['estado']) {
        case 'Finalizado':
            $estadoColor = [110, 231, 183]; 
            break;
        case 'En Desarrollo':
            $estadoColor = [147, 197, 253]; 
            break;
        default:
            $estadoColor = [251, 191, 36];  
            break;
    }

    $pdf->SetDrawColor(51, 65, 85);

    
    $pdf->SetTextColor(226, 232, 240);   
    $pdf->Cell(12,  9, $p['id'],                              1, 0, 'C', true);
    $pdf->Cell(52,  9, utf8_decode($p['cliente_nombre']),     1, 0, 'L', true);
    $pdf->Cell(62,  9, utf8_decode($p['nombre_proyecto']),    1, 0, 'L', true);
    $pdf->Cell(30,  9, $p['fecha_inicio'],                    1, 0, 'C', true);

    
    $pdf->SetTextColor($estadoColor[0], $estadoColor[1], $estadoColor[2]);
    $pdf->Cell(34,  9, utf8_decode(strtoupper($p['estado'])), 1, 1, 'C', true);

    $rowPar = !$rowPar;
    $lineas++;
}


$pdf->Ln(3);
$pdf->SetFillColor(6, 182, 212);          
$pdf->SetTextColor(15, 23, 42);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 8, utf8_decode("  Total de proyectos: $lineas"), 1, 1, 'L', true);

$pdf->Output('I', 'Reporte_TecnoSoluciones.pdf');
exit();