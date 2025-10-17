<h3>Listado de Especialidades</h3>
<hr>

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table2" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Matricula</th>
			<th width="80%">Nombre</th>
			<th width="10%">Departamento</th>
			<th width="60%">MP Esp.</th>
			<th width="60%">Especialidad</th>
			<th width="60%">Fecha ME</th>
			<th width="10%">Acci&oacuten</th>			
			</thead>
			<tbody>
			<?php
				$sql="SELECT legajosmedicoscolegio.MatriculaProvincial, legajosmedicoscolegio.Nombre, departamentos.Departamento, legajosmedicoscolegio.MatriculaEspecialidad, especialidades.Descripcion, DATE_FORMAT(legajosmedicoscolegio.FechaMatriculacionEspecialidad, '%d/%m/%Y') AS fecha 
					FROM (legajosmedicoscolegio LEFT JOIN departamentos ON legajosmedicoscolegio.IDDepartamento = departamentos.IDDepartamento) LEFT JOIN especialidades ON legajosmedicoscolegio.IDEspecialidadPrincipal = especialidades.IDEspecialidad
					WHERE legajosmedicoscolegio.TipoSocio=1";

				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> MatriculaProvincial."</td>
						<td>".utf8_encode($result -> Nombre)."</td>
						<td>".utf8_encode($result -> Departamento)."</td>
						<td>".$result -> MatriculaEspecialidad."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>				
						<td>".$result -> fecha."</td>							
						<td><button type='button' class='btn btn-success openBtn' zmatricula=".$result -> MatriculaProvincial." >Consultar</button></td>
						</tr>";
					}
			?>
			</tbody>
			</table>
		</div>
	</div>
</div>



