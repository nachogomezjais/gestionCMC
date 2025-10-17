<?php

require_once("conexion.php");

$zfechadesde=$_POST["zfechadesde"];
$zfechahasta=$_POST["zfechahasta"];

$data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta


$sql="SELECT Descripcion, datediff(end, start) as diasocupados, Nombre , Codigo FROM events 
WHERE LEFT(Descripcion,4)='DPTO' AND start >= '$zfechadesde' AND end <= '$zfechahasta' 
order by Codigo";

$query = $conexion -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();
foreach($result as $row) {


    $data[] = array(
        "Descripcion"=>$row['Descripcion'],
        "diasocupados"=>$row['diasocupados'],
        "Nombre"=>$row['Nombre'],
        "Codigo"=>$row['Codigo'],
        );
         unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
}
echo json_encode($data); 

?>
