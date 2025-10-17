<?php
session_start(); 

require('fpdf.php');

class PDF extends FPDF
{
// Cabecera de p�gina
function Header()
{

    // Logo
    $this->Image('logo_pb.jpg',10,11,14);
    // Arial bold 15
    $this->SetFont('Arial','B',14);
    // Movernos a la derecha
    $this->Cell(15);

    // T�tulo
	$this->Cell(0,10,'Colegio Bioquimico de Catamarca',0,1,'L');
    $this->Cell(0,10,'Facturacion',0,0,'C');
    // Salto de l�nea
    $this->Ln(20);
	
    //$this->SetFillColor(200,220,255);

}

// Pie de p�gina
function Footer()
{
    // Posici�n: a 1,5 cm del final
	
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // N�mero de p�gina
    $this->Cell(0,10,utf8_decode('P�gina').$this->PageNo().'/{nb}',0,0,'C');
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

$conexion = mysqli_connect("66.97.39.131" , "siscf20" , "CNcolegiof2019");
$bd = mysqli_select_db ($conexion, "cofarma");

//$destinos1 = mysqli_query($conexion, "SELECT IDNroInscripcion, Nombre, Documento FROM legajomedico WHERE IDDepartamento ='2' ORDER BY Nombre");

$pdf = new PDF();
$pdf-> AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',6);
$pdf->RoundedRect(10, 10, 194, 29, 3.5, '');
$pdf->SetFillColor(192,192,192);



$codfarma=$_SESSION["var_sesion"];
$valor_sesion =$_SESSION["var_sesion"];
$destinos1 = mysqli_query($conexion, "SELECT CODFARMACIA, FARMACIA, password FROM PadronFarmacias WHERE CODFARMACIA ='$valor_sesion'");
while ($dest = mysqli_fetch_array($destinos1)) {
	$codigoFarma=$dest["CODFARMACIA"];
	$znombre=$dest["FARMACIA"];
	}

$zmes=$_SESSION["zpasomes"];
$zanio= $_SESSION["zpasoanio"];
$znroLiq=$_SESSION['zpasonroliq'];	

$destinos2 =mysqli_query("SET NAMES 'utf8'");
$destinos2 = mysqli_query($conexion, "SELECT DATE_FORMAT(NrosdeLiquidaciones.FechaLiquidacion, '%d/%m/%Y') AS fecha FROM NrosdeLiquidaciones 
 WHERE Mes_Liquidacion = '$zmes'
AND Ano_Liquidacion = '$zanio'
AND Nro_Liquidacion ='$znroLiq'");
while ($dest1 = mysqli_fetch_array($destinos2)) {
	$zFecha=$dest1["fecha"];
	}

	
$pdf->SetFont('Arial','B',10);	
$pdf->Cell(194,8,'Farmacia: ' .  $codigoFarma . " - " . $znombre . '  Periodo de Liquidacion: ' . $zmes . "/" . $zanio . " - Nro Liq: " . $znroLiq . " - Fecha Liq: " . $zFecha ,1,1,'L',1);

$zalto1=5;

    //$pdf->SetFillColor(0,0,0);
    //$pdf->SetTextColor(0,0,0); 
    //$pdf->SetDrawColor(0,0,0);
    $pdf->SetLineWidth(.1);
    $pdf->SetFont('Arial','B',6);   
	
   $pdf->Cell(5,$zalto1, 'Mes', 1 ,0, 'C',0);
   $pdf->Cell(8,$zalto1, 'A�o',1 ,0, 'C',0);
   $pdf->Cell(8,$zalto1, 'Nro',1 ,0, 'C',0);
   $pdf->Cell(40,$zalto1, 'OBRA SOCIAL',1 ,0, 'C',0);
   $pdf->Cell(5,$zalto1, 'Nro',1 ,0, 'C',0);
   $pdf->Cell(40,$zalto1, 'PLAN',1 ,0, 'C',0);
   $pdf->Cell(5,$zalto1, ' % ',1 ,0, 'C',0);
   $pdf->Cell(15,$zalto1, 'Tipo',1 ,0, 'C',0);
   $pdf->Cell(17,$zalto1, 'Total 100',1 ,0, 'C',0);
   $pdf->Cell(17,$zalto1, 'A Cargo OS',1 ,0, 'C',0);
   $pdf->Cell(17,$zalto1, 'Aporte',1 ,0, 'C',0);
   $pdf->Cell(17,$zalto1, 'Neto',1 ,1, 'C',0);   


$destinos1 =mysqli_query("SET NAMES 'utf8'");
$destinos1 = mysqli_query($conexion, "SELECT FacturacionesLiquidadasTotalesPorSocio.Mes_Facturacion, FacturacionesLiquidadasTotalesPorSocio.Ano_Facturacion,
	  FacturacionesLiquidadasTotalesPorSocio.IDObraSocial, PadronObrasSociales.OBRASOCIAL, FacturacionesLiquidadasTotalesPorSocio.IDPlanOS, 
	  PlanesObrasSociales.NOMBREPLAN, FacturacionesLiquidadasTotalesPorSocio.Porcentaje, FacturacionesLiquidadasTotalesPorSocio.Tipox, 
	  FacturacionesLiquidadasTotalesPorSocio.ImporteTotal100, FacturacionesLiquidadasTotalesPorSocio.ImporteACargoOS, 
	  FacturacionesLiquidadasTotalesPorSocio.ImporteAporte, FacturacionesLiquidadasTotalesPorSocio.ImporteNeto, FacturacionesLiquidadasTotalesPorSocio.CODFARMACIA
	  FROM FacturacionesLiquidadasTotalesPorSocio INNER JOIN
	  PadronObrasSociales ON FacturacionesLiquidadasTotalesPorSocio.IDObraSocial = PadronObrasSociales.IDObraSocial INNER JOIN
	  PlanesObrasSociales ON FacturacionesLiquidadasTotalesPorSocio.IDObraSocial = PlanesObrasSociales.IDObraSocial AND 
	  FacturacionesLiquidadasTotalesPorSocio.IDPlanOS = PlanesObrasSociales.IDPlanOS
	  WHERE (FacturacionesLiquidadasTotalesPorSocio.Mes_Liquidacion = '$zmes') AND (FacturacionesLiquidadasTotalesPorSocio.Ano_Liquidacion = '$zanio') AND
	  (FacturacionesLiquidadasTotalesPorSocio.Nro_Liquidacion = '$znroLiq') AND (FacturacionesLiquidadasTotalesPorSocio.CODFARMACIA ='$codfarma')");

while ($dest = mysqli_fetch_array($destinos1)) {
   $pdf->Cell(5,$zalto1, $dest['Mes_Facturacion'],1 ,0, 'L',0);
   $pdf->Cell(8,$zalto1, $dest['Ano_Facturacion'],1 ,0, 'L',0);
   $pdf->Cell(8,$zalto1, $dest['IDObraSocial'],1 ,0, 'L',0);
   $pdf->Cell(40,$zalto1, $dest['OBRASOCIAL'],1 ,0, 'L',0);
   $pdf->Cell(5,$zalto1, $dest['IDPlanOS'],1 ,0, 'L',0);
   $pdf->Cell(40,$zalto1, $dest['NOMBREPLAN'],1 ,0, 'L',0);
   $pdf->Cell(5,$zalto1, $dest['Porcentaje'],1 ,0, 'C',0);
   $pdf->Cell(15,$zalto1, $dest['Tipox'],1 ,0, 'L',0);
   $pdf->Cell(17,$zalto1, number_format($dest['ImporteTotal100'],2),1 ,0, 'R',0);
   $pdf->Cell(17,$zalto1, number_format($dest['ImporteACargoOS'],2),1 ,0, 'R',0);
   $pdf->Cell(17,$zalto1, number_format($dest['ImporteAporte'],2),1 ,0, 'R',0);
   $pdf->Cell(17,$zalto1, number_format($dest['ImporteNeto'],2),1 ,1, 'R',0);   
}
//$pdf->Cell(10,10,'Descuentos Aplicados',1,1,'L');
//$pdf->Ln(5);

$destinos2 = mysqli_query($conexion, "SELECT Sum(FacturacionesLiquidadasTotalesPorSocio.ImporteTotal100) AS SumaDeImporteTotal100, Sum(FacturacionesLiquidadasTotalesPorSocio.ImporteACargoOS) AS SumaDeImporteACargoOS, Sum(FacturacionesLiquidadasTotalesPorSocio.ImporteAporte) AS SumaDeImporteAporte, Sum(FacturacionesLiquidadasTotalesPorSocio.ImporteNeto) AS SumaDeImporteNeto
FROM FacturacionesLiquidadasTotalesPorSocio
GROUP BY FacturacionesLiquidadasTotalesPorSocio.Mes_Liquidacion, FacturacionesLiquidadasTotalesPorSocio.Ano_Liquidacion, FacturacionesLiquidadasTotalesPorSocio.Nro_Liquidacion, FacturacionesLiquidadasTotalesPorSocio.CODFARMACIA
HAVING FacturacionesLiquidadasTotalesPorSocio.Mes_Liquidacion='$zmes' AND FacturacionesLiquidadasTotalesPorSocio.Ano_Liquidacion='$zanio' AND  FacturacionesLiquidadasTotalesPorSocio.Nro_Liquidacion='$znroLiq' AND FacturacionesLiquidadasTotalesPorSocio.CODFARMACIA='$codfarma'");				
while ($dest = mysqli_fetch_array($destinos2)) {
$pdf->Cell(126,$zalto1,'Sub Totales',1,0,'R');
$pdf->Cell(17,$zalto1, number_format($dest["SumaDeImporteTotal100"],2),1 ,0, 'R',0); 								
$pdf->Cell(17,$zalto1, number_format($dest["SumaDeImporteACargoOS"],2),1 ,0, 'R',0);								
$pdf->Cell(17,$zalto1, number_format($dest["SumaDeImporteAporte"],2),1 ,0, 'R',0);												
$pdf->Cell(17,$zalto1, number_format($dest["SumaDeImporteNeto"],2),1 ,1, 'R',0); 																
}

//$pdf->Ln(5);

$pdf->Cell(194,$zalto1,'Concepto/s Descontado/s: ',1,1,'L');
$pdf->SetFillColor(192,192,192);
$pdf->Cell(11,$zalto1, 'Codigo',1 ,0, 'L',0);
$pdf->Cell(80,$zalto1, 'Descripcion',1 ,0, 'L',0);
$pdf->Cell(10,$zalto1, 'Cant.',1 ,0, 'L',0);								
$pdf->Cell(10,$zalto1, 'Nro',1 ,0, 'L',0);
$pdf->Cell(66,$zalto1, 'Obra Social',1 ,0, 'L',0);								
$pdf->Cell(17,$zalto1, 'Importe',1 ,1, 'R',0);

$destinos3 = mysqli_query($conexion, "SELECT DescuentosLiquidadosCobrados.IDCodigoDescuento, ArchivoConceptosDescuentosFijos.descripcion, DescuentosLiquidadosCobrados.NroCuota, DescuentosLiquidadosCobrados.IDObraSocial, DescuentosLiquidadosCobrados.OBRASOCIAL, DescuentosLiquidadosCobrados.Importe
FROM DescuentosLiquidadosCobrados INNER JOIN ArchivoConceptosDescuentosFijos ON DescuentosLiquidadosCobrados.IDCodigoDescuento = ArchivoConceptosDescuentosFijos.IDCodigoDescuento 
WHERE (DescuentosLiquidadosCobrados.Mes_Liquidacion = '$zmes') AND (DescuentosLiquidadosCobrados.Ano_Liquidacion = '$zanio') AND 
(DescuentosLiquidadosCobrados.Nro_Liquidacion = '$znroLiq') AND (DescuentosLiquidadosCobrados.CODFARMACIA ='$codfarma')");

while ($dest = mysqli_fetch_array($destinos3)) {
$pdf->Cell(11,$zalto1, $dest["IDCodigoDescuento"],1 ,0, 'L',0);
$pdf->Cell(80,$zalto1, $dest["descripcion"],1 ,0, 'L',0);
$pdf->Cell(10,$zalto1, $dest["NroCuota"],1 ,0, 'L',0);								
$pdf->Cell(10,$zalto1, $dest["IDObraSocial"],1 ,0, 'L',0);
$pdf->Cell(66,$zalto1, $dest["OBRASOCIAL"],1 ,0, 'L',0);								
$pdf->Cell(17,$zalto1, number_format($dest["Importe"],2),1 ,1, 'R',0);
}


$destinos4 = mysqli_query($conexion, "SELECT  Sum(DescuentosLiquidadosCobrados.Importe) as TotalDesc 
FROM  DescuentosLiquidadosCobrados 
WHERE (DescuentosLiquidadosCobrados.Mes_Liquidacion ='$zmes') AND (DescuentosLiquidadosCobrados.Ano_Liquidacion ='$zanio') AND (DescuentosLiquidadosCobrados.Nro_Liquidacion ='$znroLiq') AND (DescuentosLiquidadosCobrados.CODFARMACIA ='$codfarma')");
while ($dest = mysqli_fetch_array($destinos4)) {
$pdf->Cell(177,$zalto1,'Total Descuentos',1,0,'R');
$pdf->Cell(17,$zalto1, number_format($dest["TotalDesc"],2),1 ,1, 'R',0); 							
}

$destinos5 = mysqli_query($conexion, "SELECT  FacturacionesTotalesPorSocio.Total - DescuentosCobradosASocio.Importe AS Neto 
FROM FacturacionesTotalesPorSocio INNER JOIN DescuentosCobradosASocio ON FacturacionesTotalesPorSocio.Mes_Liquidacion = DescuentosCobradosASocio.Mes_Liquidacion AND FacturacionesTotalesPorSocio.Ano_Liquidacion = DescuentosCobradosASocio.Ano_Liquidacion AND FacturacionesTotalesPorSocio.Nro_Liquidacion = DescuentosCobradosASocio.Nro_Liquidacion AND FacturacionesTotalesPorSocio.CODFARMACIA = DescuentosCobradosASocio.CODFARMACIA 
WHERE (FacturacionesTotalesPorSocio.Mes_Liquidacion = '$zmes') AND (FacturacionesTotalesPorSocio.Ano_Liquidacion ='$zanio') AND (FacturacionesTotalesPorSocio.Nro_Liquidacion ='$znroLiq') AND (FacturacionesTotalesPorSocio.CODFARMACIA = '$codfarma')");

while ($dest = mysqli_fetch_array($destinos5)) {
$pdf->Cell(177,$zalto1,'Total a Cobrar',1,0,'R');
$pdf->Cell(17,$zalto1, number_format($dest["Neto"],2),1 ,1, 'R',0); 							
}

$pdf->Output();

?>



