

<script src="chart.min.js"></script>

		
<h3>Cantidad de M&eacutedicos por Departamento</h3>
<hr>
<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">C&oacutedigo</th>
			<th width="50%">Departamento</th>
			<th width="25%">Cantidad por Dpto</th>
			</thead>
			<tbody>
			<?php
				$sql="SELECT legajosmedicoscolegio.IDDepartamento, departamentos.Departamento, Count(legajosmedicoscolegio.IDDepartamento) AS CuentaporDepto
 FROM legajosmedicoscolegio LEFT JOIN departamentos ON legajosmedicoscolegio.IDDepartamento = departamentos.IDDepartamento 
 GROUP BY legajosmedicoscolegio.TipoSocio, legajosmedicoscolegio.IDDepartamento, departamentos.Departamento 
 HAVING legajosmedicoscolegio.TipoSocio=1";
 
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> IDDepartamento."</td>
						<td>".utf8_encode($result -> Departamento)."</td>
						<td>".$result -> CuentaporDepto."</td>
						</tr>";
					}
				
			?>
			</tbody>
       <tfoot>
            <tr>
                <th></th>
                <th>Total:</th>
				<th></th>
            </tr>
			</tfoot>			
			</table>
		</div>
	</div>
</div>


<?php

$con = new mysqli("66.97.34.80","siscmc18","CNcirculo2018","cmc"); // Conectar a la BD
//$con = new mysqli("localhost","root","","chartjs10"); // Conectar a la BD
//$sql = "select * from venta"; // Consulta SQL

$sql1="SELECT legajosmedicoscolegio.IDDepartamento, departamentos.Departamento, Count(legajosmedicoscolegio.IDDepartamento) AS CuentaporDepto
FROM legajosmedicoscolegio INNER JOIN departamentos ON legajosmedicoscolegio.IDDepartamento = departamentos.IDDepartamento
GROUP BY legajosmedicoscolegio.TipoSocio, legajosmedicoscolegio.IDDepartamento, departamentos.Departamento
HAVING legajosmedicoscolegio.TipoSocio=1";

$query = $con->query($sql1); // Ejecutar la consulta SQL
$data = array(); // Array donde vamos a guardar los datos

while($r = $query->fetch_object()){ // Recorrer los resultados de Ejecutar la consulta SQL
    $data[]=$r; // Guardar los resultados en la variable $data
}

?>

<h1>Grafico Cantidad de M&eacutedicos por Dpto</h1>
<canvas id="chart1" style="width:100%;" height="100"></canvas>
<script>
var ctx = document.getElementById("chart1");
var data = {
        labels: [ 
        <?php foreach($data as $d):?>
        "<?php echo utf8_encode($d->Departamento)?>", 
        <?php endforeach; ?>
        ],
        datasets: [{
            label: 'Cantidad de Medicos por Dpto',
            data: [
        <?php foreach($data as $d):?>
        <?php echo $d->CuentaporDepto;?>, 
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
	type: 'horizontalBar',
    data: data,
    options: options
});
</script>

</body>
</html>