<?php
    // require_once("conexion.php");
    
    // $Sql=$conexion->prepare("CALL `pa_legajos`();");
    // $Sql->execute();
    // $ListaTabla=$Sql->fetchAll();
?>

<style>
#tblLegajos thead {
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

#tblNotas thead {
    font-family: Verdana;
    background-color: #ff851b;
    color: #fff;
    font-size: 12px;
}

#tblNotas tbody {
    background-color: #ffff;
    color: #111111;
    font-size: 12px;
    font-family: Verdana;
}

#tblNotas tfoot {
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
}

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
                    <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
                    <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/legajos.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Legajos Médicos</a>
                    </li>
                    </li>                         						 
						 <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Estadísticas</a>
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
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title">Listado de Socios</h3>
                                
                                    <a class="btn btn-info" role="button" href="#"  onclick="CargarContenido('vistas/estadistica.php', 'content-wrapper')">
                                        <p>Ver Estadísticas</p>
                                    </a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                            <center> <div id="content" class="col-lg-12">
                                    Contenido inicial...
                            </div></center>
                                <div class="table-responsive">
                                    <table id="tblLegajos" class="display compact table-bordered table-hover shadow">
                                        <thead>
                                            <tr>
                                                <th>Nota</th>
                                                <th>Nro Soc</th>
                                                <th>Nombre</th>
                                                <th>MP</th>
                                                <th class="select-filter">Tipo</th>
                                                <th class="select-filter">Dpto</th>
                                                <th>Celular</th>
                                                <th>Email</th>
                                                <th>Fecha Inscrip</th>
                                                <th>Accion</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Nota</th>
                                                <th>Nro Soc</th>
                                                <th>Nombre</th>
                                                <th>MP</th>
                                                <th class="select-filter">Tipo</th>
                                                <th class="select-filter">Dpto</th>
                                                <th>Celular</th>
                                                <th>Email</th>
                                                <th>Fecha Inscrip</th>
                                                <th>Accion</th>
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
                <div id="contenedor" style="margin-bottom: 1em;" class="chart-display"></div>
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
                <div id="contenedordpto" style="margin-bottom: 1em;" class="chart-display"></div>
            </div>
            <div class="card-footer text-muted">
                Fuente: CMC
            </div>
        </div>
    </div>
</div>
</div>

<!-- Modal Notas-->
<div class="modal fade" id="ModalNotas" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Historial de Notificaciones</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="table-responsive">
            <table id="tblNotas" class="table table-bordered table-hover shadow" style="white-space: nowrap; overflow-x: auto;">
                <thead>
                    <tr>
                        <th>id</th>
                        <th>Fecha</th>
                        <th>Motivo</th>
                        <th>Tipo Notificación</th>
                        <th>Area</th>
                        <th>Medio</th>
                        <th>Usuario</th>
                        <th>Fecha Reg.</th>
                        <th>Socio</th>
                        <th>MP</th>
                        <th>Tipo</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
                <tfoot>
                    <tr>
                        <th>id</th>
                        <th>Fecha</th>
                        <th>Motivo</th>
                        <th>Tipo Notificación</th>
                        <th>Area</th>
                        <th>Medio</th>
                        <th>Usuario</th>
                        <th>Fecha Reg.</th>
                        <th>Socio</th>
                        <th>MP</th>
                        <th>Tipo</th>
                    </tr>
                </tfoot>
            </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>


<script>
$(document).ready(function() {
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    var table = $('#tblLegajos').DataTable({
        "bDestroy": true,
        "paging" : true,
        "responsive": true,
        "async" : false,
        //"autoWidth": true,
        "searching": true,
        dom: 'lBfrtip',
        "ajax": {
            "url": "vistas/listar2.php",
            "method": 'POST', //usamos el metodo POST       
            "dataSrc": ""
        },
        "columns": [
            {"data": "notif"},
            {"data": "IDNroInscripcion"},
            {"data": "Nombre"},
            {"data": "MatriculaProvincial"},
            {"data": "Descripcion"},
            {"data": "Departamento"},
            {"data": "CelularParticular"},
            {"data": "EMail"},
            {"data": "fecha"},
            {"data": "accion"}
        ],
        "order": [[1, 'asc']],
        "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
              },                   
        drawCallback: function() {
            $(".btn-group").addClass("btn-group-sm");
        },
        //----Funcion  para poner filtros en las columans Estado y Dpto-------------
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
        },
    });
    
    // Creamos el gr�fico con los datos iniciales    
    var container = $('#contenedor');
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
            data: chartData(table),
        }, ],
    });

    // En cada seleccion de filtro, actualiza los datos en el gr�fico.
    table.on('draw', function() {
        chart.series[0].setData(chartData(table));
    });
    //funcion chartData
    function chartData(table) {
        var filasAfectadas = {};
        // Contamos el n�mero de entradas para cada puesto (Puesto) 
        // columna 1 = [0=nombre, 1=puesto, 2=pais]
        table.column(4, {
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

    var containerdpto = $('#contenedordpto');
    var chart1 = Highcharts.chart(containerdpto[0], {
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
            data: chartData(table),
        }, ],
    });

  // En cada seleccion de filtro, actualiza los datos en el gr�fico.
  table.on('draw', function() {
        chart1.series[0].setData(chartDatadpto(table));
    });
    //funcion chartData
    function chartDatadpto(table) {
        var filasAfectadas = {};
        // Contamos el n�mero de entradas para cada puesto (Puesto) 
        // columna 1 = [0=nombre, 1=puesto, 2=pais]
        table.column(5, {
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
            //console.log(filasAfectadas); //nos muestra la cantidad filas seleccionadas
            //console.log("clave: "+clave+" cantidad: "+cantidad);
            return {
                name: clave,
                y: cantidad,
            };

        });
    }
    $("#content").hide(); 
    
});


$(document).on('click', '.btnVerNotas', function() {
    var znrosoc = $(this).closest("tr").find('td:eq(1)').text();
    //alert(znrosoc);

    $.ajax({
            url: "vistas/notas.php",
            method: "POST",
            //data: {zmes: zmes, zanio: zanio},
            data: { znrosoc:znrosoc},
            dataSrc: ""
        })
        .done(function(resultado) {
                var datos = JSON.parse(resultado);
                //console.log(datos);
                if (datos.length >0) {
                 znombre=datos[0].Nombre;
                 zmp=datos[0].MP;
                 ztipo=datos[0].TipoSocio;
                // alert(znombre);
                // alert(zmp);
                // alert(ztipo);
                $('#tblNotas').DataTable( {
                "bDestroy": true,
                "processing": true,
                "paging" : true,
                "searching": true,
                "info":true,
                "autoWidth": true,
                dom: 'lBfrtip',
                data : datos,
                "columns": [
                    {"data": "id"},                                        
                    {"data": "FechaMensaje"},                                        
                    {"data": "Motivo"},                                        
                    {"data": "Mensaje"},
                    {"data": "Area"},  
                    {"data": "MedioComunicacion"},
                    {"data": "NombreUsuario"},
                    {"data": "FechaRegistro"},
                    {"data": "Nombre"},
                    {"data": "MP"},
                    {"data": "TipoSocio"}
                ],
                "order": [[0, 'Desc']],            
                    "language": {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                }  
                });  
                $(".modal-header").css("background-color", "#5D6D7E");
                $(".modal-footer").css("background-color", "#F2F4F4");
                $(".modal-header").css("color", "white");
                $('.modal-title').html("Historial de Notificaciones: " + znombre + " MP: " + zmp + " Estado: " + ztipo);
                //$('.modal-title').html("Historial de Notificaciones: ");	
                $("#ModalNotas").modal("show");
                }
                else{
                    $(".modal-header").css("background-color", "#5D6D7E");
                    $(".modal-footer").css("background-color", "#F2F4F4");
                    $(".modal-header").css("color", "white");
                    $('.modal-title').html("Historial de Notificaciones: No hay datos para mostrar");	
                    $("#ModalNotas").modal("show");
                    //alert("No hay datos para mostrar");
                }
         })
        .fail(function() {
             alert( "error" );
         })

     

})

</script>