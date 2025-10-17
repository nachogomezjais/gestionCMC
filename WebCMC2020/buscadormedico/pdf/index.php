<?php
session_start(); 

require('fpdf.php');
require_once('phpqrcode/qrlib.php');
class PDF extends FPDF
{
// Cabecera de página
function Header()
{

    // Logo
    //$this->Image('logo_pb.jpg',10,10,180);
	
	$this->Image('logo_pb.jpg',10,10,180,0,'','http://colegiomedicocat.com.ar/med/');
	
    // Arial bold 15
    $this->SetFont('Arial','B',14);
    // Movernos a la derecha
    $this->Cell(15);

    // Título
	//$this->Cell(0,10,'COLEGIO DE MÉDICOS DE CATAMARCA',0,1,'L');
    //$this->Cell(0,10,'CONSTANCIA de Acreditación de Matrícula Profesional',0,0,'C');
    // Salto de línea
    $this->Ln(20);
	
    //$this->SetFillColor(200,220,255);

}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
	//$this->Ln(150);
	//$this->SetY(50);
    //$this->Image('logo_pbpie.jpg',10,10,100);	
    //$this->SetY(-15);
    // Arial italic 8
    //$this->SetFont('Arial','I',8);
    // Número de página
    //$this->Cell(0,10,utf8_decode('Página').$this->PageNo().'/{nb}',0,0,'C');

}

function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k ));
        $xc = $x+$w-$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l', $xc*$k,($hp-$y)*$k ));

        $this->_Arc($xc + $r*$MyArc, $yc - $r, $xc + $r, $yc - $r*$MyArc, $xc + $r, $yc);
        $xc = $x+$w-$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        $this->_Arc($xc + $r, $yc + $r*$MyArc, $xc + $r*$MyArc, $yc + $r, $xc, $yc + $r);
        $xc = $x+$r ;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($y+$h))*$k));
        $this->_Arc($xc - $r*$MyArc, $yc + $r, $xc - $r, $yc + $r*$MyArc, $xc - $r, $yc);
        $xc = $x+$r ;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',($x)*$k,($hp-$yc)*$k ));
        $this->_Arc($xc - $r, $yc - $r*$MyArc, $xc - $r*$MyArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
    }
}

$conexion = mysqli_connect("66.97.34.80" , "siscmc18" , "CNcirculo2018");
$bd = mysqli_select_db ($conexion, "cmc");

$pdf = new PDF();
$pdf-> AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',6);
$pdf->RoundedRect(10, 10, 194, 55, 3.5, '');
$pdf->SetFillColor(192,192,192);

$codfarma=$_SESSION["var_sesion"];
$valor_sesion =$_SESSION["var_sesion"];

//$pdf->SetFillColor(0,0,0);
//$pdf->SetTextColor(0,0,0); 
//$pdf->SetDrawColor(0,0,0);
//$pdf->SetLineWidth(.1);
$pdf->SetFont('Arial','B',10);   

$busqueda=$_GET['mp'];
//$busqueda=1661;
$destinos1 = mysqli_query($conexion, "SELECT MatriculaProvincial, Nombre, Documento FROM legajosmedicoscolegio WHERE MatriculaProvincial = '" .$busqueda. "'");
//$pdf->Cell(10,130, 'Nombre',0 ,0, 'C',0);
//$pdf->Cell(20,140, 'MP', 0 ,0, 'C',0);  
while ($dest = mysqli_fetch_array($destinos1)) {
	$pdf->Ln(40);
	$pdf->Cell(175,10, 'San Fernando del Valle de Catamarca,' . date('d/m/Y') ,0,2, 'R',0);
	$pdf->Cell(10,10, 'Por la presente se deja CONSTANCIA de Acreditación de Matrícula Profesional de Médico:',0,2, 'L',0);
	$pdf->Cell(10,10, 'Nombre: ' . $dest['Nombre'] . ', DNI: ' . $dest['Documento'],0,2, 'L',0);
	$pdf->Cell(10,10, 'MPP Nº: ' . $dest['MatriculaProvincial']. '; quien se encuentra colegiado en esta Institución.',0,2, 'L',0);
	$pdf->Cell(10,10, 'La misma tiene validez con la acreditación de DNI y por el lapso de 30 días a partir de la fecha.',0,2, 'L',0); 
    $pdf->SetFont('Arial','B',8);  
	QRcode::png('Nombre: ' . $dest['Nombre'] . ' DNI: ' . $dest['Documento'], "test.png");
	$pdf->Image('test.png',80,120,30,30, 'png');	
}

 // Logo
$pdf->Image('logo_pbpie.jpg',10,150,170,0,'','http://colegiomedicocat.com.ar/med/');
//$pdf->Ln(5);

$pdf->Output();
?>



