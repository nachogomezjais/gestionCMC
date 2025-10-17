<?php 
    require_once("conexion.php");
    
    $znrosoc=$_POST["znrosoc"];
    //$znrosoc=0;
    $data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta

        $sql="SELECT id, FechaMensaje, Motivo, Mensaje, Area, MedioComunicacion, NombreUsuario, FechaRegistro, Nombre, MP, TipoSocio
        FROM TablaRegistroNotificaciones WHERE NroSocio='$znrosoc'
        ORDER BY FechaMensaje DESC";

        $query = $conexion -> prepare($sql); 
        $query -> execute(); 
        $result=$query->fetchAll();
        foreach($result as $row) {
            
            // if(!empty($row['FechaMensaje'])){
            //     $zFecha = date("d/m/Y", strtotime($row['FechaMensaje']));

            // }else{
            //     $zFecha ='';
            // }

            $zFecha = date("d/m/Y", strtotime($row['FechaMensaje']));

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
                "Nombre"=>$row['Nombre'],
                "MP"=>$row['MP'],
                "TipoSocio"=>$row['TipoSocio']
                );
                 unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
        }
        echo json_encode($data);         

?>        