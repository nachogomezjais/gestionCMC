<?php   
include("config.php");
 $variable=$_POST['IDNroInscripcioncena']; 
 //$variable=1806;

 $data = array(); // Array donde vamos a guardar los datos

 $sql1="SELECT NombreAcomp, DNIAcomp, FechaNacAcomp  FROM ventastarjetasdetalle WHERE 
 IDNroInscripcion ='$variable' ORDER BY  NombreAcomp ASC";

 $query = $connect -> prepare($sql1); 
 $query -> execute(); 
 $result=$query->fetchAll();

 foreach($result as $row){
    $FechaNacAcomp = date("Y-m-d", strtotime($row['FechaNacAcomp']));

    $data[] = array(
        "NombreAcomp"=>$row['NombreAcomp'],
        "DNIAcomp"=>$row['DNIAcomp'],
        "FechaNacAcomp"=> $FechaNacAcomp
        );

} 

 echo json_encode($data);
?>