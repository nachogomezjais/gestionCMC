<?php
$servidor = "66.97.34.80";
//$usuario = "siscmc18";
//$password = "CNcirculo2018";
//$basedato="cmc"; 

$usuario = "auto_gestioncmc";
$password = "Cmc_2019_12";
$basedato="auto_gestioncmc"; 

/* $servidor = "localhost";
$usuario = "um000356";
$password = "nirutaKA45";
$basedato="um000356_sindi"; */
 
 try {
	$conexion1 = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);      
	$conexion1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//echo "Conexi?n realizada Satisfactoriamente";
	$conexion1->exec("set names utf8mb4");
}
catch(PDOException $e)
{
echo "La conexi?n ha fallado: " . $e->getMessage();
}
//require_once("conexion.php");
$zmes=$_POST["zmes"];
$zanio=$_POST["zanio"];
$opcion=$_POST["opcion"];
$opcion=1;
$data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta

if ($opcion==1){

$sql="SELECT Cod_Descu, Descuento, Sum(Importe) as Importe , Mes_Liqui, Anio_Liqui
FROM liquidacion_descuentos 
GROUP BY Mes_Liqui, Anio_Liqui, Cod_Descu, Descuento 
HAVING Mes_Liqui= '$zmes' AND Anio_Liqui = '$zanio' ORDER BY Importe Desc";

$query = $conexion1 -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();
foreach($result as $row) {

    $data[] = array(
        "Cod_Descu"=>$row['Cod_Descu'],
        "Descuento"=>$row['Descuento'],
        "Importe"=>$row['Importe'],
        "Mes_Liqui"=>$row['Mes_Liqui'],
        "Anio_Liqui"=>$row['Anio_Liqui'],
        );
         unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
}
echo json_encode($data); 
}
?>