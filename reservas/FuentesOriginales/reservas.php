<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos

		/*$sql1 = "SELECT id, nromesa, capacidad, ocupadas, libres FROM TablaMesas 
		ORDER BY nromesa";*/
		$sql1 = "SELECT id, Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		$result=$query->fetchAll(PDO::FETCH_ASSOC);
		
		/*while($result = $query->fetch(PDO::FETCH_OBJ)){
			$data[]=$result;
			};*/
		
		foreach($result as $row){
		//print_r($row['Columna1']);
		//echo $row['Columna1'];
		if ($row['Columna1']==1 or $row['Columna1']==2){
				$C1="<button class='btn btn-danger btn-circle btn-md'><h4>".$row['Columna1']."</h4></button>";
				$C2="<button class='btn btn-danger btn-circle btn-md'><h4>".$row['Columna2']."</h4></button>";
				
		}else{
		    	$C1="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna1']."</h4></button>";
				$C2="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna2']."</h4></button>";
		}
		
		//$C1="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna1']."</h4></button>";
		//$C2="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna2']."</h4></button>";
		$C3="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna3']."</h4></button>";
		$C4="<button class='btn btn-success btn-circle btn-md'><h4>".$row['Columna4']."</h4></button>";
		//$C5="<button class='btn btn-success btn-circle btn-md'>".$row['Columna5']."</button>";
		
		//$C1=$row['Columna1'];
		//$C2=$row['Columna2'];
		//$C3=$row['Columna3'];
		//$C4=$row['Columna4'];
		//$C5=$row['Columna5'];
		
		$C1=$C1;
		
		//$op1="<button type='button' class='btn btn-success btn-circle btn-xl'>".$row['nromesa']."</button>";
		 $data[] = array(
			"id"=>$row['id'],
			"Columna1"=>$C1,
			"Columna2"=>$C2,
			"Columna3"=>$C3,
			"Columna4"=>$C4
			);
		}
		echo json_encode($data);

		
//print_r($data);
		//var_damp($data);		
?>