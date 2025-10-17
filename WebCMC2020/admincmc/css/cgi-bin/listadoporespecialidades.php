<h3>Listado de Especialidades</h3>
<hr>

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Matricula</th>
			<th width="60%">Nombre</th>
			<th width="10%">C&oacutedigo</th>
			<th width="60%">Especialidad</th>
			<th width="10%">Acci&oacuten</th>			
			</thead>
			<tbody>
			<?php
				$sql="SELECT legajosmedicoscolegio.MatriculaProvincial, legajosmedicoscolegio.Nombre, legajosmedicoscolegio.IDEspecialidadPrincipal, especialidades.Descripcion
					FROM legajosmedicoscolegio INNER JOIN especialidades ON legajosmedicoscolegio.IDEspecialidadPrincipal = especialidades.IDEspecialidad
					WHERE legajosmedicoscolegio.TipoSocio=1
					ORDER BY especialidades.Descripcion";
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> MatriculaProvincial."</td>
						<td>".utf8_encode($result -> Nombre)."</td>
						<td>".$result -> IDEspecialidadPrincipal."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td><button type='button' class='btn btn-success openBtn' zmatricula=".$result -> MatriculaProvincial." >Consultar</button></td>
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