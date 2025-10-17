<?php

require_once("conexion.php");

//SELECT * FROM Saldosenrojo


$sql="SELECT IDNroInscripcion, MatriculaProvincial, Nombre, DiasEnMora, EstadoRojo, FechaBaseEstadoRojo, CelularParticular, EMail, Documento, CalleParticular, 
NroCasaParticular, TelefonoParticular, Localidad, Departamento, FechaInscripcion, AntigCMC, Descripcion, Importe, PlandePago, FechaPlandePago, DetallePlandePago
FROM Saldosenrojo
ORDER BY Nombre, Importe";

$query = $conexion -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll();
foreach($result as $row) {

    if(!empty($row['FechaBaseEstadoRojo'])){
        $zFecha = date("d/m/Y", strtotime($row['FechaBaseEstadoRojo']));

    }else{
        $zFecha ='';
    }  

    if(!empty($row['FechaInscripcion'])){
        $zFecha1 = date("d/m/Y", strtotime($row['FechaInscripcion']));

    }else{
        $zFecha1 ='';
    }  

    if(!empty($row['FechaPlandePago'])){
        $zFecha2 = date("d/m/Y", strtotime($row['FechaPlandePago']));

    }else{
        $zFecha2 ='';
    }  


    $data[] = array(
        "Nombre"=>$row['Nombre'],
        "IDNroInscripcion"=>$row['IDNroInscripcion'],
        "MatriculaProvincial"=>$row['MatriculaProvincial'],
        "Descripcion"=>$row['Descripcion'],
        "Importe"=>$row['Importe'],
        "DiasEnMora"=>$row['DiasEnMora'],
        "FechaBaseEstadoRojo"=>$zFecha,        
        "CelularParticular"=>$row['CelularParticular'],
        "EMail"=>$row['EMail'],        
        "Departamento"=>$row['Departamento'],
        "FechaInscripcion"=>$zFecha1,
        "AntigCMC"=>$row['AntigCMC'],
        "PlandePago"=>$row['PlandePago'],
        "FechaPlandePago"=>$zFecha2,
        "DetallePlandePago"=>$row['DetallePlandePago'],

        );
         unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
}
echo json_encode($data); 

?>
