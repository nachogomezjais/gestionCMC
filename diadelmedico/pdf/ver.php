<?php

require('fpdf.php');

$saludo = $_POST['saludo'];

//$saludo ='Hola Mundo Nuevo';

$pdf = new FPDF('P', 'mm', 'Letter');
$pdf->AddFont('Courier', '');
$pdf->AddPage();
$pdf->SetFont('Courier', '', 11);
$pdf->Cell(50,10,$saludo);
//$pdf->Output();
$pdf->Output('ver.pdf','I');

//$pdf->Output('ver.pdf','I'); //envía el fichero al navegador con la opción de guardar como
//$pdf->Output('ver.pdf','D'); //envía el documento al navegador preparado para la descarga
//$pdf->Output('ver.pdf','F'); //guarda el fichero en un archivo local
//$pdf->Output('ver.pdf','S'); //devuelve el documento como una cadena