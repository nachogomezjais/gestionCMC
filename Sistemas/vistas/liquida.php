<style>
/* #tblLegajos thead {
    font-family: Verdana;
    background-color: #ff851b;
    color: #fff;
    font-size: 12px;
}

#tblLegajos tbody {
    background-color: #ffff;
    color: #111111;
    font-size: 12px;
    font-family: Verdana;
}

#tblLegajos tfoot {
    background-color: #8a9597;
    color: #fff;
    font-size: 12px;
    font-family: Verdana;
}

.highcharts-figure,
.highcharts-data-table table {
    min-width: 320px;
    max-width: 800px;
    margin: 1em auto;
}

.highcharts-data-table table {
    font-family: Verdana, sans-serif;
    border-collapse: collapse;
    border: 1px solid #ebebeb;
    margin: 10px auto;
    text-align: center;
    width: 100%;
    max-width: 500px;
}

.highcharts-data-table caption {
    padding: 1em 0;
    font-size: 1.2em;
    color: #555;
}

.highcharts-data-table th {
    font-weight: 600;
    padding: 0.5em;
}

.highcharts-data-table td,
.highcharts-data-table th,
.highcharts-data-table caption {
    padding: 0.5em;
}

.highcharts-data-table thead tr,
.highcharts-data-table tr:nth-child(even) {
    background: #f8f8f8;
}

.highcharts-data-table tr:hover {
    background: #f1f7ff;
}

input[type="number"] {
    min-width: 50px;
} */
</style>

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Legajos Médicos</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg
                                xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-house" viewBox="0 0 16 16">
                                <path
                                    d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z" />
                            </svg>
                            Inicio</a></li>
                    <li class="breadcrumb-item active">
                        <a href="#" style="cursor: pointer;"
                            onclick="CargarContenido('vistas/liquida.php', 'content-wrapper')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                            </svg>
                            Legajos Médicos</a>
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
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Listado de Socios</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="tblLiqDescuentos"
                                        class="display compact table-bordered table-hover shadow">
                                        <thead>
                                            <tr>
                                                <th class="select-filter">Descuento</th>
                                                <th>Importe</th>
                                                <th class="select-filter">Código</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th class="select-filter">Descuento</th>
                                                <th></th>
                                                <th class="select-filter">Código</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
        <!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content -->


<div id="contenedorqwer" class="shadow-lg p-3 mb-5 bg-white"></div>

<div class="container">
    <div class="row">
        <div class="col-sm-12 col-md-6">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Gráfico Médicos Según Su Tipo</h3>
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
                    <div id="contenedorgraficodescpie" style="margin-bottom: 1em;" class="chart-display"></div>
                </div>
                <div class="card-footer text-muted">
                    Fuente: CMC
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-6">
            <div class="card card-info">
                <div class="card-header">
                    <h3 class="card-title">Gráfico Médicos por Departamentos</h3>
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
                    <div id="contenedorgraficodescbar" style="margin-bottom: 1em;" class="chart-display"></div>
                </div>
                <div class="card-footer text-muted">
                    Fuente: CMC
                </div>
            </div>
        </div>
    </div>
</div>

<script>

function buscaDescuentos(zmes, zanio) {
    $("#titulo").html("Listado descuentos realizados en el periodo: " + zmes + "/" + zanio);
    $.ajax({
            url: "vistas/descuentos.php",
            method: "POST",
            data: {zmes:zmes, zanio:zanio, opcion:1},
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            //alert(datos);
            var tableLiq=$('#tblLiqDescuentos').DataTable({
                "bDestroy": true,
                "processing": true,
                //"responsive": true,
                "paging": true,
                //"autoWidth": true,
                "searching": true,
                "info": true,
                dom: 'lBfrtip',
                data: datos,
                    "columns": [
                    
                    {"data": "Descuento"},
                    {"data": "Importe",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {"data": "Cod_Descu"},
                ],
                "columnDefs": [{ width: '5%', targets: 0 },
                             {  width: '20%', targets: 1 },
                             {  width: '15%', targets: 2 }],
                "order": [[1, 'desc']],             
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
                    var zcoldoce = api.column(1, {
                        page: 'current'
                    }).data().sum();
                    zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce);
                    $(api.column(1).footer()).html('Total: ' + zcoldoce);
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
                                column.search(val ? '^' + val + '$' : '', true, false).draw();
                            });
                        column.data().unique().sort().each(function(d, j) {
                            select.append('<option value="' + d + '">' + d + '</option>')
                        });
                    });
                }
 
            });
            var eitquetaejex = [];
            var datosgrafico = [];
            var datosgrafico1 = [];
            var resultado = [];
            for (i = 0; i < datos.length; i++) {
                eitquetaejex.push(datos[i]["Descuento"]);
                datosgrafico.push(parseFloat(datos[i]["Importe"]));
                datosgrafico1[i]=resultado.concat(datos[i]["Descuento"], parseFloat(datos[i]["Importe"])); 
            }
            console.log(datosgrafico1);
            g1(datosgrafico1)
            graficodesc(eitquetaejex, datosgrafico)
        });
        
}

function g1(datosgrafico1) {
    var container = $('#contenedorgraficodescpie');
    var chart = Highcharts.chart(container[0], {
    chart: {
        type: 'pie'
    },
    title: {
        text: ''
    },
    tooltip: {
        valueSuffix: '%'
    },
    subtitle: {
        text:
        ''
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
                    fontSize: '1.2em',
                    textOutline: 'none',
                    opacity: 0.7
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        }
    },
    series: [
        {
            name: 'Percentage',
            colorByPoint: true,
            data: datosgrafico1
            
        }
    ]
});    
    
}

function graficodesc(eitquetaejex, datosgrafico) {
    Highcharts.chart("contenedorgraficodescbar", {
    chart: {
        type: 'bar'
    },
    title: {
        text: '',
        align: 'left'
    },
    subtitle: {
        text:
            '',
        align: 'left'
    },
    xAxis: {
        categories: eitquetaejex,
        crosshair: true,
        accessibility: {
            description: ''
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Pesos'
        }
    },
    tooltip: {
        valueSuffix: ' Pesos'
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Importe',
            data: datosgrafico,
        }
    ]
});    
}


$(document).on('change', '#datepicker', function() {
    //alert($("#datepicker").val());
    // $("#carga").show();
    //$("#content").show();
    //$('#content').html(
    //'<div class="loading"><img src="images/loader.gif"/><br/>Un momento, por favor...</div>');
    var periodo = $("#datepicker").val();
    //var os = $("#ObrasSociales").val();
    //console.log(periodo.slice(0, 4));
    //console.log(periodo.slice(-2));
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    //alert(zmes + zanio);
    //var znroos = os.slice(0, 3);
    buscaDescuentos(zmes, zanio);
    //graficar(zmes, zanio)
});

$(document).ready(function() {
    //alert();
    var f = new Date();
    var zmesactual = (f.getMonth() + 1);
    var zmesactual = (zmesactual < 10 ? '0' : '') + zmesactual
    var zanioactual = f.getFullYear();
    var periodoinicial = $("#datepicker").val(zanioactual + '-' + zmesactual);
    var zmesinicial = periodoinicial.slice(-2);
    var zanioinicial = periodoinicial.slice(0, 4);
    buscaDescuentos(zmesactual, zanioactual)

});


</script>