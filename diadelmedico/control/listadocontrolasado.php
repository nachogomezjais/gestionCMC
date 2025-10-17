<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos
		//$sql1 = "DELETE FROM Reservas WHERE codigoreserva='".$_POST["codigoreserva"]."'";

		//$sql1 = "SELECT id FROM ventastarjetas";

        $sql1 = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, 
        cantidadTitular, importetitular, cantAcomp, importeAcomp, (cantidadTitular + cantAcomp) as cantpersonas  , importetotal, codigoreserva,FechaRegistro FROM ventastarjetasasado";


        $query = $connect -> prepare($sql1); 
        $query -> execute(); 
        $result=$query->fetchAll();

        foreach($result as $row){
            $FechaRegistro = date("Y-m-d", strtotime($row['FechaRegistro']));
            
            //<a class="dropdown-item btnVerTarjeta" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Ver Tarjeta</a>

            $op ='<div>
            <a class="dropdown-item btnVerTarjetaAsado" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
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