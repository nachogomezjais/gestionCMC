<?php

include("config.php");   

//$nro=$_POST['id'];
//$nro=$nro+1;
// echo json_encode($nro);

$idnrosoc=$_POST["id"];


$zLocalidadDomiLab = (isset($_POST["zLocalidadDomiLab"])) ? $_POST["zLocalidadDomiLab"] : '';
$zBarrioLaboral = (isset($_POST["zBarrioLaboral"])) ? $_POST["zBarrioLaboral"] : '';
$zCalleLaboral = (isset($_POST["zCalleLaboral"])) ? $_POST["zCalleLaboral"] : '';
$zNroCasaDomiLab = (isset($_POST["zNroCasaDomiLab"])) ? $_POST["zNroCasaDomiLab"] : '';
$zPisoDomiLab = (isset($_POST["zPisoDomiLab"])) ? $_POST["zPisoDomiLab"] : '';
$zDptoDomiLab = (isset($_POST["zDptoDomiLab"])) ? $_POST["zDptoDomiLab"] : '';
$zTelefonoDomiLab = (isset($_POST["zTelefonoDomiLab"])) ? $_POST["zTelefonoDomiLab"] : '';
$zCelularDomiLab = (isset($_POST["zCelularDomiLab"])) ? $_POST["zCelularDomiLab"] : '';
$zHorarioLunes = (isset($_POST["zHorarioLunes"])) ? $_POST["zHorarioLunes"] : '';
$zHorarioMartes = (isset($_POST["zHorarioMartes"])) ? $_POST["zHorarioMartes"] : '';
$zHorarioMiercoles = (isset($_POST["zHorarioMiercoles"])) ? $_POST["zHorarioMiercoles"] : '';
$zHorarioJueves = (isset($_POST["zHorarioJueves"])) ? $_POST["zHorarioJueves"] : '';
$zHorarioViernes = (isset($_POST["zHorarioViernes"])) ? $_POST["zHorarioViernes"] : '';
$zHorarioSabado = (isset($_POST["zHorarioSabado"])) ? $_POST["zHorarioSabado"] : '';
$zAtencionInterior = (isset($_POST["zAtencionInterior"])) ? $_POST["zAtencionInterior"] : '';
$zLugaresAtencionInteriror = (isset($_POST["zLugaresAtencionInteriror"])) ? $_POST["zLugaresAtencionInteriror"] : '';
$zHorariosLugaresAtencionInteriror = (isset($_POST["zHorariosLugaresAtencionInteriror"])) ? $_POST["zHorariosLugaresAtencionInteriror"] : '';

//----bandera que indica si agrego o modifico-------------------------
$zbanderamodifico = (isset($_POST["banderamodifico"])) ? $_POST["banderamodifico"] : '';


$opcion=$_POST["opcion"];

$data = array(); // Array donde vamos a guardar los datos

if ($_POST["opcion"] == 1){
   $sql="SELECT DomicilioLaboral.IDNroInscripcion, DomicilioLaboral.IdItemCuenta, TiposDomiciliosLaboralres.TipoDomicilioLaboral,  EstablecimientosLaborales.Establecimiento, 
   TipodeHorarios.TipoHorario, Provincias.Provincia, Departamentos.Departamento, DomicilioLaboral.LocalidadLaboral, DomicilioLaboral.BarrioLaboral, DomicilioLaboral.CalleLaboral, 
   DomicilioLaboral.NroCasaLaboral, DomicilioLaboral.PisoLaboral, DomicilioLaboral.DeptoLaboral, DomicilioLaboral.TelefonoLaboral, DomicilioLaboral.CelularLaboral, 
   DomicilioLaboral.CodigoPostalLaboral, Lunes,Martes,Miercoles,Jueves,Viernes,Sabado,HorarioLunes,HorarioMartes,HorarioMiercoles, HorarioJueves,HorarioViernes,
   HorarioSabado,HorarioDomingo,OtrosHorarios,LugaresAtencionInteriror,HorariosLugaresAtencionInteriror 
   FROM DomicilioLaboral 
   INNER JOIN Provincias ON DomicilioLaboral.IdProvinciaLaboral = Provincias.IDProvincia 
   INNER JOIN Departamentos ON DomicilioLaboral.IdDepartamentoLaboral = Departamentos.IDDepartamento 
   INNER JOIN TiposDomiciliosLaboralres ON DomicilioLaboral.IdTipoDomicilioLaboral = TiposDomiciliosLaboralres.IdTipoDomicilioLaboral 
   INNER JOIN EstablecimientosLaborales ON DomicilioLaboral.IdEstablecimiento = EstablecimientosLaborales.IdEstablecimiento 
   INNER JOIN TipodeHorarios ON DomicilioLaboral.IdTipoHorario = TipodeHorarios.IdTipoHorario 
   Where DomicilioLaboral.IDNroInscripcion ='".$_POST["id"]."'
   ORDER BY DomicilioLaboral.IdItemCuenta";

      $query = $connect -> prepare($sql); 
      $query -> execute(); 
      $result=$query->fetchAll(PDO::FETCH_ASSOC);

      foreach($result as $row){

         //$op='<a class="dropdown-item btnBorrar"  zdoc="'.$row['CODBIO'].'"><svg class="feather" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></a>';
         //      "IDNroInscripcion"=>$row['IDNroInscripcion'],

         $op ='<div>
               <a class="dropdown-item btnupdateDomiLab" href="#!" IdItemCuenta="'.$row['IdItemCuenta'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
               <a class="dropdown-item btnBorrarDomiLab" href="#!" IdItemCuenta="'.$row['IdItemCuenta'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
               </div>';

         $data[] = array(
            "IdItemCuenta"=>$row['IdItemCuenta'],
            "TipoDomicilioLaboral"=>$row['TipoDomicilioLaboral'],
            "Establecimiento"=>$row['Establecimiento'],
            "TipoHorario"=>$row['TipoHorario'],
            "Provincia"=>$row['Provincia'],
            "Departamento"=>$row['Departamento'],
            "LocalidadLaboral"=>$row['LocalidadLaboral'],
            "BarrioLaboral"=>$row['BarrioLaboral'],
            "CalleLaboral"=>$row['CalleLaboral'],
            "NroCasaLaboral"=>$row['NroCasaLaboral'],
            "PisoLaboral"=>$row['PisoLaboral'],
            "DeptoLaboral"=>$row['DeptoLaboral'],
            "TelefonoLaboral"=>$row['TelefonoLaboral'],
            "CelularLaboral"=>$row['CelularLaboral'],      
            "HorarioLunes"=>$row['HorarioLunes'],      
            "HorarioMartes"=>$row['HorarioMartes'],      
            "HorarioMiercoles"=>$row['HorarioMiercoles'],      
            "HorarioJueves"=>$row['HorarioJueves'],      
            "HorarioViernes"=>$row['HorarioViernes'],      
            "HorarioSabado"=>$row['HorarioSabado'],      
            "HorarioDomingo"=>$row['HorarioDomingo'],      
            "OtrosHorarios"=>$row['OtrosHorarios'],      
            "LugaresAtencionInteriror"=>$row['LugaresAtencionInteriror'],      
            "HorariosLugaresAtencionInteriror"=>$row['HorariosLugaresAtencionInteriror'],         
            "op"=>$op
            );

         }
}elseif ($_POST["opcion"] == 2){
   $sql="SELECT DomicilioLaboral.IDNroInscripcion, DomicilioLaboral.IdItemCuenta, TiposDomiciliosLaboralres.TipoDomicilioLaboral,  EstablecimientosLaborales.Establecimiento, 
   TipodeHorarios.TipoHorario, Provincias.Provincia, Departamentos.Departamento, DomicilioLaboral.LocalidadLaboral, DomicilioLaboral.BarrioLaboral, DomicilioLaboral.CalleLaboral, 
   DomicilioLaboral.NroCasaLaboral, DomicilioLaboral.PisoLaboral, DomicilioLaboral.DeptoLaboral, DomicilioLaboral.TelefonoLaboral, DomicilioLaboral.CelularLaboral, 
   DomicilioLaboral.CodigoPostalLaboral, Lunes,Martes,Miercoles,Jueves,Viernes,Sabado,HorarioLunes,HorarioMartes,HorarioMiercoles, HorarioJueves,HorarioViernes,
   HorarioSabado,HorarioDomingo,OtrosHorarios,LugaresAtencionInteriror,HorariosLugaresAtencionInteriror 
   FROM DomicilioLaboral 
   INNER JOIN Provincias ON DomicilioLaboral.IdProvinciaLaboral = Provincias.IDProvincia 
   INNER JOIN Departamentos ON DomicilioLaboral.IdDepartamentoLaboral = Departamentos.IDDepartamento 
   INNER JOIN TiposDomiciliosLaboralres ON DomicilioLaboral.IdTipoDomicilioLaboral = TiposDomiciliosLaboralres.IdTipoDomicilioLaboral 
   INNER JOIN EstablecimientosLaborales ON DomicilioLaboral.IdEstablecimiento = EstablecimientosLaborales.IdEstablecimiento 
   INNER JOIN TipodeHorarios ON DomicilioLaboral.IdTipoHorario = TipodeHorarios.IdTipoHorario 
   Where DomicilioLaboral.IDNroInscripcion ='".$_POST["id"]."' AND DomicilioLaboral.IdItemCuenta='".$_POST["zitem"]."'
   ORDER BY DomicilioLaboral.IdItemCuenta";   

   $query = $connect -> prepare($sql); 
   $query -> execute(); 
   $result=$query->fetchAll(PDO::FETCH_ASSOC);

   foreach($result as $row){

      //$op='<a class="dropdown-item btnBorrar"  zdoc="'.$row['CODBIO'].'"><svg class="feather" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></a>';
      //      "IDNroInscripcion"=>$row['IDNroInscripcion'],

      $op ='<div>
            <a class="dropdown-item btnupdateDomiLab" href="#!" IdItemCuenta="'.$row['IdItemCuenta'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
            <a class="dropdown-item btnBorrarDomiLab" href="#!" IdItemCuenta="'.$row['IdItemCuenta'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
            </div>';

      $data[] = array(
         "IdItemCuenta"=>$row['IdItemCuenta'],
         "TipoDomicilioLaboral"=>$row['TipoDomicilioLaboral'],
         "Establecimiento"=>$row['Establecimiento'],
         "TipoHorario"=>$row['TipoHorario'],
         "Provincia"=>$row['Provincia'],
         "Departamento"=>$row['Departamento'],
         "LocalidadLaboral"=>$row['LocalidadLaboral'],
         "BarrioLaboral"=>$row['BarrioLaboral'],
         "CalleLaboral"=>$row['CalleLaboral'],
         "NroCasaLaboral"=>$row['NroCasaLaboral'],
         "PisoLaboral"=>$row['PisoLaboral'],
         "DeptoLaboral"=>$row['DeptoLaboral'],
         "TelefonoLaboral"=>$row['TelefonoLaboral'],
         "CelularLaboral"=>$row['CelularLaboral'],      
         "HorarioLunes"=>$row['HorarioLunes'],      
         "HorarioMartes"=>$row['HorarioMartes'],      
         "HorarioMiercoles"=>$row['HorarioMiercoles'],      
         "HorarioJueves"=>$row['HorarioJueves'],      
         "HorarioViernes"=>$row['HorarioViernes'],      
         "HorarioSabado"=>$row['HorarioSabado'],      
         "HorarioDomingo"=>$row['HorarioDomingo'],      
         "OtrosHorarios"=>$row['OtrosHorarios'],      
         "LugaresAtencionInteriror"=>$row['LugaresAtencionInteriror'],      
         "HorariosLugaresAtencionInteriror"=>$row['HorariosLugaresAtencionInteriror'],         
         "op"=>$op
         );
      }
   }elseif ($_POST["opcion"] == 3){

      //--------para provincias------------------
      $queryprovi = $connect->prepare("SELECT IDProvincia, Provincia FROM Provincias WHERE Provincia='".$_POST["zIdProvinciaLaboral"]."'");
      $queryprovi->execute();
      $dataprovi = $queryprovi->fetchAll();
      foreach ($dataprovi as $valoresprovi):
         $zidprovi= $valoresprovi["IDProvincia"];
      endforeach;      

      //--------para dpto------------------
      $querydptolab = $connect->prepare("SELECT IDDepartamento, Departamento FROM Departamentos WHERE Departamento='".$_POST["zIdDepartamentoLaboral"]."'");
      $querydptolab->execute();
      $datadptolab = $querydptolab->fetchAll();
      foreach ($datadptolab as $valoresdptolab):
         $ziddptolab= $valoresdptolab["IDDepartamento"];
      endforeach;


      //--------para establecimientos lab------------------
      $queryestab = $connect->prepare(" SELECT IdEstablecimiento, Establecimiento FROM EstablecimientosLaborales WHERE Establecimiento='".$_POST["zIdEstablecimiento"]."'");
      $queryestab->execute();
      $dataestab = $queryestab->fetchAll();
      foreach ($dataestab as $valoresestab):
         $zidEstablecimiento= $valoresestab["IdEstablecimiento"];
      endforeach;      


      //--------para Tipos TipoDomicilioLaboral------------------
      $querytiposdomilab = $connect->prepare("SELECT IdTipoDomicilioLaboral, TipoDomicilioLaboral  FROM TiposDomiciliosLaboralres WHERE TipoDomicilioLaboral='".$_POST["zIdTipoDomicilioLaboral"]."'");
      $querytiposdomilab->execute();
      $datatiposdomilab = $querytiposdomilab->fetchAll();
      foreach ($datatiposdomilab as $valorestiposdomilab):
         $zIdTipoDomicilioLaboral= $valorestiposdomilab["IdTipoDomicilioLaboral"];
      endforeach;      

      //--------para Tipos TipoDomicilioLaboral------------------
      $querytiposh = $connect->prepare("SELECT IdTipoHorario, TipoHorario FROM TipodeHorarios WHERE TipoHorario='".$_POST["zIdTipoHorario"]."'");
      $querytiposh->execute();
      $datatiposh = $querytiposh->fetchAll();
      foreach ($datatiposh as $valorestiposh):
         $zIdTipoHorario= $valorestiposh["IdTipoHorario"];
      endforeach;      
      
      if($zbanderamodifico == "NuevoDomiLab"){

         $sqlmax="SELECT Max(IdItemCuenta) as proximo FROM DomicilioLaboral WHERE IDNroInscripcion ='".$_POST["id"]."'";
         $querymax = $connect -> prepare($sqlmax); 
         $querymax -> execute(); 
         $resultmax=$querymax->fetchAll(PDO::FETCH_ASSOC);
         foreach($resultmax as $rowmax){
            $zproximonro = $rowmax['proximo'];
         }
         $zproximonro ++;
         $fechaRegistro = date("Y-m-d", strtotime(date("Y-m-d H:i:s")));
         $sql = "INSERT INTO DomicilioLaboral (IDNroInscripcion, IdItemCuenta, IdProvinciaLaboral, IdDepartamentoLaboral, LocalidadLaboral, BarrioLaboral, CalleLaboral, NroCasaLaboral, PisoLaboral,
         TelefonoLaboral, CelularLaboral, HorarioLunes, HorarioMartes, HorarioMiercoles, HorarioJueves, HorarioViernes, HorarioSabado,
         OtrosHorarios, LugaresAtencionInteriror, HorariosLugaresAtencionInteriror, IdTipoDomicilioLaboral, IdEstablecimiento, IdTipoHorario, FechaRegistro) 
         VALUES('$idnrosoc', '$zproximonro', '$zidprovi', '$ziddptolab','$zLocalidadDomiLab', '$zBarrioLaboral', '$zCalleLaboral', '$zNroCasaDomiLab', '$zPisoDomiLab',
         '$zTelefonoDomiLab', '$zCelularDomiLab', '$zHorarioLunes', '$zHorarioMartes', '$zHorarioMiercoles', '$zHorarioJueves', '$zHorarioViernes', '$zHorarioSabado',
         '$zAtencionInterior', '$zLugaresAtencionInteriror', '$zHorariosLugaresAtencionInteriror', '$zIdTipoDomicilioLaboral', ' $zidEstablecimiento', '$zIdTipoHorario', '$fechaRegistro')";		

         $query = $connect -> prepare($sql); 
         $query -> execute(); 

      }elseif($zbanderamodifico == "ModificoDomiLab"){
         $fechaRegistro = date("Y-m-d", strtotime(date("Y-m-d H:i:s")));
         $sql="UPDATE DomicilioLaboral 
         SET DomicilioLaboral.IdProvinciaLaboral = '".$zidprovi."', 
         DomicilioLaboral.IdDepartamentoLaboral= '".$ziddptolab."',
         DomicilioLaboral.LocalidadLaboral = '".$zLocalidadDomiLab."', 
         DomicilioLaboral.BarrioLaboral = '".$zBarrioLaboral."', 
         DomicilioLaboral.CalleLaboral = '".$zCalleLaboral."',
         DomicilioLaboral.CelularLaboral = '".$zCelularDomiLab."',
         DomicilioLaboral.FechaRegistro='".$fechaRegistro."', 
         DomicilioLaboral.HorarioLunes='".$zHorarioLunes."' ,
         DomicilioLaboral.HorarioMartes='".$zHorarioMartes."' ,
         DomicilioLaboral.HorarioMiercoles='".$zHorarioMiercoles."' ,
         DomicilioLaboral.HorarioJueves='".$zHorarioJueves."' ,
         DomicilioLaboral.HorarioViernes='".$zHorarioViernes."', 
         DomicilioLaboral.HorarioSabado='".$zHorarioSabado."'
         WHERE DomicilioLaboral.IDNroInscripcion='".$idnrosoc."' AND DomicilioLaboral.IdItemCuenta='".$_POST["zIdItemCuenta"]."'";

         $query = $connect -> prepare($sql); 
         $query -> execute();          
      }


   }

   echo json_encode($data);

?>
