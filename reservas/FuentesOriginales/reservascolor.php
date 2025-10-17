
<?php   
	include("referenciascss.php");
?>

<?php 
include("config.php");
		
	$sql1 = "SELECT Columna1, Columna2, Columna3, Columna4  FROM Mesas WHERE id <=7 ORDER BY id";
	
	/*$query = $connect -> prepare($sql1); 
	$query -> execute(); 
	$result=$query->fetchAll(PDO::FETCH_ASSOC);	*/	
	
	foreach ($connect->query($sql1) as $rowmesa) {
//		print $rowmesa['Columna1'] . "\t";
		$nromesa=$rowmesa['Columna1'];
		echo $nromesa;
		echo '<br>';
		$sql = 'SELECT Reservas.nromesa, Sum(Reservas.nromesa) AS SumaDenromesa FROM Reservas GROUP BY Reservas.nromesa ORDER BY Reservas.nromesa ';		
		    foreach ($connect->query($sql) as $row) {
		        print $row['nromesa'] . "\t";
		        print $row['SumaDenromesa'] . "\t";
				
				$nromesa=$row['nromesa'];
				$cantidad=$row['SumaDenromesa'];
				echo $nromesa;
				echo $cantidad;	 
				echo '<br>';

				echo '<br>';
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