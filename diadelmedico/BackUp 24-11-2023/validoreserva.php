<?php 
include('config.php');
		$data = array(); // Array donde vamos a guardar los datos
		$sql1="SELECT count(nromesa) as cantidad  FROM Reservas WHERE nromesa='".$_POST["nromesa"]."'";	
		//$sql1="SELECT count(nromesa) as cantidad  FROM Reservas WHERE nromesa='10'";	
		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		
		
		$cuenta = $query ->fetchColumn();
		//echo $cuenta;
		
		if ($cuenta >= 10) {
		    //echo 'mayor a 10';
			$data = array('4');
			echo json_encode($data);
			
		} else{
			$sql1="SELECT COUNT(dni) total FROM Reservas WHERE dni='".$_POST["id"]."'";
			//$sql1="SELECT COUNT(dni) total FROM Reservas WHERE dni='20308151'";
							$query = $connect -> prepare($sql1); 
							$query -> execute(); 
							/*while($result = $query->fetch(PDO::FETCH_OBJ)){
									$data[]=$result;
								}*/
								
							$cuentadni=$query->fetchColumn();	
							
							//echo $cuentadni;
							
							if ($cuentadni == 0) {
								$data = array('1');
								echo json_encode($data);
							}else {
								$data = array('3');
								echo json_encode($data);
							}	
		}
?>