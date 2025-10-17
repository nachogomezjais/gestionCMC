<?php 
    require_once("conexion.php");


    // $zmesdesde=$_POST["zmesdesde"];
    // $zmeshasta=$_POST["zmeshasta"];
    // $zmes=$_POST["zmes"];
    // $zanio=$_POST["zanio"];
    // $zgrupo=$_POST["zgrupo"];
    
     $znrofactura=$_POST["znrofactura"];

     $opcion=$_POST["opcion"];
   
    //  $zmes='03';
    //  $zanio='2024';
    //  $znroos='327';
    //  $zgrupo='';
    //  $opcion=1;

    $data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta
    //SELECT `IDObraSocial`, `Sigla`, `NroFactura`, `FechaFactura`, `Importe`, `Cobrado`, `Saldo`, `Estado`, `FechaRegistro` FROM `DeudasOSWeb` ORDER BY `IDObraSocial`
    if ($opcion==1){
        $sql="SELECT Left(Sigla, 30) as Sigla, Mes_Fac, Año_Fac, Presentacion, NroRemito, FechaRemito, Importe, Estado, NroFactura, IDObraSocial FROM DeudasOSWeb ORDER BY IDObraSocial, Año_Fac DESC, Mes_Fac";
        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaRemito'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaRemito']));

            }else{
                $zFecha ='';
            }    
            $op ='<div>
            <a class="dropdown-item btnVerDetalleDeuda" href="#!" NroRemito="'.$row['NroRemito'].'"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
            </svg></a>
            </div>';
        
            $data[] = array(
                
                "Sigla"=>$row['Sigla'],
                "Periodo"=>$row['Mes_Fac']."/".$row['Año_Fac'],
                "Importe"=>$row['Importe'],
                "Presentacion"=>$row['Presentacion'],
                "NroRemito"=>$row['NroRemito'],
                "FechaRemito"=>$zFecha,                
                "Estado"=>$row['Estado'],
                "NroFactura"=>$row['NroFactura'],
                "IDObraSocial"=>$row['IDObraSocial'],
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data);         

    }else if($opcion==2){
        $sql="SELECT Mes_Fac,Año_Fac,ImporteRemito,Presentacion,Detalle,NroRemito,FechaRemito FROM DeudasOSWeb 
        WHERE NroFactura='$znrofactura'
        ORDER BY Año_Fac, Mes_Fac";
        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaRemito'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaRemito']));

            }else{
                $zFecha ='';
            }            
            $data[] = array(
                "Periodo"=>$row['Mes_Fac']."/".$row['Año_Fac'],
                "ImporteRemito"=>$row['ImporteRemito'],
                "Presentacion"=>$row['Presentacion'],
                "Detalle"=>$row['Detalle'],
                "NroRemito"=>$row['NroRemito'],
                "FechaRemito"=>$zFecha,
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data); 
    }else if($opcion==3){

        $sql="SELECT IDObraSocial, Sigla, Presentacion, Count(IDObraSocial) AS CuentaDeIDObraSocial, Sum(ImporteRemito) AS Importe
        FROM DeudasOSWeb
        GROUP BY IDObraSocial, Sigla, Presentacion
        HAVING (((Count(IDObraSocial))>=3))
        ORDER BY Presentacion";
        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaRemito'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaRemito']));

            }else{
                $zFecha ='';
            }            
            $data[] = array(
                "Sigla"=>$row['Sigla'],
                "Presentacion"=>$row['Presentacion'],
                "CuentaDeIDObraSocial"=>$row['CuentaDeIDObraSocial'],
                "Importe"=>$row['Importe'],
                "IDObraSocial"=>$row['IDObraSocial'],
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data);         
    }
?>