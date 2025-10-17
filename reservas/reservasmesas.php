
<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos

		/*$sql1 = "SELECT id, nromesa, capacidad, ocupadas, libres FROM TablaMesas 
		ORDER BY nromesa";*/
		$sql1 = "SELECT id, Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		$result=$query->fetchAll(PDO::FETCH_ASSOC);
		
		//var_dump($result);
		
		foreach($result as $row){
			if ($row['Columna1']){
			    $nromesa1=$row['Columna1'];
				//echo $nromesa1;
					$C1="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa1."</h4></button>";		
					$sql = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
							GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa1."')) ORDER BY Reservas.nromesa";
					foreach ($connect->query($sql) as $row1) {
							$nromesa1=$row1['nromesa'];
							$cantidad1=$row1['CuentaDenromesa'];
							if ($cantidad1 ==0) {
									$C1="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa1."</h4></button>";
							}else if ($cantidad1 >= 1 and $cantidad1 <= 9 ) {
									$C1="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa1."</h4></button>";
							}else if ($cantidad1 ==10 ) {
									$C1="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa1."</h4></button>";
							}
							}
							//echo $C1;
							
										
			}
			//echo '<br>';
			
			if ($row['Columna2']){
			   /*if(!is_null($row['Columna2'])){
			       echo 'nulo';
				}else{
				   echo 'nulo';
				}*/	
			   
			    $nromesa2=$row['Columna2'];
				//echo $nromesa2;
					$C2="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa2."</h4></button>";		
					$sql2 = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
							GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa2."')) ORDER BY Reservas.nromesa";
					foreach ($connect->query($sql2) as $row2) {
							$nromesa2=$row2['nromesa'];
							$cantidad2=$row2['CuentaDenromesa'];
							if ($cantidad2 ==0) {
									$C2="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa2."</h4></button>";
							}else if ($cantidad2 >= 1 and $cantidad2 <= 9 ) {
									$C2="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa2."</h4></button>";
							}else if ($cantidad2 ==10 ) {
									$C2="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa2."</h4></button>";
							}
							}
							//echo $C2;			
			}else{
			   $C2="<button class='btn btn-success btn-circle btn-md'><h4> </h4></button>";
			}			
			//echo '<br>';
			
			if ($row['Columna3']){
			    $nromesa3=$row['Columna3'];
				//echo $nromesa3;
					$C3="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa3."</h4></button>";		
					$sql3 = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
							GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa3."')) ORDER BY Reservas.nromesa";
					foreach ($connect->query($sql3) as $row3) {
							$nromesa3=$row3['nromesa'];
							$cantidad3=$row3['CuentaDenromesa'];
							if ($cantidad3 ==0) {
									$C3="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa3."</h4></button>";
							}else if ($cantidad3 >= 1 and $cantidad3 <= 9 ) {
									$C3="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa3."</h4></button>";
							}else if ($cantidad3 ==10 ) {
									$C3="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa3."</h4></button>";
							}
							}
							//echo $C3;			
				
			}else{
			   $C3="<button class='btn btn-success btn-circle btn-md'><h4> </h4></button>";
			}	
			
			//echo '<br>';
			
			if ($row['Columna4']){
			    $nromesa4=$row['Columna4'];
				//echo $nromesa4;
					$C4="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa4."</h4></button>";		
					$sql4 = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
							GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa4."')) ORDER BY Reservas.nromesa";
					foreach ($connect->query($sql4) as $row4) {
							$nromesa4=$row4['nromesa'];
							$cantidad4=$row4['CuentaDenromesa'];
							if ($cantidad4 ==0) {
									$C4="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa4."</h4></button>";
							}else if ($cantidad4 >= 1 and $cantidad4 <= 9 ) {
									$C4="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa4."</h4></button>";
							}else if ($cantidad4 ==10 ) {
									$C4="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa4."</h4></button>";
							}
							
							}
							//echo $C4;				
			}else{
			   $C4="<button class='btn btn-success btn-circle btn-md'><h4> </h4></button>";
			}	
					
			//echo '<br>';
			if ($row['Columna1']==1 or $row['Columna1']==2 or $row['Columna1']==3 or $row['Columna1']==4){
							$C1="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna1']."</h4></button>";
							$C2="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna2']."</h4></button>";
							$C3="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna3']."</h4></button>";
							$C4="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna4']."</h4></button>";
							
			}
			
			if ($row['Columna2']==5 or $row['Columna2']==6 ){
				$C1="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna1']."</h4></button>";
				$C2="<button class='btn btn-primary btn-circle btn-md'><h4>".$row['Columna2']."</h4></button>";
			}




			$data[] = array(
					"id"=>1,
					"Columna1"=>$C1,
					"Columna2"=>$C2,
					"Columna3"=>$C3,
					"Columna4"=>$C4
					);
		}
		echo json_encode($data);	
?>

