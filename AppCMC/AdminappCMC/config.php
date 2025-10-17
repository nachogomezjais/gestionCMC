<?php

$servidor = "66.97.34.80";
$usuario = "siscmc18";
$password = "CNcirculo2018";
$basedato="cmc";

//$usuario = "auto_gestioncmc";
//$password = "Cmc_2019_12";
//$basedato="auto_gestioncmc"; 

/* $servidor = "localhost";
$usuario = "um000356";
$password = "nirutaKA45";
$basedato="um000356_sindi"; */
 
 try {
	$connect = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);      
	$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//  echo "Conexi?n realizada Satisfactoriamente";
	$connect->exec("set names utf8mb4");
}
catch(PDOException $e)
{
echo "La conexi?n ha fallado: " . $e->getMessage();
}	
?>
