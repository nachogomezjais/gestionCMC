
<?php
		  include('encabezadoadmin.php');
		?>
<body>
 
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
table {
  font-family: Verdana;
  font-size: 12px;
} 
table thead{
	background-color: #e74c3c;        
	color: #ffffff;
}
table tfoot{
	background-color: #2c3e50;        
	color: #ffffff;
}
</style>

<div class="container">

<h4 class="text-center">Consulta de Datos según:</h4>    
<div id="contenedor" class="shadow-lg p-3 mb-5 bg-white"></div>
    <div class="container">
       <div class="row">
           <div class="col-lg-12">
            <table id="example" class="table table-bordered   dt-responsive nowrap" cellspacing="0" width="100%">
                <thead>
                    <tr>
						<th>Mes</th>
						<th>Año</th>
						<th>Sigla</th>
						<th>Total H.</th>
						<th>Total G.</th>						
                        <th>Total</th>						
						<th>Present</th>
						<th>Sanatorio</th>
                    </tr>
                </thead>
                <tbody>

			<?php
			  include('BDconect.php');
			 // $sql="SELECT Mes_Fac, Anio_Fac, IDObraSocial, Sigla,  Presentacion, RazonSocial, SumaDeTUH, SumaDeTUG, Total FROM facturacioncmc  WHERE IDObraSocial=327 ";	
              
              $sql="SELECT facturacioncmc.Mes_Fac, facturacioncmc.Anio_Fac, facturacioncmc.IDObraSocial, facturacioncmc.Sigla, Sum(facturacioncmc.SumaDeTUH) AS SumaDeSumaDeTUH, Sum(facturacioncmc.SumaDeTUG) AS SumaDeSumaDeTUG, Sum(facturacioncmc.Total) AS SumaDeTotal
              FROM facturacioncmc
              GROUP BY facturacioncmc.Mes_Fac, facturacioncmc.Anio_Fac, facturacioncmc.IDObraSocial, facturacioncmc.Sigla
              HAVING facturacioncmc.IDObraSocial=327";
            
              $query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>".$result -> Mes_Fac."</td>
						<td>".$result -> Anio_Fac."</td>
            <td>".utf8_encode($result -> Sigla)."</td>
						<td>".number_format($result -> SumaDeSumaDeTUH,2)."</td>
            <td>".number_format($result -> SumaDeSumaDeTUG,2)."</td>
            <td>".number_format($result -> SumaDeTotal,2)."</td>
            <td>".utf8_encode($result -> Presentacion)."</td>
						<td>".utf8_encode($result -> RazonSocial)."</td>
						</tr>";
						
					};
				
			?>				
				
                </tbody>
                <tfoot>
                    <tr>
                    <th>Mes</th>
                    <th>Año</th>
                    <th>Sigla</th>
                    <th>Total H.</th>
                    <th>Total G.</th>						
                    <th>Total</th>						
                    <th>Present</th>
                    <th>Sanatorio</th>
                    </tr>
                </tfoot>
            </table>  
         
           </div>
       </div> 
    </div>

</div>
</body>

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

<script src=https://code.highcharts.com/highcharts.js></script>

<script>
$(document).ready(function() {
    var table = $('#example').DataTable( {
        lengthChange: false,
        buttons: [ 'copy', 'excel', 'pdf', 'colvis' ],
        searchPanes:true,
	      viewTotal: true,
        columnDefs:[
            {
                searchPanes:{
                    show: true,
                },
                targets: [0],
            },
            {
                searchPanes:{
                    show: false,
                },
                targets: [1],
            }
        ],        		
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

    // Creamos el gráfico con los datos iniciales    
    var container = $('#contenedor'); 
    var chart = Highcharts.chart(container[0], {
        chart: {
            type: 'pie',
        },
        title: {
            text: 'Facturación Mensual',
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
        // columna 1 = [0=nombre, 1=puesto, 2=pais]
        table.column(4, { search: 'applied' }).data().each(function (val) {            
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

} );  

</script>

</html>