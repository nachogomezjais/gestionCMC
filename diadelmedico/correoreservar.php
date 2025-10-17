<?php

include('config.php');
				
		$sql1="SELECT nombre, codigoreserva 
				FROM Reservas 
				WHERE dni='".$_POST["dni"]."'";	
				
		$resultado = $connect ->prepare($sql1);
		$resultado->execute();
		$data=$resultado->fetchAll(PDO::FETCH_ASSOC);

		foreach($data as $row){
			$codigores = $row['codigoreserva'];
		}

require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
        
/* echo $destinatario; */
$nombre = strtoupper($_POST['nombre']);
/* echo $nombre; */
//$apellido = $_POST['nombre']; 
/*  echo $apellido;  */
  $email= $_POST['mail'];
/*  echo $email; */
// $telefono = $_POST['telefono'];
/* echo $telefono; */
$nromesa = $_POST['nromesa'];
/* echo $mensaje;   */ 



$asunto='para informar';
$mensaje='Nro Mesa reservada : '.$nromesa.' - Código de Reserva: '.$codigores;

$subject = 'Reserva Cena Circulo Medico de Catamarca';

$body = <<<HTML
    <h2>Contacto desde la web</h2>
    <h2> <p style="color:#122ee3">Estimado dr/dra: $nombre</p></h2> 
    <h2>A continuación le enviamos su código de Reserva</h2> 
    <h2> $mensaje</h2><br>
	<h2><p style="color:#FF0000"> - Con este código ud. podrá: </p></h2> 
	<h2><p style="color:#FF0000"> - Cancelar la reserva si lo desea y volver a hacer una nueva</p></h2>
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
       
$rta = $mailer->send( );   

echo "<script>alert('correo enviado exitosamente')</script>";

 
?>
   