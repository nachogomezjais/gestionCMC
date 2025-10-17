<?php

include("config.php");  

//echo $_POST["id"];
//echo $_POST["znombre"];

//$zlg=trim($_POST["zlugarorigen"]);

//--------para lugar origen------------------
if (trim($_POST["zlugarorigen"]) == 'Capital'){
    $zlugar=0;
}elseif(trim($_POST["zlugarorigen"]) == 'Interior'){
    $zlugar=1;
} 

//--------para lugar estado civiles------------------
if (trim($_POST["zestadocivil"]) == 'Casado/a'){
    $zestcivil=1;
}elseif(trim($_POST["zestadocivil"]) == 'Soltero/a'){
    $zestcivil=2;
}elseif(trim($_POST["zestadocivil"]) == 'Divorciado/a'){
    $zestcivil=3;
}elseif(trim($_POST["zestadocivil"]) == 'Viudo/a'){
    $zestcivil=4;        
} 

//--------para lugar origen------------------
if (trim($_POST["znacionalidad"]) == 'Argentina'){
    $znacionalidad=1;
}elseif(trim($_POST["znacionalidad"]) == 'Extranjera'){
    $znacionalidad=2;
} 

//--------para provincias------------------
$queryprovi = $connect->prepare("SELECT IDProvincia, Provincia FROM Provincias WHERE Provincia='".$_POST["zprovincia"]."'");
$queryprovi->execute();
$dataprovi = $queryprovi->fetchAll();
foreach ($dataprovi as $valoresprovi):
   $zidprovi= $valoresprovi["IDProvincia"];
endforeach;

//--------para dpto------------------
$querydpto = $connect->prepare("SELECT IDDepartamento, Departamento FROM Departamentos WHERE Departamento='".$_POST["zdpto"]."'");
$querydpto->execute();
$datadpto = $querydpto->fetchAll();
foreach ($datadpto as $valoresdpto):
   $ziddpto= $valoresdpto["IDDepartamento"];
endforeach;

//--------para tipo de socios------------------
$querytiposocio = $connect->prepare("SELECT TipoMedicos, Descripcion FROM TipodeMedicos WHERE Descripcion='".$_POST["ztiposocio"]."'");
$querytiposocio->execute();
$datatiposocio = $querytiposocio->fetchAll();
foreach ($datatiposocio as $valorestiposocio):
   $ztiposoc= $valorestiposocio["TipoMedicos"];
endforeach;

//--------para condicion iva------------------
$queryiva = $connect->prepare("SELECT IDCondicionIVA, Condicion, Gupo FROM CondicionIVA WHERE Condicion='".$_POST["znroimpg"]."'");
$queryiva->execute();
$dataiva = $queryiva->fetchAll();
foreach ($dataiva as $valoresiva):
   $ztipoiva= $valoresiva["IDCondicionIVA"];
endforeach;

//--------para Tabla iva------------------
$querycondiva = $connect->prepare("SELECT IdIva, DescripcionIVA FROM Iva WHERE DescripcionIVA='".$_POST["zcondiva"]."'");
$querycondiva->execute();
$datacondiva = $querycondiva->fetchAll();
foreach ($datacondiva as $valorescondiva):
   $zcondiva= $valorescondiva["IdIva"];
endforeach;

//--------para especialidad------------------
$queryesp = $connect->prepare("SELECT IDEspecialidad, Descripcion FROM Especialidades WHERE Descripcion='".$_POST["zesp"]."'");
$queryesp->execute();
$dataesp = $queryesp->fetchAll();
foreach ($dataesp as $valoresesp):
   $zcodigoesp= $valoresesp["IDEspecialidad"];
endforeach;

//--------para especialidad------------------
$queryuniversidad = $connect->prepare("SELECT IDUniversidad, Universidad FROM Universidades WHERE Universidad='".$_POST["zuniversidad"]."'");
$queryuniversidad->execute();
$datauniv = $queryuniversidad->fetchAll();
foreach ($datauniv as $valoruniv):
    $ziduniversidad= $valoruniv["IDUniversidad"];
endforeach;

date_default_timezone_set("America/Argentina/Buenos_Aires");	
$fechaRegistro= date("Y-m-d H:i:s");
    
$sql="UPDATE  LegajoMedico  
SET LegajoMedico.Nombre='".$_POST["znombre"]."',
    LegajoMedico.FechaNac='".$_POST["zfechanac"]."',
    LegajoMedico.NacidoEn='".$_POST["znacidoen"]."',
    LegajoMedico.LugarOrigen='".$zlugar."',
    LegajoMedico.IdEstadoCivil='".$zestcivil."',
    LegajoMedico.Sexo='".$_POST["zsexo"]."',
    LegajoMedico.Documento='".$_POST["zdni"]."',
    LegajoMedico.idNacionalidad='".$znacionalidad."',
    LegajoMedico.idProvincia='".$zidprovi."',
    LegajoMedico.IDDepartamento='".$ziddpto."',
    LegajoMedico.Localidad='".$_POST["zlocalidad"]."',
    LegajoMedico.BarrioParticular='".$_POST["zbarrio"]."',
    LegajoMedico.CalleParticular='".$_POST["zcalle"]."',
    LegajoMedico.NroCasaParticular='".$_POST["znrocasa"]."',
    LegajoMedico.PisoParticular='".$_POST["zpiso"]."', 
    LegajoMedico.DeptoParticular='".$_POST["zdptocasa"]."', 
    LegajoMedico.CodigoPostalParticular='".$_POST["zcp"]."',
    LegajoMedico.TelefonoParticular='".$_POST["ztelefono"]."', 
    LegajoMedico.CelularParticular='".$_POST["zCelular"]."', 
    LegajoMedico.EMail='".$_POST["zEmail"]."',
    LegajoMedico.FechaInscripcion='".$_POST["zfechainscripcion"]."', 
    LegajoMedico.MatriculaProvincial='".$_POST["zmp"]."', 
    LegajoMedico.MatriculaNacional='".$_POST["zmpnac"]."', 
    LegajoMedico.TipoSocio='".$ztiposoc."',
    LegajoMedico.Responsable='".$_POST["zmedicoresp"]."', 
    LegajoMedico.FechaBaja='".$_POST["zfechabaja"]."', 
    LegajoMedico.MotivoBaja='".$_POST["zmotivobaja"]."',
    LegajoMedico.NroIngBto='".$_POST["znroingbto"]."', 
    LegajoMedico.IDCondicionIVA='".$ztipoiva."',
    LegajoMedico.CUIT='".$_POST["zcuit"]."',
    LegajoMedico.IdIva='".$zcondiva."',
    LegajoMedico.Titulo='".$_POST["ztitulo"]."', 
    LegajoMedico.IDEspecialidadPrincipal='".$zcodigoesp."',
    LegajoMedico.FechaRecibido='".$_POST["zfecharecibido"]."',  
    LegajoMedico.Categoria='".$_POST["zcategoria"]."',
    LegajoMedico.IDUniversidad='".$ziduniversidad."',
    LegajoMedico.Facultad='".$_POST["zfacultad"]."',
    LegajoMedico.NroAnsal='".$_POST["znrosupintsalud"]."', 
    LegajoMedico.NroAnsal1='".$_POST["zfechavennrosupintsalud"]."',  
    LegajoMedico.PrestadorPami='".$_POST["zprestadorpami"]."',  
    LegajoMedico.FechaRegistro='".$fechaRegistro."'  
WHERE LegajoMedico.IDNroInscripcion= '".$_POST["id"]."'";


$query = $connect -> prepare($sql); 
$query -> execute(); 

//$result=$query->fetchAll(PDO::FETCH_ASSOC);


include("datos.php");  

?>