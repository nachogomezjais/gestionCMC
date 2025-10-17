<?php

//include_once '../bd/conexion.php';
//$objeto = new Conexion();
//$conexion = $objeto->Conectar();

include("config.php");  


// Recepción de los datos enviados mediante POST desde el JS   

$IdItemCuenta = (isset($_POST['IdItemCuenta'])) ? $_POST['IdItemCuenta'] : '';
$Nombre = (isset($_POST['Nombre'])) ? $_POST['Nombre'] : '';
$Detalle = (isset($_POST['Detalle'])) ? $_POST['Detalle'] : '';
$FechaNac = (isset($_POST['FechaNac'])) ? $_POST['FechaNac'] : '';
$Edad = (isset($_POST['Edad'])) ? $_POST['Edad'] : '';
$Documento = (isset($_POST['Documento'])) ? $_POST['Documento'] : '';


$opcion = (isset($_POST["opcion"])) ? $_POST["'opcion"] : "";
$id = (isset($_POST["id"])) ? $_POST["id"] : "";

$idnrosoc=$id;

echo $opcion;
echo $idnrosoc;
//$opcion=4;
//$idnrosoc=411;

$data = array(); 

switch($opcion){
    case 1: //alta
        if ($Detalle === 'Hijo') {
            $IDGrupoFlia=2;
        }   
        $fechaRegistro = date("Y-m-d", strtotime(date("Y-m-d H:i:s")));
        $consulta = "INSERT INTO grupofliar (IDNroInscripcion, IdItemCuenta, Nombre, IDGrupoFlia, FechaNac, Documento, FechaRegistro) 
        VALUES('$idnrosoc', '$IdItemCuenta', '$Nombre', '$IDGrupoFlia', '$FechaNac','$Documento','$fechaRegistro')";			
        $resultado = $connect->prepare($consulta);
        $resultado->execute(); 

        //$consulta = "SELECT * FROM grupofliar WHERE IDNroInscripcion='$idnrosoc' ORDER BY IdItemCuenta DESC LIMIT 1";
        $consulta = "SELECT GrupoFliar.IdItemCuenta, GrupoFliar.Nombre, TipoGrupoFliar.Detalle, FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad, GrupoFliar.Documento 
        FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
        Where (GrupoFliar.IDGrupoFlia =0 or GrupoFliar.IDGrupoFlia =1 or GrupoFliar.IDGrupoFlia =2) and IDNroInscripcion='$idnrosoc'  AND IdItemCuenta='$IdItemCuenta'";
        $resultado = $connect->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);

        break;
    case 2: //modificación
        if ($Detalle === 'Hijo') {
            $IDGrupoFlia=2;
        }   

        $consulta = "UPDATE grupofliar SET nombre='$Nombre', IDGrupoFlia='$IDGrupoFlia', FechaNac='$FechaNac', Documento='$Documento', FechaRegistro='$fechaRegistro'  WHERE IDNroInscripcion='$idnrosoc' AND IdItemCuenta='$IdItemCuenta' ";		
        $resultado = $connect->prepare($consulta);
        $resultado->execute(); 
        
        //$consulta = "SELECT * FROM grupofliar WHERE IDNroInscripcion='$idnrosoc' AND IdItemCuenta='$IdItemCuenta' ";       
        $consulta = "SELECT GrupoFliar.IdItemCuenta, GrupoFliar.Nombre, TipoGrupoFliar.Detalle, FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad, GrupoFliar.Documento 
        FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
        Where (GrupoFliar.IDGrupoFlia =0 or GrupoFliar.IDGrupoFlia =1 or GrupoFliar.IDGrupoFlia =2) and IDNroInscripcion='$idnrosoc'  AND IdItemCuenta='$IdItemCuenta'";        
        $resultado = $connect->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);
        break;        
    case 3://baja
    
        $consulta = "DELETE FROM grupofliar WHERE IDNroInscripcion='$idnrosoc' AND IdItemCuenta='$id'";	
        $resultado = $connect->prepare($consulta);
        $resultado->execute(); 


        //$consulta = "SELECT * FROM grupofliar WHERE IDNroInscripcion='$idnrosoc' ORDER BY IdItemCuenta";
        $consulta = "SELECT GrupoFliar.IdItemCuenta, GrupoFliar.Nombre, TipoGrupoFliar.Detalle, FechaNac, GrupoFliar.Documento 
        FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
        Where IDNroInscripcion='$idnrosoc'";        
        $resultado = $connect->prepare($consulta);
        $resultado->execute();       
        $data=$resultado->fetchAll(PDO::FETCH_ASSOC);                                  
        break;  
    case 4:

        $consulta = "SELECT GrupoFliar.IdItemCuenta, GrupoFliar.Nombre, TipoGrupoFliar.Detalle, DATE_FORMAT(GrupoFliar.FechaNac, '%d/%m/%Y') AS FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad, GrupoFliar.Documento 
        FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
        Where (GrupoFliar.IDGrupoFlia =0 or GrupoFliar.IDGrupoFlia =1 or GrupoFliar.IDGrupoFlia =2) and IDNroInscripcion=".$idnrosoc."";
        $query = $connect -> prepare($consulta); 
        $query -> execute(); 
        $result=$query->fetchAll(PDO::FETCH_ASSOC);

        foreach($result as $row){
            $data[] = array(
                            "IdItemCuenta"=>$row['IdItemCuenta'],
                            "Nombre"=>$row['Nombre'],
                            "Detalle"=>$row['Detalle'],
                            "FechaNac"=>$row['FechaNac'],
                            "Edad"=>$row['Edad'],
                            "Documento"=>$row['Documento']
                        );
                    };
                 
        break;     

}

echo json_encode($data);

//print json_encode($data, JSON_UNESCAPED_UNICODE); //enviar el array final en formato json a JS
//$connect = NULL;
?>