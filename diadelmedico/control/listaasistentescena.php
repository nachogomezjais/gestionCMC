<?php
    include("config.php");   
    $data = array(); // Array donde vamos a guardar los datos
    $sql = "SELECT ventastarjetas.id, ventastarjetas.IDNroInscripcion, ventastarjetas.MatriculaProvincial, ventastarjetas.Nombre, 
    ventastarjetas.DNI, ventastarjetasdetalle.NombreAcomp, ventastarjetasdetalle.DNIAcomp, ventastarjetas.cantidadTitular, ventastarjetas.cantAcomp
    FROM ventastarjetas LEFT JOIN ventastarjetasdetalle ON ventastarjetas.id = ventastarjetasdetalle.nrotarjeta
    ORDER BY ventastarjetas.Nombre";

    $query = $connect -> prepare($sql); 
    $query -> execute(); 
    
    $result=$query->fetchAll();
    
    foreach($result as $row){
        $data[] = array(
			"id"=>$row['id'],
			"IDNroInscripcion"=>$row['IDNroInscripcion'],
			"MatriculaProvincial"=>$row['MatriculaProvincial'],
			"Nombre"=>$row['Nombre'],
            "DNI"=>$row['DNI'],
            "NombreAcomp"=>$row['NombreAcomp'],
            "DNIAcomp"=>$row['DNIAcomp'],
            "cantidadTitular"=>$row['cantidadTitular'],
			"cantAcomp"=>$row['cantAcomp']
			);
		}
		echo json_encode($data); 
?> 

