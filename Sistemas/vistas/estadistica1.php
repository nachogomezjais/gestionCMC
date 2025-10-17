
<style>
#example thead{
	background-color: #e74c3c;        
	color: #ffffff;
}
#example tfoot{
	background-color: #2c3e50;        
	color: #ffffff;
}
</style>

<!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Estadísticas</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
						 <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Legajos Médicos</a>
                    </li>                         						 
						 <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Estadísticas</a>
                    </li>						 
                        
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">

        <h4 class="text-center">Consulta de Datos según:</h4>    
    
    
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
			  require_once('BDconect.php');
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
    


            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->


	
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