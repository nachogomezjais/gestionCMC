<?php

include('config.php');

		// $sql1="SELECT nombre, codigoreserva 
		// 		FROM Reservas 
		// 		WHERE dni='".$_POST["dni"]."'";	
				
		// $resultado = $connect ->prepare($sql1);
		// $resultado->execute();
		// $data=$resultado->fetchAll(PDO::FETCH_ASSOC);

		// foreach($data as $row){
		// 	$codigores = $row['codigoreserva'];
		// }

require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

$znrosocio =$_POST["IDNroInscripcion"];

/* echo $destinatario; */
$nombre = strtoupper($_POST['znombres']);
/* echo $nombre; */
//$apellido = $_POST['nombre']; 
/*  echo $apellido;  */
  $email= $_POST['zEmail'];
/*  echo $email; */
// $telefono = $_POST['telefono'];
/* echo $telefono; */
$zimporte = $_POST['zimporte'];
/* echo $mensaje;   */ 


$sql = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas WHERE IDNroInscripcion='$znrosocio'";
// $sql = "SELECT id, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas";


$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();

foreach($result as $row){

	$zNroTarjeta='Nro de Tarjeta: ' .$row['id'] ;
	$zNombre='Nombre: '. $row['Nombre'] ;
	$zDNI=$row['DNI'];	
	$zMP=$row['MatriculaProvincial'];
	


	//QRcode::png("Nro Tarjeta: ".$row['id']. "  Dr/a: " .$row['Nombre']. "  DNI: ". $row['DNI']. "  M.P. : ". $row['MatriculaProvincial'] , 'test.png');
    
    $znrotarjetasocio="Tarjeta".$row['id'].$row['IDNroInscripcion'].".pdf";	
}   


$email="dardo_omar_reinoso@yahoo.com.ar";

$asunto='para informar';
$mensaje='- Tarjeta a Nombre de: '.$nombre;

$subject = 'Tarjeta Cena Circulo Medico de Catamarca';

$body = <<<HTML
    <h2>Contacto desde la web</h2>
    <h2> <p style="color:#122ee3">Estimado dr/dra: $nombre</p></h2> 
    <h2>A continuación le enviamos su Tarjeta para la cena</h2> 
    <h2> $mensaje</h2><br>
	<!-- <img src='http://www.cirmedcat.org.ar/tarjeta.jpeg'/> -->
	<img src='http://www.cirmedcat.org.ar/tarjeta.jpeg'/> 
	<img src='http://www.cirmedcat.org.ar/test.jpeg'/>
	<!-- <h2><p style="color:#FF0000"> - Con este código ud. podrá: </p></h2> 
	<h2><p style="color:#FF0000"> - Cancelar la reserva si lo desea y volver a hacer una nueva</p></h2> -->
HTML;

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


//$adjunto="http://localhost/diadelmedico/pdf/";
//$mailer->AddStringAttachment($adjunto,$znrotarjetasocio,"base64","application/pdf"); 

$rta = $mailer->send( );   

echo "<script>alert('correo enviado exitosamente')</script>";

 
?>
   