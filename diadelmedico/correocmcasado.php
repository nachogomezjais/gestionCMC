<?php
require('pdf/fpdf.php');
require_once('phpqrcode/qrlib.php');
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

$znrosocio =$_POST["zIDNroInscripcion"];
$email=$_POST["zEmail"];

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
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetLeftMargin(15);

$pdf->Image('tarjeta.jpeg' , 10 ,45, 190 , 190,'', '');

//-----Consulta sobre la Vista ResumenFactu-------------------    

//$znrosocio=234;

$sql = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetasasado WHERE IDNroInscripcion='$znrosocio'";
// $sql = "SELECT id, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas";


$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();

foreach($result as $row){
    $zidTarjeta=$row['id'];
	$zNroTarjeta='Nro de Tarjeta: ' .$row['id'] ;
	$zNombre='Nombre: '. $row['Nombre'] ;
	$zDNI=$row['DNI'];	
	$zMP=$row['MatriculaProvincial'];
    $zcantAcomp ='Cantidad Acomp.: '.$row['cantAcomp'];

	//QRcode::png("Nro Tarjeta: ".$row['id']. "  Dr/a: " .$row['Nombre']. "  DNI: ". $row['DNI']. "  M.P. : ". $row['MatriculaProvincial'] , 'test.png');
    QRcode::png("http://www.cirmedcat.org.ar/admincmc/reservasasado.php?mp=". $row['DNI'] , 'test.png');
    $nombre=$row['Nombre'];
    $znroterjeta="Tarjeta nro: ".$row['id'];
    $znrotarjetasocio="TarjetaAsado".$row['id'].$row['IDNroInscripcion'].".pdf";	
}   

$pdf->Ln(80);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('','B',20);
//$pdf->SetTextColor(255,35,1);
//$pdf->Cell(120,10, $zNroTarjeta,0 ,0, 'R',0);	
$pdf->Text(86,100 , $zNroTarjeta);
$pdf->Ln(10);
//$pdf->SetTextColor(255,255,255);
$pdf->SetFont('','B',16);
//$pdf->SetTextColor(255,35,1);
//$pdf->Cell(110,10, $zNombre,0 ,0, 'C',0);	

$pdf->Text(66,110 , $zNombre);

$pdf->Ln(10);
//$pdf->SetTextColor(0,0,0);
$pdf->SetFont('','B',16);
//$pdf->SetTextColor(255,35,1);
//$pdf->Cell(100,10, $zcantAcomp,0 ,0, 'R',0);
$pdf->Text(86,120 , $zcantAcomp);    	
$pdf->Ln(1);
$pdf->Ln(1);


/* $pdf->Ln(120);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('','B',16);
$pdf->Cell(50,10, $zNroTarjeta,0 ,0, 'R',0);	
$pdf->Ln(10);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('','B',16);
$pdf->Cell(102,10, $zNombre,0 ,0, 'R',0);
$pdf->Ln(10);
$pdf->SetTextColor(255,255,255);
$pdf->SetFont('','B',16);
$pdf->SetTextColor(255,35,1);
$pdf->Cell(50,10, $zcantAcomp,0 ,0, 'R',0);	
$pdf->Ln(1);
$pdf->Ln(1); */

    // $sqlAcomp = "SELECT nrotarjeta, NombreAcomp FROM ventastarjetasasado WHERE nrotarjeta='$zidTarjeta'";
    // $queryAcomp = $connect -> prepare($sqlAcomp); 
    // $queryAcomp -> execute(); 
    // $resultAcomp=$queryAcomp->fetchAll();
    // if ($queryAcomp->rowCount() > 0){
        
    //     $zcantAcomp = $queryAcomp->rowCount();
    //     $zcantAcomp ='Cantidad Acomp.: '.$zcantAcomp;
    //     $pdf->SetTextColor(255,255,255);
    //     $pdf->SetFont('','B',16);
    //     $pdf->SetTextColor(255,35,1);
    //     $pdf->Cell(50,10, $zcantAcomp,0 ,0, 'R',0);	
    //     $pdf->Ln(1);
    //     foreach($resultAcomp as $rowAcomp){
    //         $pdf->SetFont('','B',12);
    //         $pdf->SetTextColor(255,35,1);
    //         $pdf->Cell(30, 20,$rowAcomp['NombreAcomp'],0,0,'C',0);
    //         $pdf->Ln(4);
    //     }       
    // }

    //$pdf->Image('test.png', 70, 190, 30 , 30, '', '');
    
    $pdf->Image('test.png', 150, 200, 30 , 30, '', 'C');

    $sql1="SELECT Nombre, codigoreserva 
    FROM ventastarjetasasado 
    WHERE IDNroInscripcion='$znrosocio'";	
   
    $resultado = $connect ->prepare($sql1);
    $resultado->execute();
    $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
   
    foreach($data as $row){
       $codigores = $row['codigoreserva'];
    }


//$pdf->Output('http://localhost/diadelmedico/pdf/Tarjeta.pdf','I'); //envía el fichero al navegador con la opción de guardar como
//$pdf->Output('Tarjeta.pdf','D'); //envía el documento al navegador preparado para la descarga
$pdf->Output($znrotarjetasocio,'F'); //guarda el fichero en un archivo local
//$pdf->Output('Tarjeta.pdf','S'); //devuelve el documento como una cadena



require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;


//$email="dardo_omar_reinoso@yahoo.com.ar";

$asunto='para informar';
$mensaje=$znroterjeta.' - a Nombre de: '.$nombre;

$subject = 'Tarjeta Asado día del Médico - Circulo Medico de Catamarca';

$body = <<<HTML
    <h2>Contacto desde la web</h2>
    <h2><p style="color:#122ee3">Estimado dr/dra: $nombre</p></h2> 
    <p> A continuación le adjuntamos archivo PDF con su Tarjeta para el asado día del Médico a llevarse a cabo el día Domingo 01/12/2024, a hora 12:00 hs, en Club Médico la Carrera. Lo esperamos...! </p> 
    <h2> $mensaje</h2><br>
    <h2>A continuación le enviamos su código para cancelar la reserva.</h2> 
    <h2> $codigores</h2><br>
	<h2><p style="color:#FF0000"> - Con este código ud. podrá: </p></h2> 
	<h2><p style="color:#FF0000"> - Cancelar la reserva de la tarjeta si lo desea y volver a hacer una nueva</p></h2>    
	<!-- <img src='http://www.cirmedcat.org.ar/tarjeta.jpeg'/>  -->
	<!-- <h2><p style="color:#FF0000"> - Con este código ud. podrá: </p></h2> 
	<h2><p style="color:#FF0000"> - Cancelar la reserva si lo desea y volver a hacer una nueva</p></h2> -->    
HTML;

//$email="dardo_omar_reinoso@yahoo.com.ar";
//$nombre="dardo";

$mailer = new PHPMailer();

$mailer->isSMTP();
$mailer->SMTPAuth = true;
$mailer->SMTPSecure = 'ssl';
$mailer->Host = 'smtp.gmail.com';
$mailer->Port = 465;
$mailer->CharSet = 'UTF-8';
$mailer->Username = 'computoscmcat@gmail.com';
$mailer->Password = 'wogthozxhqalosqo';
$mailer->setFrom($email, 'Circulo Médico de Catamarca');
$mailer->addAddress($email, $nombre);
$mailer->SMTPKeepAlive = true;  
$mailer->Mailer = "smtp"; 
$mailer->Subject = $subject; 

$mailer->msgHTML($body); 

$mailer->AltBody = strip_tags($body); 
$mailer->CharSet = 'UTF-8';    


//$adjunto="http://localhost/diadelmedico/";
//$adjunto="http://www.cirmedcat.org.ar/tarjetas/";
//$znrotarjetasocio="TarjetaN.pdf";
//$mailer->AddStringAttachment($adjunto,$znrotarjetasocio,"base64","application/pdf"); 

$mailer->AddAttachment($znrotarjetasocio);

$rta = $mailer->send( );   

echo "<script>alert('correo enviado exitosamente')</script>";

?>
   