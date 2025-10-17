<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos
		//$sql1 = "DELETE FROM Reservas WHERE codigoreserva='".$_POST["codigoreserva"]."'";

		$sql1 = "DELETE FROM ventastarjetas WHERE IDNroInscripcion='".$_POST["zIDNroInscripcion"]."' and codigoreserva='".$_POST["codigoreserva"]."'";

		$query = $connect -> prepare($sql1); 
		$query->execute();
		
		$sql2 = "DELETE FROM ventastarjetasdetalle WHERE IDNroInscripcion='".$_POST["zIDNroInscripcion"]."'";

		$query2 = $connect -> prepare($sql2); 
		$query2->execute();


		//print("Devolver el n�mero de filas que fueron eliminadas:\n");
		$cuenta = $query->rowCount();
		//print("Eliminadas $cuenta filas.\n");
		
		//echo '<br>';
		if ($cuenta ==0) {
			$response['status']  = 'error';
			$response['message'] = 'No se pudo eliminar la compra, por favor verifique su c&oacutedigo de compra...';
			} else {
			$response['status']  = 'success';
			$response['message'] = 'Compra eliminada correctamente...';
			
		}
		echo json_encode($response);		
		
?>