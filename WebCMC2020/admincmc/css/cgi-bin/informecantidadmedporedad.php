<h3>Cantidad de M&eacutedicos por Edad</h3>
<hr>
<script src="chart.min.js"></script>
<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table1" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Edad</th>
			<th width="50%">Cantidad</th>
			</thead>
			<tbody>
			<?php
$sql="SELECT TIMESTAMPDIFF(YEAR,FechaNac,CURDATE()) AS Edad, Count(TIMESTAMPDIFF(YEAR,FechaNac,CURDATE())) AS Cantidad
  FROM legajosmedicoscolegio
  GROUP BY legajosmedicoscolegio.TipoSocio, TIMESTAMPDIFF(YEAR,FechaNac,CURDATE()), TIMESTAMPDIFF(YEAR,FechaNac,CURDATE())
  HAVING legajosmedicoscolegio.TipoSocio=1
  ORDER BY Edad";

				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> Edad."</td>
						<td>".$result -> Cantidad."</td>
						</tr>";
					}
			?>
			</tbody>
			</table>
		</div>
	</div>
</div>
<?php


$con = new mysqli("66.97.34.80","siscmc18","CNcirculo2018","cmc"); // Conectar a la BD
//$con = new mysqli("localhost","root","","chartjs10"); // Conectar a la BD
//$sql = "select * from venta"; // Consulta SQL

$sql1="SELECT YEAR(CURDATE())-YEAR(`FechaNac`) AS Edad, Count(YEAR(CURDATE())-YEAR(`FechaNac`)) AS Cantidad
FROM legajosmedicoscolegio
GROUP BY legajosmedicoscolegio.TipoSocio, YEAR(CURDATE())-YEAR(`FechaNac`), YEAR(CURDATE())-YEAR(`FechaNac`)
HAVING legajosmedicoscolegio.TipoSocio=1
ORDER BY Edad";

$query = $con->query($sql1); // Ejecutar la consulta SQL
$data = array(); // Array donde vamos a guardar los datos

while($r = $query->fetch_object()){ // Recorrer los resultados de Ejecutar la consulta SQL
    $data[]=$r; // Guardar los resultados en la variable $data
}

?>

<h1>Grafico Cantidad de M&eacutedicos por Edad</h1>
<canvas id="chart12" style="width:100%;" height="100"></canvas>
<script>
var ctx = document.getElementById("chart12");
var data = {
        labels: [ 
        <?php foreach($data as $d):?>
        "<?php echo $d->Edad?>", 
        <?php endforeach; ?>
        ],
        datasets: [{
            label: 'Cantidad de Medicos por Edad',
            data: [
        <?php foreach($data as $d):?>
        <?php echo $d->Cantidad;?>, 
        <?php endforeach; ?>
            ],
            backgroundColor: "#3898db",
            borderColor: "#9b59b6",
            borderWidth: 2
        }]
    };
var options = {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    };
var chart1 = new Chart(ctx, {
    /* valores: line, bar, pie, horizontalBar, doughnut*/
	type: 'bar',
    data: data,
    options: options
});
</script>


</body>
</html>