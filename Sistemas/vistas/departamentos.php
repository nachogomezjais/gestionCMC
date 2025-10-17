<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Departamentos</h1>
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
                            onclick="CargarContenido('vistas/departamentos.php', 'content-wrapper')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                                <path
                                    d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                            </svg>
                            Departamentos</a>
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
                        <h3 class="card-title">Seleccione un periodo</h3>
                            <br>
                            
                            <div class="row">
                                <div style="width: 200px;">
                                    <!-- <label>Desde:</label> -->
                                    <input type="month" class="form-control" name="datepickerdesdedptos" id="datepickerdesdedptos">
                                </div>
                                <!-- <div style="width: 200px;">
                                    <label>Hasta:</label>
                                    <input type="month" class="form-control" name="datepickerhastadptos" id="datepickerhastadptos">
                                </div> -->
                            </div>    
                    </div>
                    <center>
                        <div id="content" class="col-lg-12">
                            Contenido inicial...
                        </div>
                    </center>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tbldptos" class="display compact table-bordered table-hover shadow">
                                <thead>
                                    <tr>
                                        <th class="select-filter">Descripcion</th>
                                        <th class="select-filter">Días Ocupados</th>
                                        <th class="select-filter">Nombre</th>
                                        <th class="select-filter">Codigo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th class="select-filter">Descripcion</th>
                                        <th class="select-filter">Días Ocupados</th>
                                        <th class="select-filter">Nombre</th>
                                        <th class="select-filter">Codigo</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <!-- /.card-body -->

                    <div class="col-sm-12 col-md-6">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title" id="titulografico">Gráfico Resumen Departamentos</h3>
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
                                <div id="contenedor1" style="margin-bottom: 1em;" class="chart-display"></div>
                            </div>
                            <div class="card-footer text-muted">
                                Fuente: CMC
                            </div>
                        </div>
                    </div>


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
function buscadatosdptos(zfechadesde, zfechahasta) {
    $("#content").show();
    $('#content').html(
        '<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    $.ajax({
            url: "vistas/datosdptos.php",
            method: "POST",
            data: {zfechadesde:zfechadesde, zfechahasta:zfechahasta},
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            //alert(datos);
            var table1 = $('#tbldptos').DataTable({
                "bDestroy": true,
                "processing": true,
                "responsive": true,
                "paging": true,
                //"autoWidth": true,
                "searching": true,
                "info": true,
                dom: 'lBfrtip',
                data: datos,
                "columns": [{
                        "data": "Descripcion"
                    },
                    {
                        "data": "diasocupados"
                    },
                    {
                        "data": "Nombre"
                    },
                    {
                        "data": "Codigo"
                    },
                ],

                "columnDefs": [{
                        width: '0.5%',
                        targets: 0
                    },
                    {
                        width: '5%',
                        targets: 1
                    },
                    {
                        width: '2%',
                        targets: 2
                    }
                ],
                "order": [
                    [0, 'asc']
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
                    var zcoldoce = api.column(1, {page: 'current'}).data().sum();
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
                                column.search(val ? '^' + val + '$' : '', true, false)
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

function creargrafico1(table1) {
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
        table1.column(0, {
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
        var zmesactual =(f.getMonth() + 1);
        zmesactual = (zmesactual < 10 ? '0' : '') + zmesactual
        var zanioactual = f.getFullYear();

        $("#datepickerdesdedptos").val(zanioactual + '-' + zmesactual);
        $("#datepickerhastadptos").val(zanioactual + '-' + zmesactual);

        var zfechadesde= zanioactual+'-'+zmesactual+'-01';
        var zfechahasta= zanioactual+'-'+zmesactual+'-30';
    
    buscadatosdptos(zfechadesde, zfechahasta)
    
});


$(document).on('change', '#datepickerdesdedptos', function(){
 
        var periododesde = $("#datepickerdesdedptos").val();
        var zmesdesde = periododesde.slice(-2);
        var zanio = periododesde.slice(0, 4); 
        var zfechadesde= zanio+'-'+zmesdesde+'-01';

        /*var periodohasta = $("#datepickerhastadptos").val();
        var zmeshasta = periodohasta.slice(-2);
        var zaniohasta = periododesde.slice(0, 4); */

        var zfechahasta= zanio+'-'+zmesdesde+'-'+'-30';

        //buscadatosdptos(zfechadesde, zfechahasta)
});

/*$(document).on('change', '#datepickerhastadptos', function(){
        var periododesde = $("#datepickerdesdedptos").val();
        var zmesdesde = periododesde.slice(-2);
        var periodohasta = $("#datepickerhastadptos").val();
        var zmeshasta = periodohasta.slice(-2);
        var zanio = periodohasta.slice(0, 4); 
});*/

</script>