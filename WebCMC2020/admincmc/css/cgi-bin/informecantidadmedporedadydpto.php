<h3>Cantidad de M&eacutedicos por Edad y Departamento</h3>
<hr>

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table2" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Edad</th>
			<th width="50%">Cantidad</th>
			<th width="50%">Departamento</th>
			</thead>
			<tbody>
			<?php
				$sql="SELECT TIMESTAMPDIFF(YEAR,FechaNac,CURDATE()) AS Edad, Count(TIMESTAMPDIFF(YEAR,FechaNac,CURDATE())) AS Cantidad, departamentos.Departamento
  FROM legajosmedicoscolegio LEFT JOIN departamentos ON legajosmedicoscolegio.IDDepartamento = departamentos.IDDepartamento 
  GROUP BY legajosmedicoscolegio.TipoSocio, TIMESTAMPDIFF(YEAR,FechaNac,CURDATE()), TIMESTAMPDIFF(YEAR,FechaNac,CURDATE()), departamentos.Departamento
  HAVING legajosmedicoscolegio.TipoSocio=1
  ORDER BY Edad";
  
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> Edad."</td>
						<td>".$result -> Cantidad."</td>
						<td>".utf8_encode($result -> Departamento)."</td>
						</tr>";
					}
					
			?>
			</tbody>
			</table>
		</div>
	</div>
</div>



</body>
</html>