<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos
		$sql1 = "DELETE FROM DomicilioLaboral Where IDNroInscripcion ='".$_POST["znro"]."' AND IdItemCuenta='".$_POST["zitem"]."'";
		$query = $connect -> prepare($sql1); 
		$query->execute();
        
        

		//print("Devolver el n�mero de filas que fueron eliminadas:\n");
		$cuenta = $query->rowCount();
		//print("Eliminadas $cuenta filas.\n");
		
		//echo '<br>';
		if ($cuenta ==0) {
			$response['status']  = 'error';
			$response['message'] = 'No se pudo eliminar el registro, por favor verifique...';
			} else {
			$response['status']  = 'success';
			$response['message'] = 'Registro eliminado correctamente...';
			
		}
		echo json_encode($response);		
		
?>