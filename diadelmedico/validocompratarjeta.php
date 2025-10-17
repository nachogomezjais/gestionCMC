<?php 
include("config.php");

$zdni = $_POST["dni"];

 $sql1 = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas WHERE DNI='$zdni'";

 
 $query = $connect -> prepare($sql1); 
 $query -> execute(); 
 
 /*while($result = $query->fetch(PDO::FETCH_OBJ)){
         $data[]=$result;
     }*/
     
 //$cuenta=$query->fetchColumn();
 $cuenta = $query->rowCount();
 //echo $cuenta;
 //echo "<br>";    
 if ($cuenta == 0) {
     //$data = array('1');
     $data = 0;
     echo json_encode($data);
 }else {
     //$data = array('2');
     $data = 1;
     echo json_encode($data);
 }	

 ?>