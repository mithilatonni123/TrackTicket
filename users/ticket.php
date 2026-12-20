<?php
// Generate ticket PDF using FPDF
require('fpdf/fpdf.php');

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'OTTMS Ticket',0,1,'C');
$pdf->Output('D','ticket.pdf');
?>