<?php

include("config.php");   


$data = array(); // Array donde vamos a guardar los datos



   $sql = "SELECT IDObraSocial, Sigla, Estado, 	FechaUltimoPago, UltimoPago FROM obrassociales WHERE Estado='Habilitada' AND IDObraSocial<='999999' ORDER BY FechaUltimoPago DESC";

   $query = $connect -> prepare($sql); 
   $query -> execute(); 
   $result=$query->fetchAll(PDO::FETCH_ASSOC);
  
   foreach($result as $row){

   
      // $op =' <a class="dropdown-item btnUpdateEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
      //        <a class="dropdown-item btnBorrarEsp" href="#!" CODSOC="'.$row['CODSOC'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
      //       </div>';

    $op =' <a class="dropdown-item btnUpdateEsp" href="#!" CODSOC="'.$row['IDObraSocial'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Consultar</a>';            
     
	//$zFecha = date("Y-m-d", strtotime($row['FechaUltimoPago']));

	if(is_null($row['FechaUltimoPago'])){
		$zFecha="";
      $zUltimoPago="";
	} else{
		$zFecha=date("Y-m-d", strtotime($row['FechaUltimoPago']));
      $zUltimoPago=$row['UltimoPago'];
	} 
      

      $data[] = array(
         "FechaUltimoPago"=>$zFecha,
         "IDObraSocial"=>$row['IDObraSocial'],
         "Sigla"=>$row['Sigla'],
         "UltimoPago"=>$zUltimoPago,
         "Estado"=>$row['Estado'],
         );
      }   

      echo json_encode($data);
      


?>