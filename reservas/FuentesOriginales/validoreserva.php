<?php 
include('config.php');
		$data = array(); // Array donde vamos a guardar los datos
		$sql1="SELECT count(nromesa) as cantidad  FROM Reservas WHERE nromesa='".$_POST["nromesa"]."'";	
		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		
		if ($query->fetchColumn() == 10) {
		    //echo 'mayor a 10';
			$data = array('4');
			echo json_encode($data);
			
		} else{
			$sql1="SELECT COUNT(dni) total FROM Reservas WHERE dni='".$_POST["id"]."'";
							$query = $connect -> prepare($sql1); 
							$query -> execute(); 
							/*while($result = $query->fetch(PDO::FETCH_OBJ)){
									$data[]=$result;
								}*/
							if ($query->fetchColumn() == 0) {
								$data = array('1');
								echo json_encode($data);
							}else {
								$data = array('3');
								echo json_encode($data);
							}	
		}
?>