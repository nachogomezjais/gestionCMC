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
            $op ='<div>
            <a class="dropdown-item btnVerTarjetaCena" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
            <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0"/>
            <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7"/>
            </svg></a>
            </div>';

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
                "op"=>$op
                );

        } 

         echo json_encode($data);
?>