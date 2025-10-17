<?php
session_start();
include("config.php");   
$data = array(); // Array donde vamos a guardar los datos
$sql="SELECT LegajoMedico.MatriculaProvincial, LegajoMedico.IDNroInscripcion, LegajoMedico.Nombre, LegajoMedico.FechaNac, YEAR(Now()) 
- YEAR(LegajoMedico.FechaNac) AS Edad, LegajoMedico.NacidoEn, LegajoMedico.LugarOrigen, TablaLugarOrigen.Descripcion as LugarOrig, LegajoMedico.IdEstadoCivil, EstadosCiviles.EstadoCivil, 
LegajoMedico.Sexo, LegajoMedico.TipoDoc, LegajoMedico.Documento, LegajoMedico.idNacionalidad, Nacionalidades.Nacionalidad, LegajoMedico.idProvincia, 
Provincias.Provincia, LegajoMedico.IDDepartamento, Departamentos.Departamento, LegajoMedico.Localidad, LegajoMedico.BarrioParticular, 
LegajoMedico.CalleParticular, LegajoMedico.NroCasaParticular, LegajoMedico.PisoParticular, LegajoMedico.DeptoParticular, LegajoMedico.CodigoPostalParticular, 
LegajoMedico.TelefonoParticular, LegajoMedico.CelularParticular, LegajoMedico.EMail, LegajoMedico.FechaInscripcion, LegajoMedico.MatriculaNacional, 
LegajoMedico.TipoSocio, TipodeMedicos.Descripcion As TipoSoc, LegajoMedico.Responsable, LegajoMedico.FechaBaja, LegajoMedico.MotivoBaja, LegajoMedico.NroIngBto, 
LegajoMedico.IDCondicionIVA, CondicionIVA.Condicion, LegajoMedico.SocioEmpleador, LegajoMedico.Cuit, LegajoMedico.IdIva,  Iva.DescripcionIVA, LegajoMedico.Titulo, 
LegajoMedico.IDEspecialidadPrincipal, Especialidades.Descripcion AS EspecPrincipal, LegajoMedico.FechaRecibido, LegajoMedico.Categoria, 
LegajoMedico.IDUniversidad, Universidades.Universidad, LegajoMedico.Facultad, LegajoMedico.IDProvinciaRecibido, LegajoMedico.NroAnsal, 
LegajoMedico.NroAnsal1, LegajoMedico.PrestadorPami, LegajoMedico.EstadoRojo
FROM LegajoMedico INNER JOIN
TipodeMedicos ON LegajoMedico.TipoSocio = TipodeMedicos.TipoMedicos INNER JOIN
Departamentos ON LegajoMedico.IDDepartamento = Departamentos.IDDepartamento INNER JOIN
EstadosCiviles ON LegajoMedico.IdEstadoCivil = EstadosCiviles.IdEstadoCivil INNER JOIN
Nacionalidades ON LegajoMedico.idNacionalidad = Nacionalidades.idNacionalidad INNER JOIN
Provincias ON LegajoMedico.idProvincia = Provincias.IDProvincia LEFT JOIN
CondicionIVA ON LegajoMedico.IDCondicionIVA = CondicionIVA.IDCondicionIVA LEFT JOIN 
Iva ON LegajoMedico.IdIva = Iva.IdIva INNER JOIN 
Especialidades ON LegajoMedico.IDEspecialidadPrincipal = Especialidades.IDEspecialidad INNER JOIN
Universidades ON LegajoMedico.IDUniversidad = Universidades.IDUniversidad LEFT JOIN 
TablaLugarOrigen ON LegajoMedico.LugarOrigen = TablaLugarOrigen.LugarOrigen
WHERE LegajoMedico.IDNroInscripcion ='".$_SESSION['idusuario']."'";

//WHERE LegajoMedico.MatriculaProvincial ='".$_SESSION['idusuario']."'";


$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row){

   //$op='<a class="dropdown-item btnBorrar"  zdoc="'.$row['CODBIO'].'"><svg class="feather" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></a>';

   $fechaNac = date("Y-m-d", strtotime($row['FechaNac']));
   $fechaInscrip = date("Y-m-d", strtotime($row['FechaInscripcion']));
   $fechaRecibido = date("Y-m-d", strtotime($row['FechaRecibido']));
   
   $data[] = array(
      "IDNroInscripcion"=>$row['IDNroInscripcion'],
      "Nombre"=>trim($row['Nombre']),
      "FechaNac"=>$fechaNac,
      "NacidoEn"=>$row['NacidoEn'],
      "LugarOrig"=>$row['LugarOrig'],
      "EstadoCivil"=>$row['EstadoCivil'],
      "Sexo"=>$row['Sexo'],
      "TipoDoc"=>$row['TipoDoc'],
      "Documento"=>$row['Documento'],
      "Nacionalidad"=>$row['Nacionalidad'],
      "Provincia"=>$row['Provincia'],
      "Departamento"=>$row['Departamento'],
      "Localidad"=>$row['Localidad'],
      "BarrioParticular"=>$row['BarrioParticular'],
      "CalleParticular"=>$row['CalleParticular'],
      "NroCasaParticular"=>$row['NroCasaParticular'],
      "PisoParticular"=>$row['PisoParticular'],
      "DeptoParticular"=>$row['DeptoParticular'],
      "CodigoPostalParticular"=>$row['CodigoPostalParticular'],
      "TelefonoParticular"=>$row['TelefonoParticular'],
      "CelularParticular"=>$row['CelularParticular'],
      "EMail"=>$row['EMail'],
      "FechaInscripcion"=>$fechaInscrip,
      "MatriculaProvincial"=>$row['MatriculaProvincial'],
      "MatriculaNacional"=>$row['MatriculaNacional'],
      "TipoSoc"=>$row['TipoSoc'],
      "Responsable"=>$row['Responsable'],
      "FechaBaja"=>$row['FechaBaja'],
      "MotivoBaja"=>$row['MotivoBaja'],
      "NroIngBto"=>$row['NroIngBto'],
      "Condicion"=>trim($row['Condicion']),
      "Cuit"=>$row['Cuit'],
      "DescripcionIVA"=>trim($row['DescripcionIVA']),
      "Titulo"=>trim($row['Titulo']),
      "EspecPrincipal"=>trim($row['EspecPrincipal']),
      "FechaRecibido"=> $fechaRecibido,
      "Categoria"=>trim($row['Categoria']),
      "Universidad"=>trim($row['Universidad']),
      "Facultad"=>trim($row['Facultad']),   
      "NroAnsal"=>trim($row['NroAnsal']),   
      "NroAnsal1"=>$row['NroAnsal1'],   
      "PrestadorPami"=>trim($row['PrestadorPami']),
      "EstadoRojo"=>trim($row['EstadoRojo']),
      );
   }

   $_SESSION['idusuario'] = $row['IDNroInscripcion'];
   $_SESSION['nombreusuario'] = $row['Nombre'];

   echo json_encode($data);

?>