<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos
		//$sql1 = "DELETE FROM Reservas WHERE codigoreserva='".$_POST["codigoreserva"]."'";

		//$sql1 = "SELECT id FROM ventastarjetas";

        $sql1 = "SELECT Sum(cantidadTitular + cantAcomp) as cantidadpersonas FROM ventastarjetasasado";


        $query = $connect -> prepare($sql1); 
        $query -> execute(); 
        $result=$query->fetchAll();

        foreach($result as $row){
            $cuenta=$row['cantidadpersonas'] ;
        } 

        //$cuenta = $query->rowCount();
        //echo $cuenta;
        //echo "<br>";    
        if ($cuenta >= 200) {
            //$data = array('1');
            $data = 1;
            echo json_encode($data);
        }else {
            //$data = array('2');
            $data = 2;
            echo json_encode($data);
        }	

?>