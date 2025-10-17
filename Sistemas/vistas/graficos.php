<?php 
    require_once("conexion.php");
    $data = array(); // Array donde vamos a guardar los datos que nos devuelve la consulta

    $zmes=$_POST["zmes"];
    $zanio=$_POST["zanio"];

    // $sql="SELECT ResumenFacturacion.Mes_Fac, ResumenFacturacion.Año_Fac, ResumenFacturacion.IDObraSocial, ResumenFacturacion.Sigla, ResumenFacturacion.NroPresentacion, ResumenFacturacion.Presentacion, ResumenFacturacion.TotalGral, ResumenFacturacion.GrupoObraSocial
    // FROM ResumenFacturacion
    // WHERE (((ResumenFacturacion.Mes_Fac)='12') AND ((ResumenFacturacion.Año_Fac)='2023') AND ((ResumenFacturacion.GrupoObraSocial)='Osep'))";

    $sql="SELECT Mes_Fac, Año_Fac, GrupoObraSocial, Sum(ResumenFacturacion.TotalGral) AS SumaDeTotalGral
    FROM ResumenFacturacion
    GROUP BY ResumenFacturacion.Mes_Fac, ResumenFacturacion.Año_Fac, ResumenFacturacion.GrupoObraSocial
    HAVING ResumenFacturacion.Mes_Fac='$zmes' AND ResumenFacturacion.Año_Fac='$zanio'";
    $query = $conexion -> prepare($sql); 
    $query -> execute(); 
    $result=$query->fetchAll();
    
    //$result=$query->fetchAll(PDO::FETCH_ASSOC);
    
   // print_r($result);
    foreach($result as $row){
        //$data[] = $row;
        // $op =' <a class="dropdown-item btnUpdateEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
        //        <a class="dropdown-item btnBorrarEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
        //       </div>';
  
        $op =' <a class="dropdown-item btnVerDetalle" href="#!" zclave="'.$row['GrupoObraSocial'].'"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
        <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
      </svg>';            
        //$x++;
       // if ($x > 10) break;
       
       // $zFecha = date("d/m/Y", strtotime($row['FECHA_PRA']));
        
         $data[] = array(
            "Mes_Fac"=>$row['Mes_Fac'],
            "Año_Fac"=>$row['Año_Fac'],
            "GrupoObraSocial"=>$row['GrupoObraSocial'],
           "SumaDeTotalGral"=>$row['SumaDeTotalGral'],
           "opcion"=>$op,
            );
             unset($row); //eliminamos la fila para evitar sobrecargar la memoria  
         }   

    echo json_encode($data);
?>