<!-- DataTables -->
<link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css"/>

<div class="table-responsive">
<table id="example1" class="table table-bordered table-hover" width="100%">
<tr>
<td width='550' style='font-weight: bold' bgcolor="#AABFD7">NOMBRE</td>
<td  style='font-weight: bold'  bgcolor="#AABFD7">M.P.</td>	

</tr>


<?php 
if(!isset($_POST['search'])) exit('No se recibió el valor a buscar');

require_once 'conexion.php';

function search()
{
  $mysqli = getConnexion();
  $search = $mysqli->real_escape_string($_POST['search']);

if (!empty($_POST['search']) and $_POST['search'] <> '%')  {
  //$query = "SELECT MATRICU, NOMBRE FROM bioquimicos WHERE NOMBRE LIKE '$search%' ";
  
  //$query = "SELECT Nombre, MatriculaProvincial FROM legajocolegiomedico WHERE (TipoSocio=1 or TipoSocio=11 or TipoSocio=14) and MatriculaProvincial<>0 and (Nombre LIKE '$search%' or MatriculaProvincial LIKE '$search%') ORDER BY Nombre";

  //$query = "SELECT MatriculaProvincial, Nombre FROM legajocolegiomedico WHERE (TipoSocio=1 or TipoSocio=11 or TipoSocio=14) and Nombre LIKE '$search%'";
   //$query = "SELECT MatriculaProvincial, Nombre FROM legajocolegiomedico WHERE Nombre LIKE '$search%' or MatriculaProvincial LIKE '$search%' ";
   $query = "SELECT MatriculaProvincial , Nombre FROM legajosmedicoscolegio WHERE (TipoSocio=1 OR TipoSocio=11 OR TipoSocio=14) AND (Nombre LIKE '%$search%' or MatriculaProvincial LIKE '$search%')";
  $res = $mysqli->query($query);
} else {
  $query = "SELECT MatriculaProvincial, Nombre FROM legajocolegiomedico WHERE MatriculaProvincial=9999999";
  $res = $mysqli->query($query);
}
//SELECT MatriculaProvincial, Nombre FROM legajomedico WHERE TipoSocio=1 and MatriculaProvincial<>0  and NOMBRE LIKE '$search%' ORDER BY Nombre

  while ($row = $res->fetch_array(MYSQLI_ASSOC)) {

//echo "<p><a href='$row[url]' target='_blank'>$row[MATRICU] - $row[NOMBRE]</a></p>";
//echo "
//<tr>
//<td ><p><a href='$row[url]' target='_blank'>$row[MATRICU]</a></p></td>
//<td width='550'><p><a href='$row[url]' target='_blank'>utf8_encode($row[NOMBRE])</a></p></td>
//</tr>";

echo  '<tr>
		<td>'.utf8_encode($row["Nombre"]).'</td> 
		<td>'.$row["MatriculaProvincial"].'</td> 
		</tr>';	
  }
 
}

search();
?>

</table>
</div>

<!-- DataTables-->
<script>
	
$(document).ready(function() {
  $('#example1').DataTable({
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.10.15/i18n/Spanish.json"
    }
  });
});
</script>
