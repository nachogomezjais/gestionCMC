<?php

require_once("conexion.php");

//SELECT * FROM Saldosenrojo

$data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta
$sql="SELECT Año, Mes, Cuenta, Left(NombreCta,25) as NombreCta , SubCuenta, Imputacion, Tipo, NombreSubCta, Total FROM ResumenWebArMovimi";

$query = $conexion -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();
foreach($result as $row) {


    $data[] = array(
        "Periodo"=>$row['Mes']."/".$row['Año'],
        "NombreSubCta"=>$row['NombreSubCta'],
        "Total"=>$row['Total'],
        "NombreCta"=>$row['NombreCta'],
        "Tipo"=>$row['Tipo'],
        );
         unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
}
echo json_encode($data); 

?>
