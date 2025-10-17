<?php

include("config.php");  
	
$idnrosoc=$_POST["id"];

//$idnrosoc=411;

$sql1="SELECT IDNroInscripcion, Nombre, EMail
FROM LegajoMedico 
WHERE IDNroInscripcion='$idnrosoc'";

$resultado = $connect ->prepare($sql1);
$resultado->execute();
$data=$resultado->fetchAll(PDO::FETCH_ASSOC);

foreach($data as $row){
	$znombre= $row['Nombre'];
	$zemail = $row['EMail'];
}

echo $znombre;
echo $zemail;

require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
        
/* echo $destinatario; */
$nombre = strtoupper($znombre);
/* echo $nombre; */
//$apellido = $_POST['nombre']; 
/*  echo $apellido;  */

echo '<br>';

  $email= $zemail;
  $email='computoscmcat@gmail.com';  

  echo '<br>';

  echo $email;
/*  echo $email; */
// $telefono = $_POST['telefono'];
/* echo $telefono; */
/* echo $mensaje;   */ 



$asunto='Actualización de Datos Legajo Médico';
$mensaje='Muchas gracias por actualizar los datos';

$subject = 'Actualización de Datos - Circulo Medico de Catamarca';

$body = <<<HTML
    <h2>Contacto desde la web</h2>
    <h2> <p style="color:#122ee3">Estimado dr/dra: $nombre</p></h2> 
    <h2>Actualización de Datos Legajo Médico</h2> 
    <h2> $mensaje</h2><br>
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
   