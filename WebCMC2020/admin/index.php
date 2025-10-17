<!doctype html>
<html lang="en">
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Admin. | Circulo M&eacutedico Catamarca - Argentina</title>
<link rel="icon" href="favicon.png" type="image/x-icon">
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

<!--  Datatables  -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.css"/>  

<!--  extension earchPanes  -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/searchpanes/1.2.0/css/searchPanes.bootstrap4.min.css"/> 
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.1/css/select.bootstrap4.min.css"/> 
<!--  extension buttons  -->	
 <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/> 
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css"/> 
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.4/css/buttons.bootstrap4.min.css"/> 	


<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css"/>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css"/>

<link rel="stylesheet" href="//cdn.materialdesignicons.com/5.4.55/css/materialdesignicons.min.css"> 

<style>
table thead{
	background-color: #e74c3c;        
	color: #ffffff;
}
table tfoot{
	background-color: #2c3e50;        
	color: #ffffff;
}
</style>

<nav class="navbar navbar-dark navbar-expand-lg" style="background-color: #563D7C;">
  <a class="navbar-brand" href="#">
  <!-- <img src="assets/img/logoBase.png" class="logo" alt="Logo"> -->

  <!-- <img src="../assets/img/logoBase.png" class="d-inline-block align-top" alt="Logo"> -->
  <img src="../assets/img/logoBase1.png" class="d-inline-block align-top" alt="Logo">
  Circulo Médico Catamarca</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
    <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
      <li class="nav-item">
        <!-- <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a> -->
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class='mdi mdi-account'></i>Datos Socio</a>
        <div class="dropdown-menu">
        <a class="dropdown-item" href="#">Consulta por Tipo Socio</a>
        <a class="dropdown-item" href="#">Consulta por Sexo</a>
        <a class="dropdown-item" href="#">Consulta por Edad</a>
        <a class="dropdown-item" href="#">Consulta por Dpto</a>
        <div class="dropdown-divider"></div>
        <a class="dropdown-item" href="#">Consulta por Codición IVA</a>
        </div>
    </li>

	<li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"> <i class='mdi mdi-file-document-multiple'></i> Facturacion</a>
        <div class="dropdown-menu">
        <a class="dropdown-item" href="#">Consulta facturado por O.S.</a>
        <a class="dropdown-item" href="#">Consulta facturado por OSEP</a>
        <!-- <a class="dropdown-item" href="#">Consulta por Edad</a> -->
        <!-- <a class="dropdown-item" href="#">Consulta por Dpto</a> -->
        <!-- <div class="dropdown-divider"></div> -->
        <!-- <a class="dropdown-item" href="#">Consulta por Codición IVA</a> -->
        </div>
    </li>

      <li class="nav-item">
        <a class="nav-link" href="#"> <i class='mdi mdi-library'></i>Administración</a>
      </li>

    </ul>


    <!-- <ul class="nav-item navbar-right"> -->
        <!-- <li><a href="#"><span class="glyphicon glyphicon-user"></span> Registrarse</a></li> -->
        <!-- <li><a href="#"><span class="glyphicon glyphicon-log-in"></span> Acceder</a></li> -->
      <!-- </ul>     -->
    <form class="form-inline my-2 my-lg-0">
      <!-- <input class="form-control mr-sm-2" type="search" placeholder="Search"> -->
      <button class="btn btn-outline-primary my-2 my-sm-0" type="submit"><i class='mdi mdi-login-variant'></i> Salir </button>
    </form>
  </div>
</nav>


</head>

  <body>
   <h4 class="text-center">Consulta de Datos según:</h4>    
    
    <div class="container">
       <div class="row">
           <div class="col-lg-12">
            <table id="example" class="table table-bordered   dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr>
						<th>M.P.</th>
						<th>Nombre</th>
						<th>Tipo</th>
						<th>Sexo</th>
						<th>Edad</th>
						<th>Dpto</th>
						<th>Reside en</th>
						<th>CondIVA</th>
						<th>Especialidad</th>
						<th>Prest Pami</th>						
                    </tr>
                </thead>
                <tbody>

			<?php
			  include('BDconect.php');
			  $sql="SELECT MatriculaProvincial, Nombre, Descripcion, Sexo, Edad, Departamento, LugarOrigen, Condicion, Especialidad, PrestadorPami FROM vista_LegajoMedico WHERE IDNroInscripcion<>'0'";	
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> MatriculaProvincial."</td>
						<td>".utf8_encode($result -> Nombre)."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td>".$result -> Sexo."</td>
						<td>".$result -> Edad."</td>
						<td>".utf8_encode($result -> Departamento)."</td>
						<td>".utf8_encode($result -> LugarOrigen)."</td>
						<td>".utf8_encode($result -> Condicion)."</td>
						<td>".utf8_encode($result -> Especialidad)."</td>
						<td>".utf8_encode($result -> PrestadorPami)."</td>
						</tr>";
						
					};
				
			?>				
				
                </tbody>
                <tfoot>
                    <tr>
						<th>M.P.</th>
						<th>Nombre</th>
						<th>Tipo</th>
						<th>Sexo</th>
						<th>Edad</th>
						<th>Dpto</th>
						<th>Reside en</th>
						<th>CondIVA</th>
						<th>Especialidad</th>
						<th>Prest Pami</th>							
                    </tr>
                </tfoot>
            </table>  
         
           </div>
       </div> 
    </div>
   
    

<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
		
<!--   Datatables-->
<script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.js"></script>  
      
<!-- extension  buttons-->
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.4/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.colVis.min.js"></script>
	
<!-- extension responsive -->
<script src="https://cdn.datatables.net/responsive/2.2.6/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.2.6/js/responsive.bootstrap4.min.js"></script>	  	

 <!-- extension  searchPanes-->
 
<script src="https://cdn.datatables.net/searchpanes/1.2.0/js/dataTables.searchPanes.min.js"></script>
<script src="https://cdn.datatables.net/searchpanes/1.2.0/js/searchPanes.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>
	
<script>
$(document).ready(function() {
    var table = $('#example').DataTable( {
		searchPanes: true,
        lengthChange: false,
        buttons: [ 'copy', 'excel', 'pdf', 'colvis' ],
		searchPanes:{
            cascadePanes: true,
			viewTotal: true,
        },		
		"language": {
				"emptyTable":			"No hay datos disponibles en la tabla.",
				"info":		   			"Del _START_ al _END_ de _TOTAL_ ",
				"infoEmpty":			"Mostrando 0 registros de un total de 0.",
				"infoFiltered":			"(filtrados de un total de _MAX_ registros)",
				"infoPostFix":			"(actualizados)",
				"lengthMenu":			"Mostrar _MENU_ registros",
				"loadingRecords":		"Cargando...",
				"processing":			"Procesando...",
				"search":				"Buscar:",
				"searchPlaceholder":	"Dato para buscar",
				"zeroRecords":			"No se han encontrado coincidencias.",
				"paginate": {
					"first":			"Primera",
					"last":				"?ltima",
					"next":				"Siguiente",
					"previous":			"Anterior"
				},
				"aria": {
					"sortAscending":	"Ordenaci?n ascendente",
					"sortDescending":	"Ordenaci?n descendente"
				}
			},       		
    } );
 
    table.buttons().container()
        .appendTo( '#example_wrapper .col-md-6:eq(0)' );
    table.searchPanes.container().prependTo(table.table().container());		

} );  

</script>
      
      
  </body>
</html>