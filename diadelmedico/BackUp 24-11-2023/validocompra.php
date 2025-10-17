<?php 
include("config.php");

        $zIDNroInscripcion = (isset($_POST["zIDNroInscripcion"])) ? $_POST["zIDNroInscripcion"] : '';

        $zopcion = $_POST["opcion"];

		$data = array(); // Array donde vamos a guardar los datos
		//$sql1 = "DELETE FROM Reservas WHERE codigoreserva='".$_POST["codigoreserva"]."'";

		//$sql1 = "SELECT id FROM ventastarjetas";

        //$zIDNroInscripcion =2233;
        //$zopcion=2;

        if ($zopcion == 1){
            $sql1 = "SELECT id, IDNroInscripcion, MatriculaProvincial, Nombre, DNI, nrocelular, mail, cantAcomp FROM ventastarjetas WHERE IDNroInscripcion='$zIDNroInscripcion'";
        }
        
        if ($zopcion == 2){
            $sql1 = "SELECT id, IDNroInscripcion, MatriculaProvincial FROM ventastarjetasasado WHERE IDNroInscripcion='$zIDNroInscripcion'";
        }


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