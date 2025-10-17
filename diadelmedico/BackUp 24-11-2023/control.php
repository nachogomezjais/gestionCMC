
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <!-- <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

     Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">  -->

<?php
 //include("referenciascss.php");   
?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">

    <!-- Custom fonts for this template -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.7.2/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.css" />
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">
	
	<!-- DataTables para botones -->		
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  		
	

	<!-- CDN para iconos por ejemplo de los botones -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">  
    <title>Circulo Medico de Catamarca</title>
<!-- Image and text -->
<nav class="navbar navbar-dark bg-dark">
  <a class="navbar-brand" href="#">
    <!-- <img src="http://www.cirmedcat.org.ar/assets/img/logoBase.png"  class="d-inline-block align-top" alt=""> -->
    <h3>C.M.C. Administrador</h3>
  </a>
</nav>

  </head>
  <style>

    table.dataTable thead {
    font-family: Verdana;
    background-color:#ff851b; 
    color:#fff;
    font-size: 12px;
    font-weight: lighter;
    }

    table.dataTable tbody {
    /* background-color:#ffff; */
    /* color:#111111; */
    font-size: 12px;
    font-family: Verdana;
    /* font-weight: lighter; */
    }

    table.dataTable tfoot {
    background-color:#8a9597;
    color:#fff;
    font-size: 12px;
    font-family: Verdana;
    font-weight: lighter;
    }   
   </style>

  <body>

    <div class="container-fluid">


                <br>
                <div class="alert alert-primary" role="alert">
                    <h5>CONTROL COMPRA/RESERVAS TARJETAS CENA Y ASADO DIA DEL MEDICO</h5>     
                </div>
                <div class="card collapse.show">
                <div class="card-header bg-info text-white">
                    <h5>Listado Control Cena</h5>
                </div>
                <div class="card-body">
                   
                        <div class="table-responsive">
                            <table id="tablacena" class="table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Cant Personas</th>                                    
                                        <th>Importe Total</th>
                                        <th>Tarjeta</th>
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cant Titular</th>
                                        <th>Importe Titular</th>
                                        <th>Cant Acomp</th>
                                        <th>Importe Acomp</th>
                                        <th>Codigo Reserva</th>
                                        <th>Fecha Registro</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Cant Personas</th>                                    
                                        <th>Importe Total</th>
                                        <th>Tarjeta</th>
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cant Titular</th>
                                        <th>Importe Titular</th>
                                        <th>Cant Acomp</th>
                                        <th>Importe Acomp</th>
                                        <th>Codigo Reserva</th>
                                        <th>Fecha Registro</th>
                                    
                                    </tr>
                                </tfoot>
                            </table>
                        </div>                        
                </div>
                </div>
                <hr class="border-2"> 
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>Listado Control Asado</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">    
                            <table id="tablaasado" class="table table-bordered  display nowrap" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Cant Personas</th>                                    
                                        <th>Importe Total</th>
                                        <th>Tarjeta</th>
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th class="select-filter">Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cant Titular</th>
                                        <th>Importe Titular</th>
                                        <th>Cant Acomp</th>
                                        <th>Importe Acomp</th>
                                        <th>Codigo Reserva</th>
                                        <th>Fecha Registro</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Cant Personas</th>
                                        <th>Importe Total</th>
                                        <th>Tarjeta</th>
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th class="select-filter">Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cant Titular</th>
                                        <th>Importe Titular</th>
                                        <th>Cant Acomp</th>
                                        <th>Importe Acomp</th>
                                        <th>Codigo Reserva</th>
                                        <th>Fecha Registro</th>
                                    
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    </div>

    </div>
   
   
   <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap4.min.js"></script>


      <!--  Datatables JS-->
      <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.js"></script>   
    <!-- SUM()  Datatables-->
    <script src="https://cdn.datatables.net/plug-ins/1.10.20/api/sum().js"></script>

    <!--Export-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.5/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>
<?php
// include("referenciasjs.php");   
?> 


    <script>
    function listacena(){
        var table = $('#tablacena').DataTable({
                "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "bDestroy": true,
                "async" : true,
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
                        titleAttr: 'Ocultar/Mostrar Columnas'
                    },
                    {
                        extend: 'print',
                        init: (api, node, config) => $(node).removeClass('btn-secondary'),
                        className: 'btn btn-success',
                        text: '<i class="fas fa-print"></i> Imprimir ',
                        className: 'btn btn-success',
                    }

                ],                
                "ajax":{            
                    "url": "listacontrolcena.php", 
                    "method": "POST", //usamos el metodo POST
                    "data":{opcion:1}, //enviamos opcion 4 para que haga un SELECT
                    "dataSrc":""
                },		
                "columns":[
                    {"data": "cantpersonas"},                    
                    {"data": "importetotal"},
                    {"data": "id"},
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Nombre"},
                    {"data": "DNI"},
                    {"data": "nrocelular"},
                    {"data": "mail"},
                    {"data": "cantidadTitular"},
                    {"data": "importetitular"},
                    {"data": "cantAcomp"},
                    {"data": "importeAcomp"},
                    {"data": "codigoreserva"},
                    {"data": "FechaRegistro"},
                    ],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
                //----Funcion  para poner filtros en las columans Sub Codigo, Practicat, etc..-------------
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
                    "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                    },
					//----Funcion  para poner sumar las columans TH, TG , etc..-------------
                    "drawCallback":function(){
                      //alert("La tabla se está recargando"); 
                      var api = this.api();
                      $(api.column(7).footer()).html('Cant. Titular: '+api.column(7, {page:'current'}).data().sum());
					  
                      var api8 = this.api();
                      //$(api1.column(11).footer()).html('Total H: '+api1.column(11, {page:'current'}).data().sum());
					  var zocho=api.column(8, {page:'current'}).data().sum();
					  zocho = $.fn.dataTable.render.number(',', '.', 2, '').display(zocho); 
					  $(api.column(8).footer()).html('Total Titular: '+zocho);					  
					  
                      var api9 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var znueve=api.column(9, {page:'current'}).data().sum();
					  znueve = $.fn.dataTable.render.number(',', '.', 0, '').display(znueve); 
					  $(api.column(9).footer()).html('Cant. Acomp.: '+znueve);	
					  
                      var api10 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zdiez=api.column(10, {page:'current'}).data().sum();
					  zdiez = $.fn.dataTable.render.number(',', '.', 2, '').display(zdiez); 
					  $(api.column(10).footer()).html('Total G.: '+zdiez);	

                      var api11 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zonce=api.column(0, {page:'current'}).data().sum();
					  zonce = $.fn.dataTable.render.number(',', '.', 0, '').display(zonce); 
					  $(api.column(0).footer()).html('Cant. Personas: '+zonce);	


                      var api12 = this.api();
                      //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
					  var zdoce=api.column(1, {page:'current'}).data().sum();
					  zdoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zdoce); 
					  $(api.column(1).footer()).html('Importe Total: '+zdoce);						  
                }                       	
            });
        }    

        function listaasado(){
        var table = $('#tablaasado').DataTable({
                "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "bDestroy": true,
                "async" : true,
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
                        titleAttr: 'Ocultar/Mostrar Columnas'
                    },
                    {
                        extend: 'print',
                        init: (api, node, config) => $(node).removeClass('btn-secondary'),
                        className: 'btn btn-success',
                        text: '<i class="fas fa-print"></i> Imprimir ',
                        className: 'btn btn-success',
                    }

                ],                
                "ajax":{            
                    "url": "listadocontrolasado.php", 
                    "method": "POST", //usamos el metodo POST
                    "data":{opcion:1}, //enviamos opcion 4 para que haga un SELECT
                    "dataSrc":""
                },		
                "columns":[
                    {"data": "cantpersonas"},
                    {"data": "importetotal"},
                    {"data": "id"},
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Nombre"},
                    {"data": "DNI"},
                    {"data": "nrocelular"},
                    {"data": "mail"},
                    {"data": "cantidadTitular"},
                    {"data": "importetitular"},
                    {"data": "cantAcomp"},
                    {"data": "importeAcomp"},
                    {"data": "codigoreserva"},
                    {"data": "FechaRegistro"},
                    ],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
                //----Funcion  para poner filtros en las columans Sub Codigo, Practicat, etc..-------------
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
                    "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                    },
					//----Funcion  para poner sumar las columans TH, TG , etc..-------------
                    "drawCallback":function(){
                      //alert("La tabla se está recargando"); 
                      var api = this.api();
                      $(api.column(7).footer()).html('Cant. Titular: '+api.column(7, {page:'current'}).data().sum());
					  
                      var api8 = this.api();
                      //$(api1.column(11).footer()).html('Total H: '+api1.column(11, {page:'current'}).data().sum());
					  var zocho=api.column(8, {page:'current'}).data().sum();
					  zocho = $.fn.dataTable.render.number(',', '.', 2, '').display(zocho); 
					  $(api.column(8).footer()).html('Total Titular: '+zocho);					  
					  
                      var api9 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var znueve=api.column(9, {page:'current'}).data().sum();
					  znueve = $.fn.dataTable.render.number(',', '.', 0, '').display(znueve); 
					  $(api.column(9).footer()).html('Cant. Acomp.: '+znueve);	
					  
                      var api10 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zdiez=api.column(10, {page:'current'}).data().sum();
					  zdiez = $.fn.dataTable.render.number(',', '.', 2, '').display(zdiez); 
					  $(api.column(10).footer()).html('Total G.: '+zdiez);	

                      var api11 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zonce=api.column(0, {page:'current'}).data().sum();
					  zonce = $.fn.dataTable.render.number(',', '.', 0, '').display(zonce); 
					  $(api.column(0).footer()).html('Cant. Personas: '+zonce);	


                      var api12 = this.api();
                      //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
					  var zdoce=api.column(1, {page:'current'}).data().sum();
					  zdoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zdoce); 
					  $(api.column(1).footer()).html('Importe Total: '+zdoce);						  
                }                    

            });
        }            

    $(document).ready(function(){

        listacena()
        listaasado()        
    });

	</script>
  </body>
</html>