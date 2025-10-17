<?php

include("config.php");   

 
 $zmes = (isset($_POST["zmes"])) ? $_POST["zmes"] : '';
 $zanio = (isset($_POST["zanio"])) ? $_POST["zanio"] : '';
 $znroos = (isset($_POST["znroos"])) ? $_POST["znroos"] : '';
 
//----bandera que indica si agrego o modifico-------------------------
// $zbanderamodifico = (isset($_POST["banderamodifico"])) ? $_POST["banderamodifico"] : '';

// $opcion=$_POST["opcion"];

$data = array(); // Array donde vamos a guardar los datos

// if ($_POST["opcion"] == 1){
   $opcion=1;
if ($opcion == 1){


   // $sql = "SELECT MES_FAC, ANIO_FAC, CODSOC, SIGLA, MATRICULA, NombreProf, NUM_AFIL, NombreAfil, NUM_COMP, COD_PRESTA, CANTIDAD, FECHA_PRA, COE_UH, TOTAL 
   // FROM ListaFactu WHERE MES_FAC='$zmes' AND ANIO_FAC='$zanio' AND CODSOC='$znroos'";

//-----Consulta sobre la Vista ListaFactu-------------------    
   $sql = "SELECT MES_FAC, ANIO_FAC, CODSOC, SIGLA, MATRICULA, NombreProf, NUM_AFIL, NombreAfil, NUM_COMP, FECHA_PRA, COD_PRESTA, CANTIDAD, UNI_HON, COE_UH, TOTAL 
   FROM ListaFactu 
   WHERE MES_FAC='$zmes' and ANIO_FAC='$zanio' and CODSOC='$znroos'";

   $query = $connect -> prepare($sql); 
   $query -> execute(); 
   $result=$query->fetchAll(PDO::FETCH_ASSOC);
   
   //$x=0;
   //error_log("Inico de foreach!", 0);
   foreach($result as $row){

   
      // $op =' <a class="dropdown-item btnUpdateEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
      //        <a class="dropdown-item btnBorrarEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
      //       </div>';

      $op =' <a class="dropdown-item btnUpdateEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Consultar</a>';            
	  //$x++;
	 // if ($x > 10) break;
	 
      $zFecha = date("d/m/Y", strtotime($row['FECHA_PRA']));

      $data[] = array(
         "MES_FAC"=>$row['MES_FAC'],
         "ANIO_FAC"=>$row['ANIO_FAC'],
         "CODSOC"=>$row['CODSOC'],
         "SIGLA"=>$row['SIGLA'],
         "MATRICULA"=>$row['MATRICULA'],
         "NombreProf"=>$row['NombreProf'],
         "NUM_AFIL"=>$row['NUM_AFIL'],
         "NombreAfil"=>$row['NombreAfil'],
         "NUM_COMP"=>$row['NUM_COMP'],
         "FECHA_PRA"=>$zFecha,
         "COD_PRESTA"=>$row['COD_PRESTA'],
         "CANTIDAD"=>$row['CANTIDAD'],
         "UNI_HON"=>$row['UNI_HON'],
         "COE_UH"=>$row['COE_UH'],
         "TOTAL"=>$row['TOTAL'],
         "op"=>$op,
         );
         unset($row); //eliminamos la fila para evitar sobrecargar la memoria         
      }   

      echo json_encode($data);
      
}

?>