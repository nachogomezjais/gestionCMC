<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos
		//$sql1 = "DELETE FROM Reservas WHERE codigoreserva='".$_POST["codigoreserva"]."'";

		//$sql1 = "SELECT id FROM ventastarjetas";

        $sql1 = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, 
        cantidadTitular, importetitular, cantAcomp, importeAcomp, (cantidadTitular + cantAcomp) as cantpersonas, importetotal, codigoreserva, 
        FechaRegistro FROM ventastarjetas";


        $query = $connect -> prepare($sql1); 
        $query -> execute(); 
        $result=$query->fetchAll();

        foreach($result as $row){
            $FechaRegistro = date("Y-m-d", strtotime($row['FechaRegistro']));
            $data[] = array(
                "id"=>$row['id'],
                "IDNroInscripcion"=>$row['IDNroInscripcion'],
                "MatriculaProvincial"=>$row['MatriculaProvincial'],
                "Nombre"=>trim($row['Nombre']),
                "DNI"=>$row['DNI'],
                "nrocelular"=>$row['nrocelular'],
                "mail"=>$row['mail'],
                "cantidadTitular"=>$row['cantidadTitular'],
                "importetitular"=>$row['importetitular'],
                "cantAcomp"=>$row['cantAcomp'],
                "importeAcomp"=>$row['importeAcomp'],
                "cantpersonas"=>$row['cantpersonas'],                
                "importetotal"=>$row['importetotal'],
                "codigoreserva"=>$row['codigoreserva'],
                "FechaRegistro"=> $FechaRegistro,
                );

        } 

         echo json_encode($data);
?>