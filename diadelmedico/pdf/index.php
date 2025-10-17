<?php
header('Content-Type: text/html; charset=UTF-8');

require('fpdf.php');
require_once('../phpqrcode/qrlib.php');
include("config.php");   

// $zmes = (isset($_POST["zmes"])) ? $_POST["zmes"] : '';
// $zanio = (isset($_POST["zanio"])) ? $_POST["zanio"] : '';
// $znroos = (isset($_POST["znroos"])) ? $_POST["znroos"] : '';

// $zperiodo =  $_POST["datepicker"];
// $znroos =  $_POST["ObrasSociales"];
// $zcodigo =  substr($znroos,0,3);

 // $zmes=substr($zperiodo,6,2);
 // $zanio=substr($zperiodo,0,4);

// $zcodigo = (isset($_POST["IDNroInscripcion"])) ? $_POST["IDNroInscripcion"] : '';

$znrosocio =$_POST["IDNroInscripcion"];


class PDF extends FPDF
{
// Cabecera de página
function Header()
{
    // Logo
    //$this->Image('logoBase1.png',15,12,18);
    // Arial bold 15
    $this->SetFont('Arial','B',15);
    // Movernos a la derecha
    $this->Cell(15);
    // Título
	//$this->Cell(0,10,'Tarjeta cena dia del medico',0,1,'C');
    $this->SetFont('Times','',12);
    // Salto de línea
    $this->Ln(5);
    //$this->RoundedRect(10, 10, 194, 29, 3.5, '');
	
}

// Pie de página
function Footer()
{
    // Posición: a 1,5 cm del final
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Número de página
   // $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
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

// Creación del objeto de la clase heredada
$pdf = new PDF();
//$pdf = new FPDF('P','mm','A4');
$pdf->AliasNbPages('A4');
$pdf->AddPage();
//$pdf->SetLeftMargin(5);

//$pdf->Image('tarjetacena.jpg' , 10 ,45, 190 , 190,'', '');
$pdf->Image('tarjetacena.jpg' , '' ,'', '' ,0 ,0, '');

//-----Consulta sobre la Vista ResumenFactu-------------------    

//$znrosocio=234;

$sql = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas WHERE IDNroInscripcion='$znrosocio'";
// $sql = "SELECT id, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas";


$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();


if ($query->rowCount() > 0){
    $data = 1;
    foreach($result as $row){

        $zidTarjeta=$row['id'];

        $zNroTarjeta='Tarjeta nro: ' .$row['id'] ;
        $zNombre= $row['Nombre'];
        $zDNI=$row['DNI'];	
        $zMP=$row['MatriculaProvincial'];
        
    
        

        //QRcode::png("Nro Tarjeta: ".$row['id']. "  Dr/a: " .$row['Nombre']. "  DNI: ". $row['DNI']. "  M.P. : ". $row['MatriculaProvincial'] , 'test.png');
        QRcode::png("http://www.cirmedcat.org.ar/admincmc/reservas.php?mp=". $row['DNI'] , 'test.png');
        


        

        $znrotarjetasocio="TarjetaCena".$row['id'].$row['IDNroInscripcion'].".pdf";	
    }   
    
    $pdf->Ln(70);
    $pdf->SetTextColor(255,255,255);
    $pdf->SetFont('','B',20);
    //$pdf->SetTextColor(255,35,1);
    //$pdf->Cell(100,6, $zNroTarjeta,0 ,0, 'R',0);	
    $pdf->Text(86, 60, $zNroTarjeta);
    //$pdf->Ln(10);
    //$pdf->SetTextColor(255,255,255);
    $pdf->SetFont('','B',16);
    //$pdf->SetTextColor(255,35,1);
    //$pdf->Cell(66,7, $zNombre,0 ,0, 'R',0);	
    $pdf->Text(66,69 , $zNombre);
    //$pdf->Ln(10);
    //$pdf->SetTextColor(255,255,255);
    //$pdf->SetFont('','B',16);
    //$pdf->SetTextColor(255,35,1);
   // $pdf->Cell(86,9, $zcantAcomp,0 ,0, 'R',0);	
    //$pdf->Text(85,110 , $zcantAcomp);
    //$pdf->Ln(1);
    //$pdf->Ln(1);

    $sqlAcomp = "SELECT nrotarjeta, NombreAcomp FROM ventastarjetasdetalle WHERE nrotarjeta='$zidTarjeta'";
    $queryAcomp = $connect -> prepare($sqlAcomp); 
    $queryAcomp -> execute(); 
    $resultAcomp=$queryAcomp->fetchAll();
    if ($queryAcomp->rowCount() > 0){
        
        $zcantAcomp = $queryAcomp->rowCount();
        $zcantAcomp ='Acompañantes.: '.$zcantAcomp;
        $pdf->SetTextColor(255,255,255);
        $pdf->SetFont('','B',12);
        //$pdf->SetTextColor(255,35,1);
       // $pdf->Cell(61,10, $zcantAcomp,0 ,0, 'R',0);	
        $pdf->Text(65,78 , utf8_decode($zcantAcomp));
        //$pdf->Ln(4);
        foreach($resultAcomp as $rowAcomp){
            //$pdf->SetFont('','B',12);
            //$pdf->SetTextColor(255,35,1);
            $pdf->Cell(200, 0, $rowAcomp['NombreAcomp'],0,0,'C',0);
            $pdf->Ln(4);
        }       
    }

    $pdf->Image('test.png', 145, 135, 30 , 30, '', '');

    //$pdf->Output('http://localhost/diadelmedico/pdf/Tarjeta.pdf','I'); //envía el fichero al navegador con la opción de guardar como
    //$pdf->Output('Tarjeta.pdf','D'); //envía el documento al navegador preparado para la descarga
    //$pdf->Output($znrotarjetasocio,'F'); //guarda el fichero en un archivo local
    //$pdf->Output('Tarjeta.pdf','S'); //devuelve el documento como una cadena
    
    $pdf->Output($znrotarjetasocio,'I'); //envía el fichero al navegador con la opción de guardar como    
    
}else{
    $data = 0;
    echo "<script>alert('No tiene Tarjeta Comprada')</script>";
    echo "<script>window.close();</script>"; //Cerrar ventana
}
?>
