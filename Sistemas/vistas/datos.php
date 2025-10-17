<?php 
    require_once("conexion.php");


    $zmesdesde=$_POST["zmesdesde"];
    $zmeshasta=$_POST["zmeshasta"];
    $zmes=$_POST["zmes"];
    $zanio=$_POST["zanio"];
    $zgrupo=$_POST["zgrupo"];
    $znroos=$_POST["znroos"];
    $opcion=$_POST["opcion"];
   
    //  $zmes='03';
    //  $zanio='2024';
    //  $znroos='327';
    //  $zgrupo='';
    //  $opcion=4;

    $data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta

    if ($opcion==1){
        $Sql=$conexion->prepare("CALL `pa_resumefacturacion`('$zmes', $zanio);");
        $Sql->execute();
        $ListaOsepAmb=$Sql->fetchAll();
        foreach($ListaOsepAmb as $row){
            $totalosepambulatorio=number_format($row["totalosepambulatorio"],2);
            $totalosepinterndos=number_format($row["totalosepinterndos"],2);
            $totaloseppractamb=number_format($row["totaloseppractamb"],2);
            $totalpami=number_format($row["totalpami"],2);
            $totalvarias=number_format($row["totalvarias"],2);
        } 
        $paresp["a"]=$totalosepambulatorio;
        $paresp["b"]=$totalosepinterndos;
        $paresp["c"]=$totaloseppractamb;
        $paresp["d"]=$totalpami;
        $paresp["e"]=$totalvarias;
        echo json_encode($paresp);

    }else if($opcion==2){
        $sql="SELECT Mes_Fac, Año_Fac, IDObraSocial, Sigla, Presentacion, RazonSocial, TotalGral, Mes_Liquidacion, Año_Liquidacion, Nro_Liquidacion, Porcentaje, FechaLiquidacion, GrupoObraSocial
        FROM ResumenFacturacion
        WHERE Mes_Fac='$zmes' AND Año_Fac='$zanio' AND GrupoObraSocial='$zgrupo'
        ORDER BY TotalGral DESC";
        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaLiquidacion'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaLiquidacion']));

            }else{
                $zFecha ='';
            }            
            $data[] = array(
                "Periodo"=>$row['Mes_Fac']."/".$row['Año_Fac'],
                "Sigla"=>$row['Sigla'],
                "Presentacion"=>$row['Presentacion'],
                "RazonSocial"=>$row['RazonSocial'],
                "TotalGral"=>$row['TotalGral'],
                "FechaLiquidacion"=>$zFecha,
                "PeriodoLiq"=>$row['Mes_Liquidacion']."/".$row['Año_Liquidacion']."-".$row['Nro_Liquidacion'],
                "GrupoObraSocial"=>$row['GrupoObraSocial'],
                "IDObraSocial"=>$row['IDObraSocial']
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data); 
    }else if($opcion==3){
        //$zmes="01";
        //$zanio="2024";
        // $sql="SELECT Mes_Fac, Año_Fac, IDObraSocial, Sigla, NroPresentacion, Presentacion, CodigoSanatorio, RazonSocial, TotalGral, 
        //Mes_Liquidacion, Año_Liquidacion, 
        // Nro_Liquidacion, Porcentaje, FechaLiquidacion, GrupoObraSocial
        // FROM ResumenFacturacion
        // WHERE Mes_Fac='$zmes' AND Año_Fac='$zanio'
        // ORDER BY TotalGral DESC";

        $sql="SELECT Mes_Fac, Año_Fac, IDObraSocial, Sigla, Presentacion, RazonSocial, TotalGral, Mes_Liquidacion, Año_Liquidacion, Nro_Liquidacion, Porcentaje, FechaLiquidacion
        FROM ResumenFacturacion
        WHERE Mes_Fac='$zmes' AND Año_Fac='$zanio'
        ORDER BY TotalGral DESC";

        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaLiquidacion'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaLiquidacion']));

            }else{
                $zFecha ='';
            }
            
            $data[] = array(
                "PeriodoFact"=>$row['Mes_Fac']."/".$row['Año_Fac'],
                "IDObraSocial"=>$row['IDObraSocial'],
                "Sigla"=>$row['Sigla'],
                "Presentacion"=>$row['Presentacion'],
                "RazonSocial"=>$row['RazonSocial'],
                "TotalGral"=>$row['TotalGral'],
                "PeriodoLiq"=>$row['Mes_Liquidacion']."/".$row['Año_Liquidacion']."-".$row['Nro_Liquidacion'],
                "Porcentaje"=>$row['Porcentaje'],
                "FechaLiquidacion"=>$zFecha,
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data); 
    }else if($opcion==4){
        $sql="SELECT Mes_Fac, Año_Fac, IDObraSocial, Sigla, Presentacion, RazonSocial, TotalGral, Mes_Liquidacion, Año_Liquidacion, Nro_Liquidacion, Porcentaje, FechaLiquidacion
        FROM ResumenFacturacion
        WHERE (Mes_Fac>='$zmesdesde' AND Mes_Fac<='$zmeshasta') AND Año_Fac='$zanio' AND IDObraSocial='$znroos'
        ORDER BY Mes_Fac DESC";

        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaLiquidacion'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaLiquidacion']));

            }else{
                $zFecha ='';
            }
            
            $data[] = array(
                "PeriodoFact"=>$row['Mes_Fac']."/".$row['Año_Fac'],
                "IDObraSocial"=>$row['IDObraSocial'],
                "Sigla"=>$row['Sigla'],
                "Presentacion"=>$row['Presentacion'],
                "RazonSocial"=>$row['RazonSocial'],
                "TotalGral"=>$row['TotalGral'],
                "PeriodoLiq"=>$row['Mes_Liquidacion']."/".$row['Año_Liquidacion']."-".$row['Nro_Liquidacion'],
                "Porcentaje"=>$row['Porcentaje'],
                "FechaLiquidacion"=>$zFecha,
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data);         

    }else if($opcion==5){
        $sql="SELECT SELECT id, FechaMensaje, Motivo, Mensaje, Area, MedioComunicacion, NombreUsuario, FechaRegistro 
        FROM TablaRegistroNotificaciones WHERE NroSocio='$znroos'
        ORDER BY FechaMensaje DESC";

        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            if(!empty($row['FechaMensaje'])){
                $zFecha = date("d/m/Y", strtotime($row['FechaMensaje']));

            }else{
                $zFecha ='';
            }
            
            $zFechaRegistro= date("d/m/Y", strtotime($row['FechaRegistro']));

            $data[] = array(
                "id"=>$row['id'],
                "FechaMensaje"=>$zFecha,
                "Motivo"=>$row['Motivo'],
                "Mensaje"=>$row['Mensaje'],
                "Area"=>$row['Area'],
                "MedioComunicacion"=>$row['MedioComunicacion'],
                "NombreUsuario"=>$row['NombreUsuario'],
                "FechaRegistro"=>$zFechaRegistro,
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data);         

    }        

?>