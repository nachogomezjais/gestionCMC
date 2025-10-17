    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tesorería</h1>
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
                            onclick="CargarContenido('vistas/tesoreria.php', 'content-wrapper')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                            </svg>
                            Tesorería</a>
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

        <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Saldos Deudores Socios</h3>
                            </div>
                            <center> <div id="content" class="col-lg-12">
                                                    Contenido inicial...
                            </div></center>

                            <!-- /.card-header -->
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="tblSaldosRojos" class="display compact table-bordered table-hover shadow">
                                        <thead>
                                            <tr>
                                                <th class="select-filter">Nombre</th>
                                                <th>Importe</th>
                                                <th>Nro Socios</th>
                                                <th>MP</th>
                                                <th>Tipo</th>
                                                <th>Días Mora</th>
                                                <th>Fecha Desde</th>
                                                <th>Celular</th>
                                                <th>mail</th>
                                                <th>Dpto</th>
                                                <th>Fecha Inscrip.</th>
                                                <th>Antiguedad</th>
                                                <th>Tiene Plan Pago</th>
                                                <th>Fecha</th>
                                                <th>Detalle Plan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                            <th class="select-filter">Nombre</th>
                                                <th></th>
                                                <th>Nro Socios</th>
                                                <th>MP</th>
                                                <th>Tipo</th>
                                                <th>Días Mora</th>
                                                <th>Fecha Desde</th>
                                                <th>Celular</th>
                                                <th>mail</th>
                                                <th>Dpto</th>
                                                <th>Fecha Inscrip.</th>
                                                <th>Antiguedad</th>
                                                <th>Tiene Plan Pago</th>
                                                <th>Fecha</th>
                                                <th>Detalle Plan</th>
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
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->

    <script>
    
   function buscasaldoenrojo() {
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    $.ajax({
            url: "vistas/saldosenrojo.php",
            method: "POST",
            data:"",
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            //alert(datos);
            var tableLiq=$('#tblSaldosRojos').DataTable({
                "bDestroy": true,
                "processing": true,
                "responsive": true,
                "paging": true,
                //"autoWidth": true,
                "searching": true,
                "info": true,
                dom: 'lBfrtip',
                data: datos,
                    "columns": [
                    {"data": "Nombre"},                                        
                    {"data": "Importe",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Descripcion"},
                    {"data": "DiasEnMora"},
                    {"data": "FechaBaseEstadoRojo"},
                    {"data": "CelularParticular"},
                    {"data": "EMail"},
                    {"data": "Departamento"},
                    {"data": "FechaInscripcion"},
                    {"data": "AntigCMC"},    
                    {"data": "PlandePago"},    
                    {"data": "FechaPlandePago"},    
                    {"data": "DetallePlandePago"},    
                ],
                // "columnDefs": [{ width: '5%', targets: 0 },
                //              {  width: '1%', targets: 1 },
                //              {  width: '1%', targets: 2 },
                //              {  width: '5%', targets: 3 },
                //              {  width: '1%', targets: 4 }
                //              ],
                "order": [[1, 'asc']      
                         ],             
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
                eitquetaejex.push(datos[i]["Nombre"]);
                datosgrafico.push(parseFloat(datos[i]["Importe"]));
                datosgrafico1[i]=resultado.concat(datos[i]["Descuento"], parseFloat(datos[i]["Importe"])); 
            }
            //console.log(datosgrafico1);
            //g1(datosgrafico1)
            //graficodesc(eitquetaejex, datosgrafico)
            $("#content").hide();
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



$(document).ready(function() {
    buscasaldoenrojo()

});

    
    </script>
    