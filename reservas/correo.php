<?php

   /*  echo "llego"; */


require 'phpmailer/PHPMailer.php';
require 'phpmailer/Exception.php';
require 'phpmailer/SMTP.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;



//$destinatario= 'dardo.reinoso@gmail.com';
        
/* echo $destinatario; */
$nombre = $_POST['nombre'];
/* echo $nombre; */
$apellido = $_POST['apellido']; 
/*  echo $apellido;  */
  $email= $_POST['email'];
/*  echo $email; */
 $telefono = $_POST['telefono'];
/* echo $telefono; */
$mensaje = $_POST['mensaje'];
/* echo $mensaje;   */ 

$asunto='para informar';

//$destinatario= 'dardo.reinoso@gmail.com';

$body = <<<HTML
    <h1>Contacto desde la web</h1>
    <p>De: $nombre $apellido / $email</p>
    <h2>Mensaje</h2>
    $mensaje
HTML;


     
$mailer = new PHPMailer();

$mailer->isSMTP();
$mailer->Host = 'smtp.gmail.com';
$mailer->SMTPAuth = true;
$mailer->Username = 'computoscmcat@gmail.com';
$mailer->Password = 'wogthozxhqalosqo';
$mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
$mailer->Port = 465;
$mailer->setFrom($email, 'Circulo Médico de Catamarca');
$mailer->addAddress($email, $nombre);

 $mailer->msgHTML($body); 
/* $mailer->msgHTML($mensaje); */
 $mailer->AltBody = strip_tags($body); 
$mailer->CharSet = 'UTF-8';    
       
$rta = $mailer->send( );   

/* var_dump($rta); */
 
/* header("Location: index.html" ); */
      
     /*  $header = "Enviado desde la página...."; 
     $header.= "X-Mailer: PHP/". PHP_VERSION ;
    $mensajeCompleto = $mensaje . "\nAtentamente: " . $nombre;

     $enviado=mail($destinatario, $asunto, $mensajeCompleto, $header);

     var_dump($enviado); */

    /*  if($enviado){
        echo "bien";
     }else{
        echo "mal";
     }  ;  */


    echo "<script>alert('correo enviado exitosamente')</script>";
   // echo "<script> setTimeout(\"http://www.cirmedcat.org.ar/reservas'\",1000) </script>";  
 
?>
   