<?php   
	include("referenciascss.php");
?>
<br>
<h4 class="m-0 font-weight-bold text-primary"> Informe Estad&iacutestico por mesa</h4> 
<br>
		<div class="table-responsive">
			<table id="tablelistareservas" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th class="select-filter">Mesa Nro</th>
			<th>Lugares</th>
			<th class="select-filter">Ocupadas</th>
			<th class="select-filter">Libres</th>
			<th>Acci&oacuten </th>
			</thead>
			<tbody>
			<?php
				include('config.php');
				$sql = "SELECT nromesa, Sum(nrosilla) AS cantidad, 10 as Capacidad, (10-Sum(nrosilla)) as Libres   
						FROM Reservas
						GROUP BY nromesa
						ORDER BY nromesa";

				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						$idpaso=$result -> nromesa;
						echo '<tr>
						<td>'.$result -> nromesa.'</td>
						<td>'.$result -> Capacidad.'</td> 
						<td>'.$result -> cantidad.'</td> 
						<td>'.$result -> Libres.'</td> 
						<td><a class="dropdown-item verdetalle" href="#!" IDNroMesa="'.$result -> nromesa.'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg> Ver detalles</a></td>
						
						</tr>';	
					}
			?>
			</tbody>
			<tfoot>
            <tr>
			<th></th>
			<th>Total</th>
			<th></th>
			<th></th>
			<th></th>
            </tr>
			</tfoot>			
			</table>
		</div>
<hr>		
<div id="contenedor" class="shadow-lg p-3 mb-5 bg-white"></div>

<?php
	//include("graficoresumenreservas.php");
?>

<!-- Modal -->
<div class="modal fade" id="ModalVistaDetalleMesas" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Vista Previa Detalle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  
			<!--<li class="list-group-item">
			<b>Codigo:</b> <a class="float-right" id="at-IDCodigoDpto"></a>
			<br>
			<b>Departamento:</b> <a class="float-right" id="at-NombreDpto"></a>
			</li>-->
			<br>
			
				<div class="container-fluid border">
                    <!-- DataTales Example -->
					<!--<div class="card shadow mb-4">-->
                    <div >
							<!--<div id="datos111"> </div>-->
                            <div class="table-responsive">
								<table id="tabledetallemesas" class="table table-striped table-bordered  table-hover table-condensed" style="width:100%">
                                    <thead>
                                        <tr>
							                <th class="select-filter">Nombre</th>
							                <!--<th>DNI</th>-->
											<th>Tipo</th>
											<!--<th>Celular</th>-->
											<th>Fecha Reserva</th>											
											
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
							                <th class="select-filter">Nombre</th>
							                <!--<th>DNI</th>-->
											<th>Tipo</th>
											<!--<th>Celular</th>-->
											<th>Fecha Reserva</th>											
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                </div>
                <!-- /.container-fluid -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

 
<?php
include("referenciasjs.php");
?>

<script>
	//Ver detalles
	$(document).on('click', '.verdetalle', function(){
		var id = $(this).attr("IDNroMesa");
		//alert(id);
		$('#tabledetallemesas').DataTable({
			"bDestroy": true,
			"async" : false,
			"dom": 'lBfrtip',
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
                titleAttr: 'Exportar a Excel',
				className: 'btn btn-success'
				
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
            },
			{
				extend: 'colvis',
				className: 'btn btn-success',
			},
			{
				extend: 'print',
				init: (api, node, config) => $(node).removeClass('btn-secondary'),
				className: 'btn btn-success',
				text: '<i class="fas fa-print"></i> Imprimir ',
				className: 'btn btn-success',
			}

        ],
	    "language": {
	        "decimal": ",",
	        "thousands": ".",
	        "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
	        "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
	        "infoPostFix": "",
	        "infoFiltered": "(filtrado de un total de _MAX_ registros)",
	        "loadingRecords": "Cargando...",
	        "lengthMenu": "Mostrar _MENU_ registros",
	        "paginate": {
	            "first": "Primero",
	            "last": "Último",
	            "next": "Siguiente",
	            "previous": "Anterior"
	        },
	        "processing": "Procesando...",
	        "search": "Buscar:",
	        "searchPlaceholder": "Termino de busqueda",
	        "zeroRecords": "No se encontraron resultados",
	        "emptyTable": "Ning\u00fan dato disponible en esta tabla",
	        "aria": {
	            "sortAscending":  ": Activar para ordenar la columna de manera ascendente",
	            "sortDescending": ": Activar para ordenar la columna de manera descendente"
	        },
	        //only works for built-in buttons, not for custom buttons
	        "buttons": {
	            "create": "Nuevo",
	            "edit": "Cambiar",
	            "remove": "Borrar",
	            "copy": "Copiar",
	            "csv": "fichero CSV",
	            "excel": "tabla Excel",
	            "pdf": "documento PDF",
	            "print": "Imprimir",
	            "colvis": "Ocultar/Ver Columnas",
	            "collection": "Colección",
	            "upload": "Seleccione fichero...."
	        },
	        "select": {
	            "rows": {
	                _: '%d filas seleccionadas',
	                0: 'clic fila para seleccionar',
	                1: 'una fila seleccionada'
	            }
	        }
	    },
		//----Funcion  para poner filtros en las columans Estado y Dpto-------------
		initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var select = $('<select><option value="">Todos</option></select>')
                            .appendTo( $(column.footer()).empty() )
                            .on( 'change', function () {
                                var val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                );
 
                                column
                                        .search( val ? '^'+val+'$' : '', true, false )
                                        .draw();
                            } );
 
                    column.data().unique().sort().each( function ( d, j ) {
                        select.append( '<option value="'+d+'">'+d+'</option>' )
                    } );
                } );
        },			


			"ajax":{            
	            "url": "listareservas.php", 
	            "method": 'POST', //usamos el metodo POST
	            "data":{nromesa:id}, //enviamos opcion 4 para que haga un SELECT
	            "dataSrc":""
				
	        },		
			//{"data": "dni"},
			//{"data": "nrocelular"},
	        "columns":[
				{"data": "nombre"},
				{"data": "ztipo"},
				{"data": "fecha"}
				]
	    });

			var zidm='<button class="btn btn-dark btn-circle btn-md"><h4>' +  id + '</h4></button>'
			$(".modal-header").css("background-color", "#28a745");
			$(".modal-footer").css("background-color", "#28a745");
			$(".modal-header").css("color", "white");
			$('.modal-title').html("Integrantes Mesa n&uacutemero : " + zidm  );	
			jQuery('#ModalVistaDetalleMesas').modal('show');
			
			
	
		
	});
</script>

<script>
$(document).ready(function() {
    //$('#tablelistareservas').DataTable( {
	var table = $('#tablelistareservas').DataTable({
		"responsive": true,
		dom: 'lBfrtip',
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
                titleAttr: 'Exportar a Excel',
				className: 'btn btn-success',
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
            },
			{
				extend: 'colvis',
				className: 'btn btn-success',
			},
			{
				extend: 'print',
				init: (api, node, config) => $(node).removeClass('btn-secondary'),
				className: 'btn btn-success',
				text: '<i class="fas fa-print"></i> Imprimir ',
				className: 'btn btn-success',
			}

        ],
		order: [[0, 'asc']],
	    "language": {
	        "decimal": ",",
	        "thousands": ".",
	        "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
	        "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
	        "infoPostFix": "",
	        "infoFiltered": "(filtrado de un total de _MAX_ registros)",
	        "loadingRecords": "Cargando...",
	        "lengthMenu": "Mostrar _MENU_ registros",
	        "paginate": {
	            "first": "Primero",
	            "last": "Último",
	            "next": "Siguiente",
	            "previous": "Anterior"
	        },
	        "processing": "Procesando...",
	        "search": "Buscar:",
	        "searchPlaceholder": "Termino de busqueda",
	        "zeroRecords": "No se encontraron resultados",
	        "emptyTable": "Ning\u00fan dato disponible en esta tabla",
	        "aria": {
	            "sortAscending":  ": Activar para ordenar la columna de manera ascendente",
	            "sortDescending": ": Activar para ordenar la columna de manera descendente"
	        },
	        //only works for built-in buttons, not for custom buttons
	        "buttons": {
	            "create": "Nuevo",
	            "edit": "Cambiar",
	            "remove": "Borrar",
	            "copy": "Copiar",
	            "csv": "fichero CSV",
	            "excel": "tabla Excel",
	            "pdf": "documento PDF",
	            "print": "Imprimir",
	            "colvis": "Ocultar/Ver Columnas",
	            "collection": "Colección",
	            "upload": "Seleccione fichero...."
	        },
	        "select": {
	            "rows": {
	                _: '%d filas seleccionadas',
	                0: 'clic fila para seleccionar',
	                1: 'una fila seleccionada'
	            }
	        }
	    },
	//----Funcion  para poner filtros en las columans Estado y Dpto-------------
		initComplete: function () {
                this.api().columns('.select-filter').every( function () {
                    var column = this;
                    var select = $('<select><option value="">Todos</option></select>')
                            .appendTo( $(column.footer()).empty() )
                            .on( 'change', function () {
                                var val = $.fn.dataTable.util.escapeRegex(
                                        $(this).val()
                                );
 
                                column
                                        .search( val ? '^'+val+'$' : '', true, false )
                                        .draw();
                            } );
 
                    column.data().unique().sort().each( function ( d, j ) {
                        select.append( '<option value="'+d+'">'+d+'</option>' )
                    } );
                } );
        },			

		
    } );
		  
   // Creamos el gráfico con los datos iniciales    
    var container = $('#contenedor'); 
    var chart = Highcharts.chart(container[0], {
        chart: {
            type: 'pie',
        },
        title: {
            text: 'Cantidad Reservas por Mesa',
        },
        series: [
            {
                data: chartData(table),
            },
        ],
    });
 
    // En cada seleccion de filtro, actualiza los datos en el gráfico.
    table.on('draw', function () {
        chart.series[0].setData(chartData(table));
    });    
    //funcion chartData
    function chartData(table) {
        var filasAfectadas = {};    
        // Contamos el número de entradas para cada puesto (Puesto) 
        //columna 1 = [0=nombre, 1=puesto, 2=pais];
        table.column(2, { search: 'applied' }).data().each(function (val) {            
            if (filasAfectadas[val]) {
                filasAfectadas[val] += 1;
            } else {
                filasAfectadas[val] = 1;
            }
        });  

        // Y mapeamos al formato que usa highcharts
        //usamos la funcion $map de jquery 
        //$.map(array, function(value, index){});

        return $.map(filasAfectadas, function (cantidad, clave) {
            console.log(filasAfectadas); //nos muestra la cantidad filas seleccionadas
            //console.log("clave: "+clave+" cantidad: "+cantidad);
            return {
                name: clave,
                y: cantidad,                    
            };
            
        });
    }

tabledetallemesas.ajax.reload();		
tablelistareservas.ajax.reload();
//window.location.reload();		  
 
} );

	
</script>

