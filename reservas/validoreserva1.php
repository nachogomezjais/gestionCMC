<?php 

include('config.php');
$data = array(); // Array donde vamos a guardar los datos

$sql1="SELECT count(nromesa) as cantidad  FROM Reservas WHERE nromesa='1'";	

		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		
		 if ($query->fetchColumn() == 2) {
		    echo ' mesa completa';
			$data = array('4');

					echo json_encode($data);			
			
		} else{
			echo ' falta llenar ';
			$data = array('1');

					echo json_encode($data);
		}
		
		

		
		

?>