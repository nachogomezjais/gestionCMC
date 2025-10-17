<h3>Listado de Especialidades</h3>
<hr>

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Codigo</th>
			<th width="50%">Especialidad</th>
			<th width="10%">Acci&oacuten</th>
			</thead>
			<tbody>
			<?php
				$sql="SELECT IDEspecialidad, Descripcion FROM especialidades";
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> IDEspecialidad."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td><button type='button' class='btn btn-success openBtn' zmatricula=".$result -> IDEspecialidad." >Consultar</button></td>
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