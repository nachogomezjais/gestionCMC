<?php

//Mostramos la conexion para realizar la actualizacion
//Usaremos PDO para conectar PHP con MySQL

/*$connect = new PDO("mysql:host=localhost;dbname=php_consultapdo", "root", "");*/
	
$servidor = "66.97.34.80";
$usuario = "siscmc18";
$password = "CNcirculo2018";
$basedato="cmc";
 
try {
	$connect = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);      
	$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//echo "Conexión realizada Satisfactoriamente";
  }

catch(PDOException $e)
  {
  echo "La conexión ha fallado: " . $e->getMessage();
  }


?>