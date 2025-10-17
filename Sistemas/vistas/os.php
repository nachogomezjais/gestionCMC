<?php
   require_once("conexion.php");
?>

    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Deudas Obras Sociales</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg> Inicio</a></li>
                        <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/os.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                          Deudas O Sociales</a>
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
                            aria-controls="pills-factumensual" aria-selected="true">Deudas por Obra Social</button>
                    </li>
                    <li class="nav-item" role="presentation" id="TabOStresmeses">
                        <button class="nav-link" id="pills-factuporos-tab" data-toggle="pill"
                            data-target="#pills-factuporos" type="button" role="tab" aria-controls="pills-factuporos"
                            aria-selected="false">Obra Social que deben más de 3 meses</button>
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
                                        <!-- <div style="width: 200px;">
                                            <label>Seleccione un periodo:</label>
                                            <input type="month" class="form-control" name="datepicker" id="datepicker">
                                        </div> -->
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                    <center> <div id="content" class="col-lg-12">
                                                    Contenido inicial...
                                    </div></center>
                                        <div class="table-responsive">
                                            <table id="tblosdeudasmensuales" class="table table-bordered table-hover shadow">
                                                <thead>
                                                    <tr>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Perido</th>
                                                        <th>Importe</th>
                                                        <th class="select-filter">Presentación</th>
                                                        <th class="select-filter">Nro Remito</th>
                                                        <th class="select-filter">Fecha Factura</th>
                                                        <th class="select-filter">Estado</th>
                                                        <th class="select-filter">Nro Factura</th>
                                                        <th class="select-filter">Nro OS</th>

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                    <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Perido</th>
                                                        <th></th>
                                                        <th class="select-filter">Presentación</th>
                                                        <th class="select-filter">Nro Remito</th>
                                                        <th class="select-filter">Fecha Factura</th>
                                                        <th class="select-filter">Estado</th>
                                                        <th class="select-filter">Nro Factura</th>
                                                        <th class="select-filter">Nro OS</th>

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
 
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                    <center> <div id="content1" class="col-lg-12">
                                                    Contenido inicial...
                                    </div></center>
                                        <div class="table-responsive">
                                            <table id="tbldeudasostresmeses" class="table table-bordered table-hover shadow">
                                                <thead>
                                                    <tr>
                                                        <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">Cantidad Meses Adeudados</th>
                                                        <th class="select-filter">Importe</th>
                                                        <th class="select-filter">Nro OS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                    <th class="select-filter">Sigla</th>
                                                        <th class="select-filter">Presentacion</th>
                                                        <th class="select-filter">Cantidad Meses Adeudados</th>
                                                        <th class="select-filter"></th>
                                                        <th class="select-filter">Nro OS</th>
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
       
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->


<script>

function buscafactu() {
    $("#content").show();
    $('#content').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    $.ajax({
            url: "vistas/deudasos.php",
            method: "POST",
            data: {znrofactura:"", opcion:1},
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            var table1=$('#tblosdeudasmensuales').DataTable({
                "bDestroy": true,
                "responsive": true,
                "paging": true,
                // "autoWidth": true,
                "searching": true,
                "info": true,
                dom: 'lBfrtip',
                data: datos,
                    "columns": [
                    {"data": "Sigla"},
                    {"data": "Periodo"},
                    {"data": "Importe",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {"data": "Presentacion"},
                    {"data": "NroRemito"},
                    {"data": "FechaRemito"},
                    {"data": "Estado"},
                    {"data": "NroFactura"},
                    {"data": "IDObraSocial"},
                    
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
                    var zcoldoce = api.column(2, {
                        page: 'current'
                    }).data().sum();
                    zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce);
                    $(api.column(2).footer()).html('Total: ' + zcoldoce);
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
        });
        $("#content").hide();
}

function buscadeudasostresmeses() {
    $("#content1").show();
    $('#content1').html('<div class="loading"><img src="vistas/assets/images/loader.gif"/><br/>Un momento, por favor...</div>');
    $.ajax({
            url: "vistas/deudasos.php",
            method: "POST",
            data: {znrofactura:"", opcion:3},
            dataSrc: "",
        })
        .done(function(result) {
            var datos = JSON.parse(result);
            var table1=$('#tbldeudasostresmeses').DataTable({
                "bDestroy": true,
                "responsive": true,
                "paging": true,
                // "autoWidth": true,
                "searching": true,
                "info": true,
                dom: 'lBfrtip',
                data: datos,
                    "columns": [
                    {"data": "Sigla"},
                    {"data": "Presentacion"},
                    {"data": "CuentaDeIDObraSocial"},
                    {"data": "Importe",render: $.fn.dataTable.render.number(',', '.', 2, '')},
                    {"data": "IDObraSocial"},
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
                    var zcoldoce = api.column(3, {
                        page: 'current'
                    }).data().sum();
                    zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce);
                    $(api.column(3).footer()).html('Total: ' + zcoldoce);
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
            $("#content1").hide();
        });
        table1.load();
}

$(document).ready(function() {
    buscafactu()
    //buscadeudasostresmeses()
});


$("#TabOStresmeses").on('click', function(){
    buscadeudasostresmeses()
})
</script>