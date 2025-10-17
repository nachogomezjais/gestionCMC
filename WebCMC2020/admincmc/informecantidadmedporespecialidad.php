<h3>Cantidad de M&eacutedicos por Edad y Departamento</h3>
<hr>

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table3" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">C&oacutedigo</th>
			<th width="50%">Especialidad</th>
			<th width="50%">Cantidad</th>
			</thead>
			<tbody>
			<?php
				$sql="SELECT LegajoMedico.IDEspecialidadPrincipal, especialidades.Descripcion, Count(LegajoMedico.IDEspecialidadPrincipal) AS CuentaDeIDEspecialidadPrincipal
 FROM LegajoMedico LEFT JOIN especialidades ON LegajoMedico.IDEspecialidadPrincipal = especialidades.IDEspecialidad
 GROUP BY LegajoMedico.TipoSocio, LegajoMedico.IDEspecialidadPrincipal, especialidades.Descripcion
 HAVING LegajoMedico.TipoSocio=1";
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> IDEspecialidadPrincipal."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td>".$result -> CuentaDeIDEspecialidadPrincipal."</td>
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