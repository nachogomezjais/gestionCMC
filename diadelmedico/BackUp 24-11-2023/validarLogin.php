<?php
session_start();

include("config.php");   
include("mcript.php");

 $zinputdni = (isset($_POST["zinputdni"])) ? $_POST["zinputdni"] : '';
 $zinputPassword = (isset($_POST["zinputPassword"])) ? $_POST["zinputPassword"] : '';
 
function Decodec($txtData){
    //echo $txtData;
    // echo "<br>";
     $log=strlen($txtData);
     //echo $log;
     //echo "<br>";
     $cadenaf="";
     for ($i=0; $i<$log; $i++){
          $str= substr($txtData, $i, 1);
          $cadena=ord($str);
          $cadena=chr($cadena-14);
          $cadenaf= $cadenaf . $cadena;
     }
    // echo "La clave es: " . $cadenaf;
     return $cadenaf;
 }
 
 //$zinputPassword="1234";
 //echo  $zinputPassword;
 //$zinputdni='10376977';
 //$zinputdni='29757572';

 //$zinputdni='10877857';

$data = array(); // Array donde vamos a guardar los datos
$sql="SELECT NRODOC, NOMBRE, MATRICU, CODBIO, password FROM bioquimicos WHERE NRODOC = '$zinputdni'  AND rol='Auditor'";

$query = $connect -> prepare($sql); 
$query -> execute(); 
$result=$query->fetchAll(PDO::FETCH_ASSOC);


// echo " No of records = ".count($result);
// echo "<br>";

//$nroregistros=count($result);

//echo " No of records = ".$nroregistros;
//echo "<br>";

if (count($result) > 0 ){
    
    foreach($result as $row){
   
        $data[] = array(
           "NRODOC"=>$row['NRODOC'],
           "NOMBRE"=>trim($row['NOMBRE']),
           "MATRICU"=>$row['MATRICU'],
           "CODBIO"=>$row['CODBIO'],
           "password"=>$row['password'],
           );
     }

     $zclave=Decodec($row['password']);

     $_SESSION['usuario'] = $row['NOMBRE'];
     
     
     if (strcmp($zinputPassword, $zclave) === 0) {
         //echo "Son iguales";
         echo json_encode(1);
     
     } else {
         //echo "No son iguales";
         echo json_encode(0);
     }

}  else {
    //echo " Cantidad de = ".$nroregistros;
    echo json_encode(0);
};



//    echo json_encode($data);
 
?>