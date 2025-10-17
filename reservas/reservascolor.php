
<?php   
	include("referenciascss.php");
?>

<?php 
include("config.php");
	//-----------Iniicio Ciclo columna 1-----------------------	
	$sql1 = "SELECT Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
	foreach ($connect->query($sql1) as $rowmesa) {
		$nromesa=$rowmesa['Columna1'];
		echo $nromesa;
		echo '<br>';
		$sql = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
				GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa."')) ORDER BY Reservas.nromesa";		
		    foreach ($connect->query($sql) as $row) {
		        print $row['nromesa'] . "\t";
		        print $row['CuentaDenromesa'] . "\t";
				
				$nromesa=$row['nromesa'];
				$cantidad=$row['CuentaDenromesa'];
				echo $nromesa;
				echo $cantidad;	 
				echo '<br>';
			
				echo '<br>';
				//$cantidad=10;
				if ($cantidad ==0) {
						$C1="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C1;
						echo '<br>';
				}else if ($cantidad >= 1 and $cantidad <= 9 ) {
						$C1="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C1;
						echo '<br>';		
				}else if ($cantidad ==10 ) {
						$C1="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C1;
						echo '<br>';
				}				
				
			}
	}
	//-----------Iniicio Ciclo columna 2-----------------------
	$sql1 = "SELECT Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
	foreach ($connect->query($sql1) as $rowmesa) {
		$nromesa=$rowmesa['Columna2'];
		echo $nromesa;
		echo '<br>';
		$sql = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
				GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa."')) ORDER BY Reservas.nromesa";		
		    foreach ($connect->query($sql) as $row) {
		        print $row['nromesa'] . "\t";
		        print $row['CuentaDenromesa'] . "\t";
				
				$nromesa=$row['nromesa'];
				$cantidad=$row['CuentaDenromesa'];
				echo $nromesa;
				echo $cantidad;	 
				echo '<br>';
			
				echo '<br>';
				//$cantidad=10;
				if ($cantidad ==0) {
						$C2="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C2;
						echo '<br>';
				}else if ($cantidad >= 1 and $cantidad <= 9 ) {
						$C2="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C2;
						echo '<br>';		
				}else if ($cantidad ==10 ) {
						$C2="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C2;
						echo '<br>';
				}				
				
			}
	}	
	//-----------Iniicio Ciclo columna 3-----------------------
	$sql1 = "SELECT Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
	foreach ($connect->query($sql1) as $rowmesa) {
		$nromesa=$rowmesa['Columna3'];
		echo $nromesa;
		echo '<br>';
		$sql = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
				GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa."')) ORDER BY Reservas.nromesa";		
		    foreach ($connect->query($sql) as $row) {
		        print $row['nromesa'] . "\t";
		        print $row['CuentaDenromesa'] . "\t";
				
				$nromesa=$row['nromesa'];
				$cantidad=$row['CuentaDenromesa'];
				echo $nromesa;
				echo $cantidad;	 
				echo '<br>';
			
				echo '<br>';
				//$cantidad=10;
				if ($cantidad ==0) {
						$C3="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';
				}else if ($cantidad >= 1 and $cantidad <= 9 ) {
						$C3="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';		
				}else if ($cantidad ==10 ) {
						$C3="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';
				}				
				
			}
	}			
	//-----------Iniicio Ciclo columna 4-----------------------
	$sql1 = "SELECT Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
	foreach ($connect->query($sql1) as $rowmesa) {
		$nromesa=$rowmesa['Columna4'];
		echo $nromesa;
		echo '<br>';
		$sql = "SELECT Reservas.nromesa, Count(Reservas.nromesa) AS CuentaDenromesa FROM Reservas 
				GROUP BY Reservas.nromesa HAVING (((Reservas.nromesa)='".$nromesa."')) ORDER BY Reservas.nromesa";		
		    foreach ($connect->query($sql) as $row) {
		        print $row['nromesa'] . "\t";
		        print $row['CuentaDenromesa'] . "\t";
				
				$nromesa=$row['nromesa'];
				$cantidad=$row['CuentaDenromesa'];
				echo $nromesa;
				echo $cantidad;	 
				echo '<br>';
			
				echo '<br>';
				//$cantidad=10;
				if ($cantidad ==0) {
						$C3="<button class='btn btn-success btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';
				}else if ($cantidad >= 1 and $cantidad <= 9 ) {
						$C3="<button class='btn btn-warning btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';		
				}else if ($cantidad ==10 ) {
						$C3="<button class='btn btn-danger btn-circle btn-md'><h4>".$nromesa."</h4></button>";
						echo $C3;
						echo '<br>';
				}				
				
			}
	}			


?>

<?php
include("referenciasjs.php");
?>