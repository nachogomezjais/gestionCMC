<?php   
	include("referenciascss.php");
?>
<br>
<h4 class="m-0 font-weight-bold text-primary"> Busqueda de reservas </h4> 
<br>                           
<div class="table-responsive">
	<table id="tabledetallereservas" class="table table-striped table-bordered  table-hover table-condensed" style="width:100%">
		<thead>
			<tr>
				<th class="select-filter">Nombre</th>
				<th class="select-filter">Nro Mesa</th>
				<th class="select-filter">DNI</th>
				<!--<th class="select-filter">DNI Titular</th>-->
				<th class="select-filter">Tipo</th>
				<th class="select-filter">Fecha Reserva</th>											
				
			</tr>
		</thead>
		<tfoot>
			<tr>
				<th class="select-filter">Nombre</th>
				<th>Nro Mesa</th>
				<th>DNI</th>
				<!--<th>DNI Titular</th>-->
				<th>Tipo</th>
				<th>Fecha Reserva</th>											
			</tr>
		</tfoot>
	</table>
</div>

<?php
include("referenciasjs.php");
?>

<script>
var table = $('#tabledetallereservas').DataTable({
			"responsive": true,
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
	            "last": "�ltimo",
	            "next": "Siguiente",
	            "previous": "Anterior"
	        },
	        "processing": "Procesando...",
	        "search": "Buscar:",
	        "searchPlaceholder": "Termino de busqueda",
	        "zeroRecords": "No se encontraron resultados",
	        "emptyTable": "Ning�n dato disponible en esta tabla",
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
	            "collection": "Colecci�n",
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
	            "url": "listatablareservas.php", 
	            "method": "POST", //usamos el metodo POST
	            "dataSrc":""
	        },		
	        "columns":[
	            {"data": "nombre"},
				{"data": "nromesa"},
				{"data": "dni"},
				{"data": "ztipo"},
				{"data": "fecha"}
				],
			order: [[0, 'asc']],	
			"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
			}	
			
	    });
// function actualizar(){location.reload(true);}
//Funci�n para actualizar cada 4 segundos(60000 minuto)
//  setInterval("actualizar()",60000);		
 </script>