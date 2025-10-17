<?php

include("config.php");  

//echo $_POST["id"];
//echo $_POST["znombre"];
$data = array();

$id = (isset($_POST['id'])) ? $_POST['id'] : '';

$idnrosoc=$id;

//echo $idnrosoc;

//$sql="SELECT Nombre, FechaNac, Documento, IDNroInscripcion FROM GrupoFliar WHERE IDNroInscripcion='".$idnrosoc."'";


$sql = "SELECT  GrupoFliar.Nombre, TipoGrupoFliar.Detalle, GrupoFliar.FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad, GrupoFliar.Documento 
FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
Where IDNroInscripcion='$idnrosoc' 
ORDER BY Edad";  


$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){


   $fechaNac = date("Y-m-d", strtotime($row['FechaNac']));
   
   //<a class="dropdown-item view" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg> Ver detalles</a>

   
   /*$op =' <button class="btn btn-datatable btn-icon btn-transparent-dark mr-2" IDNroInscripcion="dropdownMenuButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg></button>
         <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <a class="dropdown-item updateflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
          <a class="dropdown-item btnBorrarflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
         </div>';*/

   // $op =' <a class="dropdown-item updateflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
   //        <a class="dropdown-item btnBorrarflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
   //       </div>';

   //<a class="dropdown-item btnBorrarflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
   
   $op =' <a class="dropdown-item updateflia" href="#!" Documento="'.$row['Documento'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
        </div>';

   $data[] = array(
      "Nombre"=>$row['Nombre'],
      "Detalle"=>$row['Detalle'],
      "FechaNac"=>$fechaNac,
      "Edad"=>$row['Edad'],
      "Documento"=>$row['Documento'],
      "op"=>$op
      );
   }

   echo json_encode($data);

?>