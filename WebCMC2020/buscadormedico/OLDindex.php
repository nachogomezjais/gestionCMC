<!DOCTYPE html>
<html>
<head>
<title>Buscador online - Colegio Médico de Catamarca </title>
<meta name="format-detection" content="telephone=no">
<meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<!--<meta charset="utf-8">-->
  <!-- Latest compiled and minified CSS -->

<link rel="stylesheet" href="css/style.css">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

  <!-- Optional theme -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous"

<!-- DataTables -->
<link rel="stylesheet" href="//cdn.datatables.net/1.10.18/css/jquery.dataTables.min.css"/>
</head>

<body>

   <section style="background-image: url(img/contacto-planes2.jpg);" class="section-30 section-sm-40 section-md-66 section-lg-bottom-90 bg-gray-dark page-title-wrap">
      <div class="shell">
        <div class="page-title">
          <h1>Colegio Médico de Catamarca</h1>
        </div>
      </div>
    </section>


<div class="container">
  <div class="page-header text-left">
    <h2>Buscador médico online </h2>
  </div>
  <div class="row">
    <div class="col-md-4">
      <div class="input-group">
        <span class="input-group-addon"><span class="glyphicon glyphicon glyphicon-search" aria-hidden="true"></span></span>

			<form id="buscador" name="buscador" method="post" action="<?php echo $_SERVER['PHP_SELF'] ?>"> 
			    
				<input id="buscar" name="buscar"  class="form-control" autocomplete="off" placeholder="ingrese el apellido o matricula a buscar...">

			    <input type="submit" name="buscador" class="boton peque aceptar" value="Buscar">
			</form>

      </div>
    </div>
    <div class="col-md-0 col-md-offset-0" id="result">
    </div>
  </div>
</div>
</table>
</div>		
<div class="container">
<div class="table-responsive">
<table id="example1" class="table table-bordered table-hover" width="100%">
<tr>
<td width="5" style='font-weight: bold'  bgcolor="#AABFD7">M.P.</td>	
<td width="50" style='font-weight: bold' bgcolor="#AABFD7">NOMBRE</td>
</tr>

<?php

// Primero definimos la conexión a la base de datos
define('HOST_DB', '66.97.34.80');  //Nombre del host, nomalmente localhost
define('USER_DB', 'siscmc18');       //Usuario de la bbdd
define('PASS_DB', 'CNcirculo2018');           //Contraseña de la bbdd
define('NAME_DB', 'cmc'); //Nombre de la bbdd


// Definimos la conexión
function conectar(){
	global $conexion;  //Definición global para poder utilizar en todo el contexto
	$conexion = mysql_connect(HOST_DB, USER_DB, PASS_DB)
	or die ('NO SE HA PODIDO CONECTAR AL MOTOR DE LA BASE DE DATOS');
	mysql_select_db(NAME_DB)
	or die ('NO SE ENCUENTRA LA BASE DE DATOS ' . NAME_DB);
}
function desconectar(){
	global $conexion;
	mysql_close($conexion);
}

//Variable que contendrá el resultado de la búsqueda
$texto = '';
//Variable que contendrá el número de resgistros encontrados
$registros = '';

if($_POST){
	
  $busqueda = trim($_POST['buscar']);

  $entero = 0;
  
  if (empty($busqueda)){
	  $texto = 'Búsqueda sin resultados';
  }else{
	  // Si hay información para buscar, abrimos la conexión
	  conectar();
      //mysql_set_charset('utf8');  // mostramos la información en utf-8
	  
	  //Contulta para la base de datos, se utiliza un comparador LIKE para acceder a todo lo que contenga la cadena a buscar
	//  $sql = "SELECT MatriculaProvincial, Nombre FROM legajomedico WHERE Nombre LIKE '" .$busqueda. "%' or 
	//  MatriculaProvincial LIKE '" .$busqueda. "%' ORDER BY NOMBRE";

	//$sql = "SELECT MatriculaProvincial, Nombre FROM legajomedico WHERE (TipoSocio=1 or TipoSocio=3 or TipoSocio=4 or TipoSocio=11) and MatriculaProvincial<>0  and (Nombre = '" .$busqueda. "' or  MatriculaProvincial = '" .$busqueda. "')";

	//$sql = "SELECT MatriculaProvincial, Nombre FROM legajocolegiomedico WHERE Nombre = '" .$busqueda. "' or  MatriculaProvincial = '" .$busqueda. "'";
	
	//$sql = "SELECT MatriculaProvincial, Nombre FROM legajosmedicoscolegio WHERE Nombre = '" .$busqueda. "' or  MatriculaProvincial = '" .$busqueda. "'";
	$sql = "SELECT MatriculaProvincial, Nombre FROM legajosmedicoscolegio WHERE Nombre like '" .$busqueda. "%' or  MatriculaProvincial = '" .$busqueda. "'";

	  $resultado = mysql_query($sql); //Ejecución de la consulta
      //Si hay resultados...
	  if (mysql_num_rows($resultado) > 0){ 
	     // Se recoge el número de resultados
		 $registros = '<p>HEMOS ENCONTRADO ' . mysql_num_rows($resultado) . ' registros </p>';

	     // Se almacenan las cadenas de resultado
		 while($fila = mysql_fetch_assoc($resultado)){ 
			 
			 // $texto .= $fila['MatriculaProvincial'] . '<br />';	
             // $texto .= $fila['Nombre'] . '<br />';
		 $var1="Dr/a: ".($fila["Nombre"]);	
echo  '<tr>
		<td with="5">'.$fila["MatriculaProvincial"].'</td> 
		<td with="50">'.$var1.'</td>
		</tr>';	

			 }
	  
	  }else{
			   $texto = "NO HAY RESULTADOS PARA LOS DATOS INGRESADOS";	
	  }
	  // Cerramos la conexión (por seguridad, no dejar conexiones abiertas)
	  mysql_close($conexion);
  }
}
?>

<?php 
// Resultado, número de registros y contenido.
echo $registros;
echo $texto; 
?>




</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js">
</script>
<script type="text/javascript" src="js/index.js"></script>

<!-- AdminLTE App -->
<script src="../Admin/dist/js/adminlte.min.js"></script>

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
</html>

