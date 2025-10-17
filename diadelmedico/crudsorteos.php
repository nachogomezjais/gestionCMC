<?php

include("config.php");   


// $zIDNroInscripcion = (isset($_POST["zIDNroInscripcion"])) ? $_POST["zIDNroInscripcion"] : '';
// $zMatriculaProvincial = (isset($_POST["zMatriculaProvincial"])) ? $_POST["zMatriculaProvincial"] : '';
// $znombres = (isset($_POST["znombres"])) ? $_POST["znombres"] : '';
// $zdni = (isset($_POST["zdni"])) ? $_POST["zdni"] : '';
// $zCelular = (isset($_POST["zCelular"])) ? $_POST["zCelular"] : '';
// $zEmail = (isset($_POST["zEmail"])) ? $_POST["zEmail"] : '';
// $zimportetitular = (isset($_POST["zimportetitular"])) ? $_POST["zimportetitular"] : '';
// $zcantidadtarjetasacomp = (isset($_POST["zcantidadtarjetasacomp"])) ? $_POST["zcantidadtarjetasacomp"] : '';

$data = array(); 

$zopcion = $_POST["opcion"];

//echo $zopcion;

//$zopcion =1;
if ($zopcion==1){ 

    //$sqllistasorteos = "SELECT PremioNro, NroPremio, NombreGanador FROM Sorteos order by PremioNro";

    $sqllistasorteos = "SELECT Sorteos.PremioNro, Sorteos.NroPremio, Sorteos.NombreGanador, PremiosRifa.DetallePremio
    FROM Sorteos JOIN PremiosRifa ON Sorteos.PremioNro=PremiosRifa.PremioNro";	
    $querylistasorteos = $connect -> prepare($sqllistasorteos); 
    $querylistasorteos -> execute(); 

    foreach($querylistasorteos as $row){

    //     "<button class='btn btn-danger btn-circle btn-md'><h4>25</h4></button>"
    //     $zPremiNro =' <a class="dropdown-item btnUpdateEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
    //     <a class="dropdown-item btnBorrarEsp" href="#!" IDEspecialidad="'.$row['IDEspecialidad'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
    //    </div>';

       $zPremiNro ='<button class="btn btn-danger btn-circle btn-md"><h4>'.$row['PremioNro'].'</h4></button>';
       $zNroPremio ='<button class="btn btn-success btn-md"><h3>'.$row['NroPremio'].'</h3></button>';
       $zNombreGanador ='<button class="btn btn-primary btn-md"><h5>'.$row['NombreGanador'].'</h5></button>';
	    $zdetallepremio ='<div class="p-3 mb-2 text-dark">'.$row['DetallePremio'].'</div>';

        $data[] = array(
            "PremioNro"=>$zPremiNro,
            "NroPremio"=>$zNroPremio,
            "NombreGanador"=>$zNombreGanador,
            "DetallePremio"=>$row['DetallePremio']);
    }

    //print json_encode($data);   
    echo json_encode($data);	     
}
    

if ($zopcion==2){ 

    $zpremio = (isset($_POST["zpremio"])) ? $_POST["zpremio"] : '';
    $znropremio = (isset($_POST["znropremio"])) ? $_POST["znropremio"] : '';

    $zganado="Nombre Ganador " . $zpremio;

    $sql = "INSERT INTO Sorteos(PremioNro, NroPremio, NombreGanador) 
    VALUES ('$zpremio','$znropremio','$zganado')";

    $query = $connect -> prepare($sql); 
    $query -> execute(); 

    if ($query->rowCount() > 0){
        $data = 1;
        }else{
        $data = 0;
    }

}

if ($zopcion==3){ 

    $sqlborrarsorteos = "DELETE FROM Sorteos";
    $queryborrarsorteos = $connect -> prepare($sqlborrarsorteos); 
    $queryborrarsorteos -> execute(); 

    if ($queryborrarsorteos->rowCount() > 0){
        $data = 1;
        }else{
        $data = 0;
    }    
    //print json_encode($data);   
    echo json_encode($data);	     
}

//Aqui actualizo los campos nro celular y mail en la tabla LegajoMedico
//$consulta = "UPDATE LegajoMedico SET CelularParticular='$zCelular', EMail='$zEmail' WHERE IDNroInscripcion ='$zIDNroInscripcion'";
//$resultado = $connect -> prepare($consulta); 
//$resultado -> execute(); 

//print json_encode($data, JSON_UNESCAPED_UNICODE);

?>