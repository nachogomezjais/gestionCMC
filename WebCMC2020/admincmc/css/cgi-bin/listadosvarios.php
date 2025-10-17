<?php
 include('encabezado.php');
?>

<div class="box box-info">
			<div class="box-header">
			  <h3 class="box-title">Listados Varios
				<small>Administraci&oacuten C.M.Cat</small>
			  </h3>
			  <!-- tools box -->
			  <div class="pull-right box-tools">
				<button type="button" class="btn btn-info btn-sm" data-widget="collapse" data-toggle="tooltip"
						title="Minimizar">
				  <i class="fa fa-minus"></i></button>
				     <a class="btn btn-info btn-sm" href="http://localhost/dashboard/webcolegiomedico/Admin/" data-toggle="tooltip"
						title="Cerrar"> 
				<i class="fa fa-times"></i></a>
			  </div>
			  <!-- /. tools -->
			</div>
<!-- /.box-header -->
		<div class="box-body pad">
		  <!-- Custom Tabs -->
		  <div class="nav-tabs-custom">
			<ul class="nav nav-tabs">
			  <li class="active"><a href="#tab_1" data-toggle="tab">M&eacutedicos por Especialidad</a></li>
			  <li><a href="#tab_2" data-toggle="tab">M&eacutedicos por Tipo</a></li>
			  <li><a href="#tab_3" data-toggle="tab">M&eacutedicos por Departamento</a></li>
			  <li><a href="#tab_4" data-toggle="tab">M&eacutedicos por Edad</a></li>
			</ul>
			<div class="tab-content">
			  <div class="tab-pane active" id="tab_1">
					<div class="box box-success">
						<div class="box-body"> <!--Inicio Ficha Especialidades-->
								<?php  
									include ('listadoporespecialidades.php');	
								?> 			
						</div> <!--Fin Ficha Especialidades-->
						<!-- /.box-body -->
					</div>
			  </div>
			  <!-- /.tab-pane -->
			  <div class="tab-pane" id="tab_2">
					<div class="box box-primary">
						<div class="box-body"> <!--Inicio Ficha Datos Profesionales-->
								<?php  
									include ('listadoportipo.php');	
								?> 													
						</div><!--Inicio Ficha Datos Profesionales-->
					</div>
			  </div>

			<!-- /.tab-pane -->
				<div class="tab-pane" id="tab_3">
					<div class="box box-warning">
						<div class="box-body"><!--Inicio Ficha Especialidades-->  
								<?php  
									include ('listadopordpto.php');	
								?>
						</div><!--Inicio Ficha Especialidades-->
					</div>	
				</div>		
			  <!-- /.tab-pane -->
			  
			<!-- /.tab-pane -->
				<div class="tab-pane" id="tab_4">
					<div class="box box-danger">
						<div class="box-body"><!--Inicio Ficha Especialidades-->  
								<?php  
									include ('listadoporedad.php');	
								?>
						</div><!--Inicio Ficha Especialidades-->
					</div>	
				</div>		
			  <!-- /.tab-pane -->
			  
			  
		  </div>				
	</div>
</div>
<!-- REQUIRED JS SCRIPTS -->

<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- Optionally, you can add Slimscroll and FastClick plugins.
     Both of these plugins are recommended to enhance the
     user experience. -->
	 
<!-- DataTables -->
<!--<script src="https://code.jquery.com/jquery-3.3.1.js"></script>-->
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/buttons.html5.min.js"></script>  

<script type="text/javascript" src ="js/script.js"></script>


<script>
$(document).ready(function() {
    $('#table').DataTable( {
		'paging'      : true,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
	    dom: 'lBfrtipB',
        buttons: [
            {
                extend:    'copyHtml5', 
				footer: true,
                text:      '<i class="fa fa-files-o"></i>',
                titleAttr: 'Copiar'
            },
            {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel'
            },
            {
                extend:    'csvHtml5',
				footer: true,
                text:      '<i class="fa fa-file-text-o"></i>',
                titleAttr: 'Exportar a CSV Formato Texto'
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF'
            }
        ],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    } );
} );
</script>	

<script>
$(document).ready(function() {
    $('#table1').DataTable( {
		'paging'      : true,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
	    dom: 'lBfrtipB',
        buttons: [
            {
                extend:    'copyHtml5', 
				footer: true,
                text:      '<i class="fa fa-files-o"></i>',
                titleAttr: 'Copiar'
            },
            {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel'
            },
            {
                extend:    'csvHtml5',
				footer: true,
                text:      '<i class="fa fa-file-text-o"></i>',
                titleAttr: 'Exportar a CSV Formato Texto'
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF'
            }
        ],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    } );
} );
</script>	

<script>
$(document).ready(function() {
    $('#table2').DataTable( {
		'paging'      : true,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
	    dom: 'lBfrtipB',
        buttons: [
            {
                extend:    'copyHtml5', 
				footer: true,
                text:      '<i class="fa fa-files-o"></i>',
                titleAttr: 'Copiar'
            },
            {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel'
            },
            {
                extend:    'csvHtml5',
				footer: true,
                text:      '<i class="fa fa-file-text-o"></i>',
                titleAttr: 'Exportar a CSV Formato Texto'
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF'
            }
        ],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    } );
} );
</script>	

<script>
$(document).ready(function() {
    $('#table3').DataTable( {
		'paging'      : true,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
	    dom: 'lBfrtipB',
        buttons: [
            {
                extend:    'copyHtml5', 
				footer: true,
                text:      '<i class="fa fa-files-o"></i>',
                titleAttr: 'Copiar'
            },
            {
                extend:    'excelHtml5',
				footer: true,
                text:      '<i class="fa fa-file-excel-o"></i>',
                titleAttr: 'Exportar a Excel'
            },
            {
                extend:    'csvHtml5',
				footer: true,
                text:      '<i class="fa fa-file-text-o"></i>',
                titleAttr: 'Exportar a CSV Formato Texto'
            },
            {
                extend:    'pdfHtml5',
				footer: true,
                text:      '<i class="fa fa-file-pdf-o"></i>',
                titleAttr: 'Imprime en PDF'
            }
        ],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    } );
} );
</script>		 

</body>
</html>