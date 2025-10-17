<?php
 include('encabezado.php');
?>

<div class="box box-info">
			<div class="box-header">
			  <h3 class="box-title">Informes Estad&iacutesticos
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
			  <li class="active"><a href="#tab_1" data-toggle="tab">Cantidades M&eacutedicos Capital-Interior</a></li>
			  <li><a href="#tab_2" data-toggle="tab">Cantidades M&eacutedico por Edad</a></li>
			  <li><a href="#tab_3" data-toggle="tab">Cantidades M&eacutedico por Edad y Dpto</a></li>
			  <li><a href="#tab_4" data-toggle="tab">Cantidades M&eacutedico por Especialidad</a></li>
			</ul>
			<div class="tab-content">
			  <div class="tab-pane active" id="tab_1">
					<div class="box box-success">
						<div class="box-body"> <!--Inicio Ficha Especialidades-->
								<?php  
									include ('informecantidadmedpordpto.php');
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
									include ('informecantidadmedporedad.php');	
								?> 													
						</div><!--Inicio Ficha Datos Profesionales-->
					</div>
			  </div>

			<!-- /.tab-pane -->
				<div class="tab-pane" id="tab_3">
					<div class="box box-warning">
						<div class="box-body"><!--Inicio Ficha Especialidades-->  
								<?php  
									include ('informecantidadmedporedadydpto.php');	
								?>
						</div><!--Inicio Ficha Especialidades-->
					</div>	
				</div>		
			  <!-- /.tab-pane -->
			  
			<!-- /.tab-pane -->
				<div class="tab-pane" id="tab_4">
					<div class="box box-warning">
						<div class="box-body"><!--Inicio Ficha Especialidades-->  
								<?php  
									include ('informecantidadmedporespecialidad.php');	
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
	/*"pageLength": 20,*/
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
        },	
        "footerCallback": function ( row, data, start, end, display ) {
            var api = this.api(), data;
 
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 
            // Total over all pages
            total = api
                .column( 2 )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Total over this page
            pageTotal = api
                .column( 2, { page: 'current'} )
                .data()
                .reduce( function (a, b) {
                    return intVal(a) + intVal(b);
                }, 0 );
 
            // Update footer
            $( api.column( 2 ).footer() ).html(
                ''+pageTotal +' de un total de '+ total +''
            );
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