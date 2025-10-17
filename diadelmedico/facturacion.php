<?php
session_start();
include("config.php");   
include("encabezado.php");   
?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">
        <!-- <h1 class="mt-4">Facturación</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Facturación</li>
        </ol> -->
        <br>
        <div class="row">
            <div class="col-xl-3 col-md-6">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">Obras Sociales</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="inicio.php">Ver Detalle</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">Facturación</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="facturacion.php">Ver Detalle</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <!-- <div class="col-xl-3 col-md-6">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">Success Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">Danger Card</div>
                    <div class="card-footer d-flex align-items-center justify-content-between">
                        <a class="small text-white stretched-link" href="#">View Details</a>
                        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                    </div>
                </div>
            </div> -->
        </div>
        <!-- <div class="row">
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-area me-1"></i>
                        Area Chart Example
                    </div>
                    <div class="card-body"><canvas id="myAreaChart" width="100%" height="40"></canvas></div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-chart-bar me-1"></i>
                        Bar Chart Example
                    </div>
                    <div class="card-body"><canvas id="myBarChart" width="100%" height="40"></canvas></div>
                </div>
            </div>
        </div> -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Consulta Facturación
            </div>
            <div class="card-body">

            <form role="form" id ="form3" name="form3" action="http://www.cbcat.org.ar/admincbc/pdf/" method="post" target="_blank">
            <!-- <form role="form" id ="form3" name="form3" action="http://localhost/admincbc/pdf/" method="post" target="_blank">                 -->
                <div class="row">

                    <div class="col-xl-3 col-md-3">
                        <label>Seleccione un periodo:</label>
                        <input type="month" class="form-control" name="datepicker" id="datepicker">
                    </div>

                    <div class="col-xl-3 col-md-4">
                                <label>Seleccione una Obra Social:</label>
                                <select class="form-control" name="ObrasSociales" id="ObrasSociales" required>
                                    <option selected disabled hidden>Elige una opción</option>                        
                                    <?php
                                        $queryos = $connect->prepare("SELECT CODSOC, SIGLA, UH, NOMPREPAGA, NOMEN, TIPO FROM OBRASOC WHERE ESTADO='HABILITADA' ORDER BY CODSOC");
                                        $queryos->execute();
                                        $dataos = $queryos->fetchAll();
                                        foreach ($dataos as $valoresos):
                                        echo '<option>'.$valoresos["CODSOC"].'-'.$valoresos["SIGLA"].'</option>';
                                        endforeach;
                                    ?>
                                </select> 
                    </div>

                    <div class="col-xl-3 col-md-4">
                                <label>Seleccione una Bioquímico:</label>
                                <select class="form-control" name="ObrasSociales" id="ObrasSociales" required>
                                    <option selected disabled hidden>Elige una opción</option>                        
                                    <?php
                                        $queryos = $connect->prepare("SELECT DISTINCT MATRICULA, NombreProf
                                        FROM ListaFactu
                                        WHERE CODSOC='007' AND MES_FAC=9 AND ANIO_FAC=2023
                                        ORDER BY NombreProf;
                                        ");
                                        $queryos->execute();
                                        $dataos = $queryos->fetchAll();
                                        foreach ($dataos as $valoresos):
                                        echo '<option>'.$valoresos["MATRICULA"].'-'.$valoresos["NombreProf"].'</option>';
                                        endforeach;
                                    ?>
                                </select> 
                    </div>                    

                    <div class="col-xl-3 col-md-3">
                        <label>Planilla Resumen Facturación</label>
                        <button type="submit" class="form-control">Vista Previa</button>
                    </div>         
                </div>
            </form>	

            <!-- <center><img id="carga" src="https://media.tenor.com/1qrYT711uEoAAAAC/cargando.gif"/></center> -->

            <center> <div id="content" class="col-lg-12">
                Contenido inicial...
            </div></center>

            <hr>
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-striped table-bordered hover" style="width:100%">
                        <thead>
                            <tr>
                                <th>Nro</th>
                                <th>Sigla</th>
                                <th>Mes</th>
                                <th>Año</th>
                                <th class="select-filter">Matricula</th>
                                <th class="select-filter">Nombre Bioq.</th>
                                <th>Nro Afil.</th>
                                <th class="select-filter">Nombre Afil.</th>
                                <th class="select-filter">Nro Orden</th>
                                <th class="select-filter">Fecha Pract.</th>
                                <th class="select-filter">Código</th>
                                <th>Cant</th>
                                <th>UB</th>
                                <th>Valor UB</th>
                                <th>Total</th>    
                                <!-- <th>Acciones</th> -->
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>Nro</th>
                                <th>Sigla</th>
                                <th>Mes</th>
                                <th>Año</th>
                                <th class="select-filter">Matricula</th>
                                <th class="select-filter">Nombre Bioq.</th>
                                <th>Nro Afil.</th>
                                <th class="select-filter">Nombre Afil.</th>
                                <th class="select-filter">Nro Orden</th>
                                <th class="select-filter">Fecha Pract.</th>
                                <th class="select-filter">Código</th>
                                <th>Cant</th>
                                <th>UB</th>
                                <th>Valor UB</th>
                                <th>Total</th>    
                                <!-- <th>Acciones</th> -->
                            </tr>
                        </tfoot>
                    </table>
                </div>                    
            </div>
        </div>
    </div>
</main>

<?php
include("pie.php");   
?>

<script>
function deshabilitaRetroceso(){
    window.location.hash="no-back-button";
    window.location.hash="Again-No-back-button" //chrome
    window.onhashchange=function(){window.location.hash="no-back-button";}
}
</script>

<script>
        //$(document).ready(function(){    

        $("#ObrasSociales").val("001-IOSFA");
        var osinicial= $("#ObrasSociales").val();
        var znroosinicial= osinicial.slice(0, 3); 

        var f = new Date();
        var zmesactual=f.getMonth()+1; 
        var zmesactual =  (zmesactual<10 ? '0' : '') + zmesactual 
        var zanioactual=f.getFullYear();

        var periodoinicial = $("#datepicker").val(zanioactual+'-'+zmesactual);

        var zmesinicial = periodoinicial.slice(-2);
        var zanioinicial = periodoinicial.slice(0, 4); 

        ListaOS(zmesactual, zanioactual, znroosinicial)

         $(document).on('click', '#listaresumenfactura', function(){
           alert("PDF");
        });


        $(document).on('change', '#ObrasSociales', function(){
                // $("#carga").show();
                $("#content").show();
                $('#content').html('<div class="loading"><img src="images/loader.gif"/><br/>Un momento, por favor...</div>');
                var periodo = $("#datepicker").val();
                var os = $("#ObrasSociales").val();
                console.log(periodo.slice(0, 4));
                console.log(periodo.slice(-2));

                var zmes = periodo.slice(-2);
                var zanio = periodo.slice(0, 4); 
                var znroos= os.slice(0, 3); 

                ListaOS(zmes, zanio, znroos)
        });

        $(document).on('change', '#datepicker', function(){

                //alert($("#datepicker").val());
                // $("#carga").show();
                $("#content").show();
                $('#content').html('<div class="loading"><img src="images/loader.gif"/><br/>Un momento, por favor...</div>');

                var periodo = $("#datepicker").val();
                var os = $("#ObrasSociales").val();

                //console.log(periodo.slice(0, 4));
                //console.log(periodo.slice(-2));

                var zmes = periodo.slice(-2);
                var zanio = periodo.slice(0, 4); 
                var znroos= os.slice(0, 3); 

                ListaOS(zmes, zanio, znroos)
            });
        
            function ListaOS(zmes, zanio, znroos){
                var opcion=1;
                $.ajax({
                url: "Listafacturacion.php",
                method: "POST",
                data: {zmes:zmes, zanio:zanio, znroos:znroos, opcion:opcion},
                dataSrc:""
                })
                .done(function(resultado) {
                    var datosesp=JSON.parse(resultado)
                    //console.log(datosesp);
                    $("#datatablesSimple").DataTable({
                        "bDestroy": true,
                        "paging" : true,
                        "responsive": true,
                        "async" : false,
                        "autoWidth": true,
                        "searching": true,
                        //serverSide: true,
                        // dom: 'Bfrtip',
                        dom: 'lBfrtip',
                        // dom: 'B<"float-left"i><"float-right"f>t<"float-left"l><"float-right"p><"clearfix">',
                        buttons: [{
                            extend:    'excelHtml5',
                            footer: true,
                            text:      '<i class="fa fa-file-excel"></i>',
                            titleAttr: 'Exportar a Excel',
                            className: 'btn btn-success'
                        },                                
                        {
                            extend:    'pdfHtml5',
                            footer: true,
                            text:      '<i class="fa fa-file-pdf"></i>',
                            titleAttr: 'Imprime en PDF',
                            className: 'btn btn-danger',
                        },
                        {
                            extend: 'print',
                            init: (api, node, config) => $(node).removeClass('btn-secondary'),
                            className: 'btn btn-success',
                            text: '<i class="fas fa-print"></i> Imprimir ',
                            className: 'btn btn-success',
                        },
                        {
                            extend:    'copyHtml5',
                            footer: true,
                            text:      '<i class="fa fa-file"></i>',
                            titleAttr: 'Copiar',
                            className: 'btn btn-dark',
                        },
                        {
                            extend:    'csvHtml5',
                            footer: true,
                            text:      '<i class="fa fa-file-text"></i>',
                            titleAttr: 'Exportar a CSV Formato Texto',
                            className: 'btn btn-info',
                            
                        },
                        {
                            extend: 'colvis',
                            className: 'btn btn-success',
                        },
                        ],
                        data : datosesp,
                        "columns": [
                        {"data": "CODSOC"},
                        {"data": "SIGLA"},            
                        {"data": "MES_FAC"},
                        {"data": "ANIO_FAC"},
                        {"data": "MATRICULA"},
                        {"data": "NombreProf"},
                        {"data": "NUM_AFIL"},
                        {"data": "NombreAfil"},
                        {"data": "NUM_COMP"},
                        {"data": "FECHA_PRA"}, 
                        {"data": "COD_PRESTA"},                                                                                                                
                        {"data": "CANTIDAD"},
                        {"data": "UNI_HON"},                                                                                                                                                                                                
                        {"data": "COE_UH"},                                                                                                                                                                        
                        {"data": "TOTAL"}
                        ],
                        order: [[5, 'asc']],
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
                                "emptyTable": "Ningún dato disponible en esta tabla",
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
                                },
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
                            "drawCallback":function(){

                                //alert("La tabla se está recargando"); 
                                // var api = this.api();
                                // $(api.column(12).footer()).html(
                                //     'Total: '+api.column(12, {page:'current'}).data().sum()
                                // )
                                var api = this.api();
                                //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
                                var zcoldoce=api.column(14, {page:'current'}).data().sum();
                                zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce); 
                                $(api.column(14).footer()).html('Total: '+zcoldoce);		                                

                            },
                            
                        });
                        // $("#carga").hide();
                        $("#content").hide();
                        
                    }) 
                    .fail(function(){
                        //alert( "error" );
                        Swal.fire("Atención", "Se produjo un error al consultar los datos. Por favor volver a intentar", "error");
                        ListaOS(zmes, zanio, "001")
                        $("#content").hide();
                    })
            };
//});    	            
</script>
</body>
</html>
