<?php

include("config.php");   


$zIDNroInscripcion = (isset($_POST["zIDNroInscripcion"])) ? $_POST["zIDNroInscripcion"] : '';
$zMatriculaProvincial = (isset($_POST["zMatriculaProvincial"])) ? $_POST["zMatriculaProvincial"] : '';
$znombres = (isset($_POST["znombres"])) ? $_POST["znombres"] : '';
$zdni = (isset($_POST["zdni"])) ? $_POST["zdni"] : '';
$zCelular = (isset($_POST["zCelular"])) ? $_POST["zCelular"] : '';
$zEmail = (isset($_POST["zEmail"])) ? $_POST["zEmail"] : '';
$zimportetitular = (isset($_POST["zimportetitular"])) ? $_POST["zimportetitular"] : '';
$zcantidadtarjetasacomp = (isset($_POST["zcantidadtarjetasacomp"])) ? $_POST["zcantidadtarjetasacomp"] : '';
$zimportetarjetaacomp = (isset($_POST["zimportetarjetaacomp"])) ? $_POST["zimportetarjetaacomp"] : '';
$zimportetotal = (isset($_POST["zimportetotal"])) ? $_POST["zimportetotal"] : '';

/*Datos Acompañantes*/
// $znombreacomp1 = (isset($_POST["znombreacomp1"])) ? $_POST["znombreacomp1"] : '';
// $zdniacomp1 = (isset($_POST["zdniacomp1"])) ? $_POST["zdniacomp1"] : '';

// $znombreacomp2 = (isset($_POST["znombreacomp2"])) ? $_POST["znombreacomp2"] : '';
// $zdniacomp2 = (isset($_POST["zdniacomp2"])) ? $_POST["zdniacomp2"] : '';

// $znombreacomp3 = (isset($_POST["znombreacomp3"])) ? $_POST["znombreacomp3"] : '';
// $zdniacomp3 = (isset($_POST["zdniacomp3"])) ? $_POST["zdniacomp3"] : '';

// $znombreacomp4 = (isset($_POST["znombreacomp4"])) ? $_POST["znombreacomp4"] : '';
// $zdniacomp4 = (isset($_POST["zdniacomp4"])) ? $_POST["zdniacomp4"] : '';

// $znombreacomp5 = (isset($_POST["znombreacomp5"])) ? $_POST["znombreacomp5"] : '';
// $zdniacomp5 = (isset($_POST["zdniacomp5"])) ? $_POST["zdniacomp5"] : '';

for ($i=0; $i<6; $i++) {
    $d=rand(1,30)%2;
	 $z= $d ? chr(rand(65,90)) : chr(rand(48,57));
	 //echo $z;
}
	//$codigoreserva=$z;
	
$codigoreserva =rand(1, 999999);

$sql = "INSERT INTO ventastarjetasasado( IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantidadTitular, importetitular, cantAcomp, importeAcomp, importetotal, codigoreserva) 
VALUES ('$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$zCelular','$zEmail','1','$zimportetitular','$zcantidadtarjetasacomp', '$zimportetarjetaacomp', '$zimportetotal', '$codigoreserva')";

$query = $connect -> prepare($sql); 
$query -> execute(); 

if ($query->rowCount() > 0){
    $data = 1;
    }else{
    $data = 0;
}

// $sqlventas = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas WHERE IDNroInscripcion='$zIDNroInscripcion'";

// $queryventas = $connect -> prepare($sqlventas); 
// $queryventas -> execute(); 
// $result=$queryventas->fetchAll();

// foreach($result as $row){
// 	$zNroTarjeta=$row['id'] ;
// }   

// if ($znombreacomp1 <> null ) {
//     $sqlacomp = "INSERT INTO ventastarjetasdetalle(nrotarjeta, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, NombreAcomp, DNIAcomp, importeAcomp) 
//     VALUES ('$zNroTarjeta', '$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$znombreacomp1','$zdniacomp1','$zimportetarjetaacomp')";
    
//     $queryacomp = $connect -> prepare($sqlacomp); 
//     $queryacomp -> execute(); 
// }

// if ($znombreacomp2 <> null ) {
//     $sqlacomp = "INSERT INTO ventastarjetasdetalle(nrotarjeta, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, NombreAcomp, DNIAcomp, importeAcomp) 
//     VALUES ('$zNroTarjeta', '$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$znombreacomp2','$zdniacomp2','$zimportetarjetaacomp')";
    
//     $queryacomp = $connect -> prepare($sqlacomp); 
//     $queryacomp -> execute(); 
// }

// if ($znombreacomp3 <> null ) {
//     $sqlacomp = "INSERT INTO ventastarjetasdetalle(nrotarjeta, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, NombreAcomp, DNIAcomp, importeAcomp) 
//     VALUES ('$zNroTarjeta', '$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$znombreacomp3','$zdniacomp3','$zimportetarjetaacomp')";
    
//     $queryacomp = $connect -> prepare($sqlacomp); 
//     $queryacomp -> execute(); 
// }

// if ($znombreacomp4 <> null ) {
//     $sqlacomp = "INSERT INTO ventastarjetasdetalle(nrotarjeta, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, NombreAcomp, DNIAcomp, importeAcomp) 
//     VALUES ('$zNroTarjeta', '$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$znombreacomp4','$zdniacomp4','$zimportetarjetaacomp')";
    
//     $queryacomp = $connect -> prepare($sqlacomp); 
//     $queryacomp -> execute(); 
// }

// if ($znombreacomp5 <> null ) {
//     $sqlacomp = "INSERT INTO ventastarjetasdetalle(nrotarjeta, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, NombreAcomp, DNIAcomp, importeAcomp) 
//     VALUES ('$zNroTarjeta', '$zIDNroInscripcion','$zMatriculaProvincial','$znombres','$zdni','$znombreacomp5','$zdniacomp5','$zimportetarjetaacomp')";
    
//     $queryacomp = $connect -> prepare($sqlacomp); 
//     $queryacomp -> execute(); 
// }

//Aqui actualizo los campos nro celular y mail en la tabla LegajoMedico
$consulta = "UPDATE LegajoMedico SET CelularParticular='$zCelular', EMail='$zEmail' WHERE IDNroInscripcion ='$zIDNroInscripcion'";
$resultado = $connect -> prepare($consulta); 
$resultado -> execute(); 

print json_encode($data, JSON_UNESCAPED_UNICODE);

?>