<?php
   require_once("conexion.php");
?>

<style>
#tblfacturacion thead {
    font-family: Verdana;
    background-color: #ff851b;
    color: #fff;
    font-size: 12px;
}

#tblfacturacion tbody {
    background-color: #ffff;
    color: #111111;
    font-size: 12px;
    font-family: Verdana;
}

#tblfacturacion tfoot {
    background-color: #8a9597;
    color: #fff;
    font-size: 12px;
    font-family: Verdana;
}
</style>
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Facturación</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
                         <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/facturacion.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Facturación</a>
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
        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <center> <div id="content" class="col-lg-12">
                        Contenido inicial...
                </div></center>
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-factumensual-tab" data-toggle="pill"
                            data-target="#pills-factumensual" type="button" role="tab"
                            aria-controls="pills-factumensual" aria-selected="true">Facturación Mensual</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-factuporos-tab" data-toggle="pill"
                            data-target="#pills-factuporos" type="button" role="tab" aria-controls="pills-factuporos"
                            aria-selected="false">Facturación por Obra Social</button>
                    </li>
                    <!-- <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Contact</button>
                </li> -->
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <!-- Inicio Facturacion Mesual -->
                    <div class="tab-pane fade show active" id="pills-factumensual" role="tabpanel"
                        aria-labelledby="pills-factumensual-tab">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <!-- <h3 class="card-title">Facturación</h3> -->
                                        <div style="width: 200px;">
                                            <label>Seleccione un periodo:</label>
                                            <input type="month" class="form-control" name="datepicker" id="datepicker">
                                        </div>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="tblfacturacion" class="display compact table-bordered table-hover shadow">
                                                <thead>
                                                    <tr>
                                                        <th class="select-filter">Periodo Fact.</th>
                                                        <th class="select-filter">Nro OS</th>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">RazonSocial</th>
                                                        <th>Facturado</th>
                                                        <th class="select-filter">Fecha Liq.</th>
                                                        <th class="select-filter">Liquidado en:</th>
                                                        <th>%</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th class="select-filter">Periodo Fact.</th>
                                                        <th>Nro OS</th>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">RazonSocial</th>
                                                        <th></th>
                                                        <th class="select-filter">Fecha Liq.</th>
                                                        <th class="select-filter">Liquidado en:</th>
                                                        <th>%</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->

                                <div class="col-sm-12 col-md-6">
                                            <div class="card card-info">
                                                <div class="card-header">
                                                    <h3 class="card-title" id="titulografico">Gráfico Facturación Obra Social Mensual</h3>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body" id="contgrafico">
                                                    <!-- <canvas id="myChart" style="min-height: 250px; height: 370px; max-height: 370px; width: 100%">
                                                    </canvas> -->
                                                    <div id="contenedor1" style="margin-bottom: 1em;" class="chart-display"></div>
                                                </div>
                                                <div class="card-footer text-muted">
                                                    Fuente: CMC
                                                </div>
                                            </div>
                                        </div>                                  
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                        <!-- ..1. -->

                    </div>
                    <!-- Fin Facturacion Mesual -->
                    <!-- Inicio Facturacion por OS -->
                    <div class="tab-pane fade" id="pills-factuporos" role="tabpanel"
                        aria-labelledby="pills-factuporos-tab">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header" id="TabfacturacionOS">
                                        <!-- <h3 class="card-title">Facturación</h3> -->
                                        <div class="row">
                                            <div style="width: 400px;">
                                                <label>Seleccione una Obra Social:</label>
                                                <select class="form-control" name="ObrasSociales" id="ObrasSociales" required>
                                                    <option selected disabled hidden>Elige una opción</option>                        
                                                    <?php
                                                        $queryos = $conexion->prepare("SELECT IDObraSocial, Sigla FROM obrassociales WHERE Estado='Habilitada' ORDER BY Sigla");
                                                        $queryos->execute();
                                                        $dataos = $queryos->fetchAll();
                                                        foreach ($dataos as $valoresos):
                                                        //echo '<option>'.$valoresos["IDObraSocial"].'-'.$valoresos["Sigla"].'</option>';
                                                        echo '<option>'.$valoresos["Sigla"].'='.$valoresos["IDObraSocial"].'</option>';
                                                        endforeach;
                                                    ?>
                                                </select> 
                                                </div>
                                                <div style="width: 200px;">
                                                        <label>Desde:</label>
                                                        <input type="month" class="form-control" name="datepickerdesde" id="datepickerdesde">
                                                </div>
                                                <div style="width: 200px;">        
                                                        <label>Hasta:</label>
                                                        <input type="month" class="form-control" name="datepickerhasta" id="datepickerhasta">
                                                </div>        
                                        </div>    
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="tblfacturacionOS" class="display compact table-bordered table-hover shadow">
                                                <thead>
                                                    <tr>
                                                        <th class="select-filter">Periodo Fact.</th>
                                                        <th class="select-filter">Nro OS</th>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">RazonSocial</th>
                                                        <th>Facturado</th>
                                                        <th class="select-filter">Fecha Liq.</th>
                                                        <th class="select-filter">Liquidado en:</th>
                                                        <th>%</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th class="select-filter">Periodo Fact.</th>
                                                        <th>Nro OS</th>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">RazonSocial</th>
                                                        <th></th>
                                                        <th class="select-filter">Fecha Liq.</th>
                                                        <th class="select-filter">Liquidado en:</th>
                                                        <th>%</th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                </div>
                                <!-- /.card -->
                                        <div class="col-sm-12 col-md-6"> 
                                            <div class="card card-info">
                                                <div class="card-header">
                                                    <h3 class="card-title" id="titulografico">Gráfico Facturación por Obra Social</h3>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body" id="contgrafico">
                                                    <!-- <canvas id="myChart" style="min-height: 250px; height: 370px; max-height: 370px; width: 100%">
                                                    </canvas> -->
                                                    <div id="contenedor2" style="margin-bottom: 1em;" class="chart-display"></div>
                                                </div>
                                                <div class="card-footer text-muted">
                                                    Fuente: CMC
                                                </div>
                                            </div>
                                        </div>                                
                            </div>
                            <!-- /.col -->
                        </div>
                        <!-- /.row -->
                    </div>
                    <!-- Fin Facturacion por OS -->
                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                        ..3.</div>
                </div>


            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content -->
<script>

function buscafactu(zmes, zanio) {
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    $.ajax({
            url: "vistas/datos.php",
            method: "POST",
            data: {zmesdesde:"", zmeshasta:"", zmes:zmes, zanio:zanio, zgrupo: "", znroos:"", opcion:3},
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            var table1=$('#tblfacturacion').DataTable({
                "bDestroy": true,
                "responsive": true,
                "paging": true,
                //"autoWidth": true,
                "searching": true,
                "info": true,
                "async" : false,
                dom: 'lBfrtip',
                data: datos,
                "columns": [{"data": "PeriodoFact"},
                    {"data": "IDObraSocial"},
                    {"data": "Sigla"},
                    {"data": "Presentacion"},
                    {"data": "RazonSocial"},
                    {"data": "TotalGral",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {"data": "FechaLiquidacion"},
                    {"data": "PeriodoLiq"},
                    {"data": "Porcentaje"},
                ],
                "columnDefs": [{ width: '1%', targets: 0 },
                             {  width: '1%', targets: 1 },
                             {  width: '15%', targets: 2 }],
                //"order": [[2, 'desc']],                   
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
                "drawCallback": function() {
                    //alert("La tabla se está recargando"); 
                    // var api = this.api();
                    // $(api.column(12).footer()).html(
                    //     'Total: '+api.column(12, {page:'current'}).data().sum()
                    // )
                    var api = this.api();
                    //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
                    var zcoldoce = api.column(6, {
                        page: 'current'
                    }).data().sum();
                    zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce);
                    $(api.column(6).footer()).html('Total: ' + zcoldoce);
                },
                //----Funcion  para poner filtros en las columans ..-------------
                initComplete: function() {
                    this.api().columns('.select-filter').every(function() {
                        var column = this;
                        var select = $('<select><option value="">Todos</option></select>')
                            .appendTo($(column.footer()).empty())
                            .on('change', function() {
                                var val = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );

                                column
                                    .search(val ? '^' + val + '$' : '', true, false)
                                    .draw();
                            });

                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d +
                                '</option>')
                        });
                    });
                }
            });
            creargrafico1(table1)
            $("#content").hide();
        });
}

function ListaOS(zmesdesde, zmeshasta, zanio, znroos){
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    var opcion=4;
    $.ajax({
    url: "vistas/datos.php",
    method: "POST",
    data: {zmesdesde:zmesdesde, zmeshasta:zmeshasta, zmes:"", zanio:zanio, zgrupo: "", znroos:znroos, opcion:opcion},
    dataSrc:""
    })
    .done(function(resultado) {
        var datosOS=JSON.parse(resultado)
        //console.log(datosOS);
        //console.log(datosOS[1].TotalGral);
        var table2 =$("#tblfacturacionOS").DataTable({
            "bDestroy": true,
            "paging" : true,
            "responsive": true,
            "async" : false,
            "autoWidth": true,
            "searching": true,
            "async" : false,            
            dom: 'lBfrtip',
            data: datosOS,
            
            "columns": [{"data": "PeriodoFact"},
                {"data": "IDObraSocial"},
                {"data": "Sigla"},
                {"data": "Presentacion"},
                {"data": "RazonSocial"},
                {"data": "TotalGral", render: $.fn.dataTable.render.number(',', '.', 2, '')},
                {"data": "FechaLiquidacion"},
                {"data": "PeriodoLiq"},
                {"data": "Porcentaje"},
            ],
            order: [[0, 'asc']],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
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
                    var zcoldoce=api.column(5, {page:'current'}).data().sum();
                    zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce); 
                    $(api.column(5).footer()).html('Total: '+zcoldoce);		                                

                },
            });
            // $("#carga").hide();
            //alert(datosOS[1].Sigla);
            // $("#titulografico").text("Gráfico Facturación Obra Social: " + datosOS[1].Sigla);
            // var etiquetaejex = [];
            // var datosgrafico = [];
            
            // for (i = 0; i < datosOS.length; i++) {
            //         etiquetaejex.push(datosOS[i]["PeriodoFact"] + "-" + datosOS[i]["Presentacion"]);
            //         datosgrafico.push(Number(datosOS[i]["TotalGral"]));
            // };
            //console.log(etiquetaejex);
            creargrafico2(table2)
            $("#content").hide();
        }) 
        .fail(function(){
            //alert( "error" );
            Swal.fire("Atención", "Se produjo un error al consultar los datos. Por favor volver a intentar", "error");
            // ListaOS(zmes, zanio, "2")
            $("#content").hide();
        })
}

function creargrafico1(table1){
    // Creamos el gr�fico con los datos iniciales    
    var container = $('#contenedor1');
    var chart = Highcharts.chart(container[0], {
        chart: {
            type: 'pie',
        },
        title: {
            text: '',
        },
        plotOptions: {
        series: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: [{
                    enabled: true,
                    distance: 20
                }, {
                    enabled: true,
                    distance: -40,
                    format: '{point.percentage:.1f}%',
                    style: {
                        fontSize: '1em',
                        textOutline: 'none',
                        opacity: 0.7
                    },
                    filter: {
                        operator: '>',
                        property: 'percentage',
                        value: 3
                    }
                }]
            }
        },        
        series: [{
            data: chartData(table1),
        }, ],
    });

    // En cada seleccion de filtro, actualiza los datos en el gr�fico.
    table1.on('draw', function() {
        chart.series[0].setData(chartData(table1));
    });
    //funcion chartData
    function chartData(table1) {
        var filasAfectadas = {};
        // Contamos el n�mero de entradas para cada puesto (Puesto) 
        // columna 1 = [0=nombre, 1=puesto, 2=pais]
        table1.column(4, {
            search: 'applied'
        }).data().each(function(val) {
            if (filasAfectadas[val]) {
                filasAfectadas[val] += 1;
            } else {
                filasAfectadas[val] = 1;
                
            }
        });

        // Y mapeamos al formato que usa highcharts
        //usamos la funcion $map de jquery 
        //$.map(array, function(value, index){});

        return $.map(filasAfectadas, function(cantidad, clave) {
            console.log(filasAfectadas); //nos muestra la cantidad filas seleccionadas
            //console.log("clave: "+clave+" cantidad: "+cantidad);
            return {
                name: clave,
                y: cantidad,
            };

        });
    }    
    // //var temperaturas_interior = [20,21,18,22,19,21,23];
    //  var temperaturas_interior = datosgrafico;
    //  var temperaturas_exterior = [10,12,9,11,10,15,16];
    //  var fechas = ['01-01-2021', '10-01-2021', '20-01-2021', '30-01-2021', '10-02-2021', '20-02-2021', '28-02-2021'];
 
    //  /*CONSTRUCCIÓN DE LA GRÁFICA*/
    //      Highcharts.chart('contenedor', {
    //          chart: {
    //              type: 'line'
    //          },                
    //      title: {
    //          text: 'Grafico'
    //      },
    //      xAxis: {
    //          categories: etiquetaejex,
    //          type: 'column'
    //      }, 
    //      series: [{
    //          name: 'Facturación',
    //          data: (function(){
    //              var data = [];
    //              for(var i=0; i < datosgrafico.length; i++){

    //                  var fecha = fechas[i];
    //                  var fecha_sin_guion = fecha.split("-");
    //                  var fecha_timestamp = new Date( fecha_sin_guion[2], fecha_sin_guion[1] - 1, fecha_sin_guion[0]);
                   
    //                  //data.push([fecha_timestamp.getTime(), temperaturas_interior[i]]);
    //                  data.push([datosgrafico[i]]);
    //              }
    //              return data;
    //          })()
    //      }],

    //      credits: {
    //          enabled: false
    //      }
    //  });
}

function creargrafico2(table2){
    // Creamos el gr�fico con los datos iniciales    
    var container = $('#contenedor2');
    var chart = Highcharts.chart(container[0], {
        chart: {
            type: 'pie',
        },
        title: {
            text: '',
        },
        plotOptions: {
        series: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: [{
                    enabled: true,
                    distance: 20
                }, {
                    enabled: true,
                    distance: -40,
                    format: '{point.percentage:.1f}%',
                    style: {
                        fontSize: '1em',
                        textOutline: 'none',
                        opacity: 0.7
                    },
                    filter: {
                        operator: '>',
                        property: 'percentage',
                        value: 3
                    }
                }]
            }
        },        
        series: [{
            data: chartData(table2),
        }, ],
    });

    // En cada seleccion de filtro, actualiza los datos en el gr�fico.
    table2.on('draw', function() {
        chart.series[0].setData(chartData(table2));
    });
    //funcion chartData
    function chartData(table2) {
        var filasAfectadas = {};
        // Contamos el n�mero de entradas para cada puesto (Puesto) 
        // columna 1 = [0=nombre, 1=puesto, 2=pais]
        table2.column(4, {
            search: 'applied'
        }).data().each(function(val) {
            if (filasAfectadas[val]) {
                filasAfectadas[val] += 1;
            } else {
                filasAfectadas[val] = 1;
                
            }
        });

        // Y mapeamos al formato que usa highcharts
        //usamos la funcion $map de jquery 
        //$.map(array, function(value, index){});

        return $.map(filasAfectadas, function(cantidad, clave) {
            console.log(filasAfectadas); //nos muestra la cantidad filas seleccionadas
            //console.log("clave: "+clave+" cantidad: "+cantidad);
            return {
                name: clave,
                y: cantidad,
            };

        });
    }    
}

$(document).ready(function() {
        var f = new Date();
        var zanioactual = f.getFullYear();
        //var zmesactual =(f.getMonth() + 1) - 1;
        //zmesactual = (zmesactual < 10 ? '0' : '') + zmesactual
        
        var zmes=(f.getMonth()+1);

        if (zmes == 1) {
            var zmesactual=12;
            var zanioactual = zanioactual - 1;
        }else{
            var zmesactual = (f.getMonth() + 1)-1;
            var zmesactual = (zmesactual < 10 ? '0' : '') + zmesactual
            var zanioactual = zanioactual - 1;
        }        

        var periodoinicial = $("#datepicker").val(zanioactual + '-' + zmesactual);
        $("#datepickerdesde").val(zanioactual + '-' + '01');
        $("#datepickerhasta").val(zanioactual + '-' + zmesactual);
        //var zmesinicial = periodoinicial.slice(-2);
        var zanioinicial = periodoinicial.slice(0, 4);
        var zmes = zmesactual;
        var zanio = zanioactual;
        buscafactu(zmes, zanio)
        $("#ObrasSociales").val("ASOCIACION MUTUAL SANCOR=168");
        zmesdesde="01";
        ListaOS(zmesdesde, zmesactual, zanio, '168')

});

$(document).on('change', '#datepicker', function() {
        //alert($("#datepicker").val());
        // $("#carga").show();
        //$("#content").show();
        //$('#content').html(
        //'<div class="loading"><img src="images/loader.gif"/><br/>Un momento, por favor...</div>');
        var periodo = $("#datepicker").val();
        var zmes = periodo.slice(-2);
        var zanio = periodo.slice(0, 4);
        buscafactu(zmes, zanio);
});

$(document).on('change', '#datepickerdesde', function(){
        var periododesde = $("#datepickerdesde").val();
        var zmesdesde = periododesde.slice(-2);
        var periodohasta = $("#datepickerhasta").val();
        var zmeshasta = periodohasta.slice(-2);
        var zanio = periododesde.slice(0, 4); 
        var os = $("#ObrasSociales").val();
        //var znroos= os.slice(0, (os.indexOf('-')));
        var zigual= os.slice(os.indexOf('=')+1); 
        //console.log(os.slice(os.indexOf('=')+1));
        var znroos= zigual;         
        ListaOS(zmesdesde, zmeshasta, zanio, znroos)
});
$(document).on('change', '#datepickerhasta', function(){
        var periododesde = $("#datepickerdesde").val();
        var zmesdesde = periododesde.slice(-2);
        var periodohasta = $("#datepickerhasta").val();
        var zmeshasta = periodohasta.slice(-2);
        var zanio = periodohasta.slice(0, 4); 
        var os = $("#ObrasSociales").val();
        //var znroos= os.slice(0, (os.indexOf('-'))); 
        var zigual= os.slice(os.indexOf('=')+1); 
        //console.log(os.slice(os.indexOf('=')+1));
        var znroos= zigual;         
        ListaOS(zmesdesde, zmeshasta, zanio, znroos)
});

$(document).on('change', '#ObrasSociales', function(){
        var periododesde = $("#datepickerdesde").val();
        var zmesdesde = periododesde.slice(-2);
        var periodohasta = $("#datepickerhasta").val();
        var zmeshasta = periodohasta.slice(-2);
        var zanio = periodohasta.slice(0, 4);
        var os = $('#ObrasSociales').val();
        var zigual= os.slice(os.indexOf('=')+1); 
        //console.log(os.slice(os.indexOf('=')+1));
        var znroos= zigual;
        ListaOS(zmesdesde, zmeshasta, zanio, znroos)
        
});       


</script>