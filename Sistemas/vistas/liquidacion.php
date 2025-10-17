<?php
   require_once("conexion.php");
?>
<?php

$servidor = "66.97.34.80";

$usuario = "auto_gestioncmc";
$password = "Cmc_2019_12";
$basedato="auto_gestioncmc"; 

 try {
	$conexion1 = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);      
	$conexion1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//echo "Conexi?n realizada Satisfactoriamente";
	$conexion1->exec("set names utf8mb4");
}
catch(PDOException $e)
{
echo "La conexi?n ha fallado: " . $e->getMessage();
}


?>
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Liquidación</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
                         <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/liquidacion.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Liquidación</a>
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

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item"  role="presentation">
                        <button class="nav-link active" id="pills-factumensual-tab" data-toggle="pill"
                            data-target="#pills-factumensual" type="button" role="tab"
                            aria-controls="pills-factumensual" aria-selected="true">Descuentos por Liquidación</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <!-- <button class="nav-link" id="pills-factuporos-tab" data-toggle="pill"
                            data-target="#pills-factuporos" type="button" role="tab" aria-controls="pills-factuporos"
                            aria-selected="false">Deudas por Obra Social</button> -->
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
                                         <div id="titulo"></div> 
                                         <center> <div id="content" class="col-lg-12">
                                                    Contenido inicial...
                                        </div></center>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="tblLiqDescuentos" class="display compact table-bordered table-hover shadow">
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

                                    <!---Graficos----->
                                    <div class="row">
                                        <div class="col-sm-12 col-md-6">
                                            <div class="card card-info">
                                                <div class="card-header">
                                                    <h3 class="card-title">Gráfico Descuentos</h3>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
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
                                                    <h3 class="card-title">Gráfico Descuentos</h3>
                                                    <div class="card-tools">
                                                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-tool" data-card-widget="remove">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <div id="contenedorgraficodescbar" style="margin-bottom: 1em;" class="chart-display"></div>
                                                </div>
                                                <div class="card-footer text-muted">
                                                    Fuente: CMC
                                                </div>
                                            </div>
                                        </div>   
                                    </div>
                                    <!---Fin Graficos----->
                                <!-- /.card -->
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
                                    <div class="card-header">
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
                                        <!--<div class="table-responsive">-->
                                        <div>
                                            <table id="tbldeudasporos" class="display compact table-bordered table-hover shadow">
                                                <thead>
                                                    <tr>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th>Facturado</th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th>%</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th class="select-filter"></th>
                                                        <th></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
                                                        <th></th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter"></th>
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

function buscaDescuentos(zmes, zanio) {
    $("#titulo").html("Listado descuentos realizados en el periodo: " + zmes + "/" + zanio);
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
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
            g2(eitquetaejex, datosgrafico)
            $("#content").hide();
        });
        
}

function g1(datosgrafico1) {
    Highcharts.chart('contenedorgraficodescpie', {
    chart: {
        type: 'pie',
        options3d: {
            enabled: true,
            alpha: 35,
            beta: 0
        }
    },
    title: {
        text: ''
    },
    tooltip: {
        valueSuffix: ''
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
                    fontSize: '0.8em',
                    textOutline: 'none',
                    opacity: 0.7
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        },
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            depth: 35,
            dataLabels: {
                enabled: true,
                format: '{point.name}'
            }
        }        
    },
    series: [
        {
            name: 'Importe $',
            colorByPoint: true,
            data: datosgrafico1
            
        }
    ]
});    
    
}

function g2(eitquetaejex, datosgrafico) {
    Highcharts.chart("contenedorgraficodescbar", {
    chart: {
        type: 'column',
        options3d: {
            enabled: true,
            alpha: 10,
            beta: 25,
            depth: 70
        },
        panning: {
                enabled: true,
                type: 'xy'
            },
            panKey: 'alt',
            zooming: {
                type: 'xy'
            }         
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
        },
        series: {
            pointWidth: 5
        }
    },
    series: [
        {
            name: 'Importe',
            colorByPoint: true,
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