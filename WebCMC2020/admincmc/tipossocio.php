<h3>Tipos de Socios</h3>
<hr>
<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table1" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="10%">Codigo</th>
			<th width="60%">Especialidad</th>
			<th width="10%">Acción</th>
			</thead>
			<tbody>
			<?php
				$sql="SELECT TipoMedicos, Descripcion FROM tipodeMedicoscolegio ORDER BY Descripcion";
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> TipoMedicos."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td><button type='button' class='btn btn-success openBtn' zmatricula=".$result -> TipoMedicos." >Consultar</button></td>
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