<?php

include("config.php");   

$idnrosoc=$_POST["id"];

$zIdTipoEspc = (isset($_POST["zIdTipoEspc"])) ? $_POST["zIdTipoEspc"] : '';
$zIdEspecialidad = (isset($_POST["zIdEspecialidad"])) ? $_POST["zIdEspecialidad"] : '';
$zMatriculaEsp = (isset($_POST["zMatriculaEsp"])) ? $_POST["zMatriculaEsp"] : '';
$zFechaMatriculaEsp = (isset($_POST["zFechaMatriculaEsp"])) ? $_POST["zFechaMatriculaEsp"] : '';
$zFechaVenceMatriculaEsp = (isset($_POST["zFechaVenceMatriculaEsp"])) ? $_POST["zFechaVenceMatriculaEsp"] : '';
$zUniversidadEsp = (isset($_POST["zUniversidadEsp"])) ? $_POST["zUniversidadEsp"] : '';
$zRecertificoME = (isset($_POST["zRecertificoME"])) ? $_POST["zRecertificoME"] : '';
$zFechaRecertifaEsp = (isset($_POST["zFechaRecertifaEsp"])) ? $_POST["zFechaRecertifaEsp"] : '';
$zFechaVenceRecerticaEsp = (isset($_POST["zFechaVenceRecerticaEsp"])) ? $_POST["zFechaVenceRecerticaEsp"] : '';

//----bandera que indica si agrego o modifico-------------------------
$zbanderamodifico = (isset($_POST["banderamodifico"])) ? $_POST["banderamodifico"] : '';

//$opcion=$_POST["opcion"];

$data = array(); // Array donde vamos a guardar los datos

if ($_POST["opcion"] == 1){

   $sql="SELECT EspecialidadesMedicas.IDNroInscripcion, EspecialidadesMedicas.IdItemCuenta, TablaJerarquiaEspecialidades.DetalleJerarquiaEspecialidad, 
   EspecialidadesMedicas.IDEspecialidad, Especialidades.Descripcion, EspecialidadesMedicas.MatriculaEspecialidad, EspecialidadesMedicas.FechaMatriculacion,
   VencimientoFechaMatriculacion , EspecialidadesMedicas.Libro, EspecialidadesMedicas.Folio, Universidades.Universidad, EspecialidadesMedicas.Recertifico, 
   EspecialidadesMedicas.FechaRecertificacion, EspecialidadesMedicas.FechaVenceRecertificacion 
   FROM EspecialidadesMedicas 
   INNER JOIN Especialidades ON EspecialidadesMedicas.IDEspecialidad = Especialidades.IDEspecialidad LEFT OUTER JOIN TablaJerarquiaEspecialidades ON EspecialidadesMedicas.IdJerarquiaEspecialidad = TablaJerarquiaEspecialidades.IdJerarquiaEspecialidad LEFT OUTER JOIN Universidades ON EspecialidadesMedicas.IDUniversidad = Universidades.IDUniversidad 
   Where EspecialidadesMedicas.IDNroInscripcion ='".$_POST["id"]."' 
   ORDER BY EspecialidadesMedicas.IdItemCuenta";

   $query = $connect -> prepare($sql); 
   $query -> execute(); 
   $result=$query->fetchAll(PDO::FETCH_ASSOC);
   
   foreach($result as $row){
   
      //$zfechaMatriculacion = date("Y-m-d", strtotime($row['FechaMatriculacion']));
      //$zfechaVencMatriculacion = date("Y-m-d", strtotime($row['VencimientoFechaMatriculacion']));
   //$zfechaMatriculacion = $row['FechaMatriculacion'];
   //$zfechaVencMatriculacion = $row['VencimientoFechaMatriculacion'];

   if (empty($row['FechaMatriculacion'])){
      $zfechaMatriculacion ='';
   }else{
      $zfechaMatriculacion = date("Y-m-d", strtotime($row['FechaMatriculacion']));
   }

   if (empty($row['VencimientoFechaMatriculacion'])){
      $zfechaVencMatriculacion ='';
   }else{
      $zfechaVencMatriculacion = date("Y-m-d", strtotime($row['VencimientoFechaMatriculacion']));
   }
   

      //$zFechaRecertificacion = date("Y-m-d", strtotime($row['FechaRecertificacion']));
      //$zFechaVenceRecertificacion = date("Y-m-d", strtotime($row['FechaVenceRecertificacion']));
   
      if (empty($row['FechaRecertificacion'])){
         $zFechaRecertificacion ='';
      }else{
         $zFechaRecertificacion = date("Y-m-d", strtotime($row['FechaRecertificacion']));
      }
   
      if (empty($row['FechaVenceRecertificacion'])){
         $zFechaVenceRecertificacion ='';
      }else{
         $zFechaVenceRecertificacion = date("Y-m-d", strtotime($row['FechaVenceRecertificacion']));
      }


      $op =' <a class="dropdown-item btnUpdateEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
             <a class="dropdown-item btnBorrarEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
            </div>';
   
      $data[] = array(
         "op"=>$op,
         "IdItemCuenta"=>$row['IdItemCuenta'],
         "DetalleJerarquiaEspecialidad"=>$row['DetalleJerarquiaEspecialidad'],
         "IDEspecialidad"=>$row['IDEspecialidad'],
         "Descripcion"=>$row['Descripcion'],
         "MatriculaEspecialidad"=>$row['MatriculaEspecialidad'],
         "FechaMatriculacion"=>$zfechaMatriculacion,
         "VencimientoFechaMatriculacion"=>$zfechaVencMatriculacion,
         "Universidad"=>$row['Universidad'],
         "Recertifico"=>$row['Recertifico'], 
         "FechaRecertificacion"=>$zFechaRecertificacion, 
         "FechaVenceRecertificacion"=>$zFechaVenceRecertificacion 
         );
      }   


}elseif ($_POST["opcion"] == 2){

   $sql="SELECT EspecialidadesMedicas.IDNroInscripcion, EspecialidadesMedicas.IdItemCuenta, TablaJerarquiaEspecialidades.DetalleJerarquiaEspecialidad, 
   EspecialidadesMedicas.IDEspecialidad, Especialidades.Descripcion, EspecialidadesMedicas.MatriculaEspecialidad, EspecialidadesMedicas.FechaMatriculacion,
   VencimientoFechaMatriculacion , EspecialidadesMedicas.Libro, EspecialidadesMedicas.Folio, Universidades.Universidad, EspecialidadesMedicas.Recertifico, 
   EspecialidadesMedicas.FechaRecertificacion, EspecialidadesMedicas.FechaVenceRecertificacion 
   FROM EspecialidadesMedicas 
   INNER JOIN Especialidades ON EspecialidadesMedicas.IDEspecialidad = Especialidades.IDEspecialidad LEFT OUTER JOIN TablaJerarquiaEspecialidades ON EspecialidadesMedicas.IdJerarquiaEspecialidad = TablaJerarquiaEspecialidades.IdJerarquiaEspecialidad LEFT OUTER JOIN Universidades ON EspecialidadesMedicas.IDUniversidad = Universidades.IDUniversidad 
   Where EspecialidadesMedicas.IDNroInscripcion ='".$_POST["id"]."' AND EspecialidadesMedicas.IdItemCuenta='".$_POST["zitem"]."'
   ORDER BY EspecialidadesMedicas.IdItemCuenta";

   $query = $connect -> prepare($sql); 
   $query -> execute(); 
   $result=$query->fetchAll(PDO::FETCH_ASSOC);
   
   foreach($result as $row){
   
      //$zfechaMatriculacion = date("Y-m-d", strtotime($row['FechaMatriculacion']));
      //$zfechaVencMatriculacion = date("Y-m-d", strtotime($row['VencimientoFechaMatriculacion']));
   
      if (empty($row['FechaMatriculacion'])){
         $zfechaMatriculacion ='';
      }else{
         $zfechaMatriculacion = date("Y-m-d", strtotime($row['FechaMatriculacion']));
      }
   
      if (empty($row['VencimientoFechaMatriculacion'])){
         $zfechaVencMatriculacion ='';
      }else{
         $zfechaVencMatriculacion = date("Y-m-d", strtotime($row['VencimientoFechaMatriculacion']));
      }
      
      //$zFechaRecertificacion = date("Y-m-d", strtotime($row['FechaRecertificacion']));
      //$zFechaVenceRecertificacion = date("Y-m-d", strtotime($row['FechaVenceRecertificacion']));
   
      if (empty($row['FechaRecertificacion'])){
         $zFechaRecertificacion ='';
      }else{
         $zFechaRecertificacion = date("Y-m-d", strtotime($row['FechaRecertificacion']));
      }
   
      if (empty($row['FechaVenceRecertificacion'])){
         $zFechaVenceRecertificacion ='';
      }else{
         $zFechaVenceRecertificacion = date("Y-m-d", strtotime($row['FechaVenceRecertificacion']));
      }
            
      $op =' <a class="dropdown-item btnUpdateEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
             <a class="dropdown-item btnBorrarEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
            </div>';
   
      $data[] = array(
         "op"=>$op,
         "IdItemCuenta"=>$row['IdItemCuenta'],
         "DetalleJerarquiaEspecialidad"=>$row['DetalleJerarquiaEspecialidad'],
         "IDEspecialidad"=>$row['IDEspecialidad'],
         "Descripcion"=>$row['Descripcion'],
         "MatriculaEspecialidad"=>$row['MatriculaEspecialidad'],
         "FechaMatriculacion"=>$zfechaMatriculacion,
         "VencimientoFechaMatriculacion"=>$zfechaVencMatriculacion,
         "Universidad"=>$row['Universidad'],
         "Recertifico"=>$row['Recertifico'], 
         "FechaRecertificacion"=>$zFechaRecertificacion, 
         "FechaVenceRecertificacion"=>$zFechaVenceRecertificacion 
         );
      }   

}elseif ($_POST["opcion"] == 3){


      //--------para Tipo Esp------------------
      $querytipoespc = $connect->prepare("SELECT IdJerarquiaEspecialidad, DetalleJerarquiaEspecialidad FROM TablaJerarquiaEspecialidades WHERE DetalleJerarquiaEspecialidad='".$_POST["zIdTipoEspc"]."'");
      $querytipoespc->execute();
      $datatipoespc = $querytipoespc->fetchAll();
      foreach ($datatipoespc as $valorestipoespc):
         $zIdTipoEspc= $valorestipoespc["IdJerarquiaEspecialidad"];
      endforeach;      

      //--------para especialidades------------------
      $queryespc = $connect->prepare("SELECT IDEspecialidad, Descripcion FROM Especialidades WHERE Descripcion='".$_POST["zIdEspecialidad"]."'");
      $queryespc->execute();
      $dataespc = $queryespc->fetchAll();
      foreach ($dataespc as $valoresespc):
         $zIdEspecialidad= $valoresespc["IDEspecialidad"];
      endforeach;      

      //--------para univ------------------
      $queryuniversidadespec = $connect->prepare("SELECT IDUniversidad, Universidad FROM Universidades WHERE Universidad='".$_POST["zUniversidadEsp"]."'");
      $queryuniversidadespec->execute();
      $dataunivespec = $queryuniversidadespec->fetchAll();
      foreach ($dataunivespec as $valorunivespec):
         $zUniversidadEsp= $valorunivespec["IDUniversidad"];
      endforeach;


   if($zbanderamodifico == "NuevaEspecialidad"){

      $sqlmax="SELECT Max(IdItemCuenta) as proximo FROM EspecialidadesMedicas WHERE IDNroInscripcion ='".$_POST["id"]."'";
      $querymax = $connect -> prepare($sqlmax); 
      $querymax -> execute(); 
      $resultmax=$querymax->fetchAll(PDO::FETCH_ASSOC);
      foreach($resultmax as $rowmax){
         $zproximonro = $rowmax['proximo'];
      }
      $zproximonro ++;
      $fechaRegistro = date("Y-m-d", strtotime(date("Y-m-d H:i:s")));
      $sql = "INSERT INTO EspecialidadesMedicas (IDNroInscripcion, IdItemCuenta, IDEspecialidad, MatriculaEspecialidad, FechaMatriculacion, VencimientoFechaMatriculacion, 
      IDUniversidad, IdJerarquiaEspecialidad, Recertifico, FechaRecertificacion, FechaVenceRecertificacion, FechaRegistro) 
      VALUES('$idnrosoc', '$zproximonro', '$zIdEspecialidad','$zMatriculaEsp', '$zFechaMatriculaEsp', '$zFechaVenceMatriculaEsp', '$zUniversidadEsp', '$zIdTipoEspc',
      '$zRecertificoME', '$zFechaRecertifaEsp', '$zFechaVenceRecerticaEsp', '$fechaRegistro')";		

      //IdTipoEspc, zIdEspecialidad, zMatriculaEsp, zFechaMatriculaEsp, zFechaVenceMatriculaEsp,zUniversidad, zRecertificoME, zFechaRecertifaEsp, zFechaVenceRecerticaEsp
      $query = $connect -> prepare($sql); 
      $query -> execute(); 

   }elseif($zbanderamodifico == "ModificoEspecialidad"){

      //--------para especialidades------------------
      $queryespc = $connect->prepare("SELECT IDEspecialidad, Descripcion FROM Especialidades WHERE Descripcion='".$_POST["zIdEspecialidad"]."'");
      $queryespc->execute();
      $dataespc = $queryespc->fetchAll();
      foreach ($dataespc as $valoresespc):
         $zIdEspecialidad= $valoresespc["IDEspecialidad"];
      endforeach;      

      //--------para univ------------------
      $queryuniversidadespec = $connect->prepare("SELECT IDUniversidad, Universidad FROM Universidades WHERE Universidad='".$_POST["zUniversidadEsp"]."'");
      $queryuniversidadespec->execute();
      $dataunivespec = $queryuniversidadespec->fetchAll();
      foreach ($dataunivespec as $valorunivespec):
         $zUniversidadEsp= $valorunivespec["IDUniversidad"];
      endforeach;
      $fechaRegistro = date("Y-m-d", strtotime(date("Y-m-d H:i:s")));
      $sql="UPDATE EspecialidadesMedicas 
      SET EspecialidadesMedicas.IDEspecialidad = '".$zIdEspecialidad."', 
      EspecialidadesMedicas.MatriculaEspecialidad= '".$zMatriculaEsp."',
      EspecialidadesMedicas.FechaMatriculacion = '".$zFechaMatriculaEsp."', 
      EspecialidadesMedicas.VencimientoFechaMatriculacion = '".$zFechaVenceMatriculaEsp."', 
      EspecialidadesMedicas.IDUniversidad = '".$zUniversidadEsp."', 
      EspecialidadesMedicas.IdJerarquiaEspecialidad = '".$zIdTipoEspc."', 
      EspecialidadesMedicas.Recertifico = '".$zRecertificoME."', 
      EspecialidadesMedicas.FechaRecertificacion = '".$zFechaRecertifaEsp."',
      EspecialidadesMedicas.FechaVenceRecertificacion = '".$zFechaVenceRecerticaEsp."',
      EspecialidadesMedicas.FechaRegistro='".$fechaRegistro."'             
      WHERE EspecialidadesMedicas.IDNroInscripcion='".$idnrosoc."' AND EspecialidadesMedicas.IdItemCuenta='".$_POST["zIdItemCuenta"]."'";

      $query = $connect -> prepare($sql); 
      $query -> execute();          
   }   

}

  echo json_encode($data);

?>
