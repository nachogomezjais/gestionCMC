<?php
    require_once("conexion.php");
    $zmestablero=(string) date("m");
    $zaniotablero=(string) date("Y");
    //echo $zmestablero;
    //echo $zaniotablero;

    $Sql=$conexion->prepare("CALL `pa_resumefacturacion`($zmestablero, $zaniotablero);");
    $Sql->execute();
    $ListaOsepAmb=$Sql->fetchAll();
    foreach($ListaOsepAmb as $row){
        $totalosepambulatorio=number_format($row["totalosepambulatorio"],2);
        $totalosepinterndos=number_format($row["totalosepinterndos"],2);
        $totaloseppractamb=number_format($row["totaloseppractamb"],2);
        $totalpami=number_format($row["totalpami"],2);
        $totalvarias=number_format($row["totalvarias"],2);
    } 
?>

<style>
#contgrafico{
        display:flex;
        align-items:center;
        justify-content:center;
        /* width: 1052px;
        height: 652px;  
        background-color: brown;
        margin: 5em;
        border-radius: 0.5em; */
    }

#myChart{
    /*background-color: aliceblue;*/
    width:100%;
    height:100%;
    /*border: 1px solid black;*/
}

table.dataTable tbody {
background-color:#ffff;
color:#111111;
font-size: 16px;
font-family: Verdana;
}

table.dataTable tfoot {
background-color:#8a9597;
color:#fff;
font-size: 18px;
font-family: Verdana;
}

#tblDetalleResumenFactu thead{
    font-family: Verdana;
    background-color:#ff851b;
    color:#fff;
    font-size: 11px;
}
#tblDetalleResumenFactu tbody{
    background-color:#ffff;
    color:#111111;
    font-size: 11px;
    font-family: Verdana;
}

#tblDetalleResumenFactu tfoot{
    background-color:#8a9597;
    color:#fff;
    font-size: 11px;
    font-family: Verdana;
}

</style>    

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <!-- <h1 class="m-0">Tablero Principal</h1> -->
                <div style="width: 200px;">
                    <label>Seleccione un periodo:</label>
                    <input type="month" class="form-control" name="datepicker" id="datepicker">
                </div>

            </div><!-- /.col -->
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="http://www.cirmedcat.org.ar/admin/"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-house" viewBox="0 0 16 16">
                         <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
                         </svg>
                         Inicio</a></li>
                    <li class="breadcrumb-item active">   
                         <a href="#" style="cursor: pointer;"
                         onclick="CargarContenido('vistas/dashboard.php', 'content-wrapper')">
                         <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-clockwise" viewBox="0 0 16 16">
                         <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                         <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                         </svg>
                         Tablero Principal</a>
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
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <div class="col-lg-2 col-6">
                <!-- small box -->
                <div class="small-box bg-info" id="caja1">
                    <div class="inner">
                        <h4 id="totalosepambulatorio" style="font-size:26px;"><?php echo isset($totalosepambulatorio)?$totalosepambulatorio:0;?></h4>
                        <p>Facturación Osep Ambulatorio</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                    <a href="#" id="tOsepambulatorio" class="small-box-footer">Más Info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-2 col-6">
                <!-- small box -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <h4 id="totalosepinterndos" style="font-size:26px;"><?php echo isset($totalosepinterndos)?$totalosepinterndos:0;?></h4>
                        <p>Facturación Osep Internados</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                     <a href="#" id="tOsepinterndos" class="small-box-footer">Más Info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-2 col-6">
                <!-- small box -->
                <div class="small-box" style="background-color:#7952b3;" >
                    <div class="inner">
                        <h4 id="totaloseppractamb" style="font-size:26px; color:#ffff;"><?php echo isset($totaloseppractamb)?$totaloseppractamb:0;?></h4>
                        <p style="color:#ffff;">Osep Prácticas Ambulatorio</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                     <a href="#" id="toseppractamb" class="small-box-footer">Más Info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->            
            <!-- ./col -->
            <div class="col-lg-2 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h4 id="totalpami" style="font-size:26px; color:#ffff;"><?php echo isset($totalpami)?$totalpami:0;?></h4>
                        <p style="color:#ffff;">Facturación Pami</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-pie-graph"></i>
                    </div>
                    <a href="#" id="tPami" class="small-box-footer">Más Info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-2 col-6">
                <!-- small box -->
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h4 id="totalvarias" style="font-size:26px;"><?php echo isset($totalvarias)?$totalvarias:0;?></h4>
                        <p>Facturación Varias</p>
                    </div>
                    <div class="icon">
                        <i class="ion ion-stats-bars"></i>
                    </div>
                    <a href="#" id="tVarias" class="small-box-footer">Más Info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
            <!-- ./col -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Tabla Resumen Mensual Facturación</h3>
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
                            <table id="tblResumenFacturacion" class="table table-bordered table-hover shadow" style="width:100%" >
                                <thead>
                                    <tr>
                                        <th>Mes</th>
                                        <th>Año</th>
                                        <th>Obra Social</th>
                                        <th>Total Facturado</th>
                                        <th>Ver Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Mes</th>
                                        <th>Año</th>
                                        <th>Obra Social</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>

                    </div>
                    <div class="card-footer text-muted">
                        Fuente: CMC
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title">Gráfico Resumen Mensual Facturación</h3>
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
                        <canvas id="myChart" style="min-height: 250px; height: 370px; max-height: 370px; width: 100%">
                        </canvas>
                        <!-- <div id="contenedor" style="margin-bottom: 1em;" class="chart-display"></div> -->
                    </div>
                    <div class="card-footer text-muted">
                        Fuente: CMC
                    </div>
                </div>
            </div>           

        </div>

        <div class="row">
            <div style="width: 600px">
	            <canvas id="grafica"></canvas>
            </div>
        </div>

    </div>
   
    <!--<p id="demo">Click the button to change the layout of this paragraph</p>
    <button onclick="myFunction()">Click Me!</button>-->

    <!-----Barra de Progreso------->
    <!--<div class="information" style="display:none;">              
        <div class="alert alert-info">Un momento por favor buscado Información...</div>
    </div>
    <br/>
    <div class="progress">
        <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
    </div>-->
    <!-----Barra de Progreso------->
    

</div>

<!-- /.row -->
</div><!-- /.container-fluid -->
</div>
<!-- /.content -->
 
 <!-- Modal -->
 <div class="modal fade" id="modelId" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
     <div class="modal-dialog modal-xl" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title">Modal title</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true">&times;</span>
                     </button>
             </div>
             <div class="modal-body">
                <div class="col-sm-12 col-md-12">
                <!--<table class="responsive">-->
                <table class="responsive">
                    <table id="tblDetalleResumenFactu" class="display compact table-bordered table-hover shadow" style="width:100%">
                                <thead>
                                    <tr>
                                        <!-- <th>Mes</th> -->
                                        <th>Periodo Fact.</th>
                                        <th>Obra Social</th>
                                        <th>Presentación</th>
                                        <th>Razon Social</th>
                                        <th>Total Facturado</th>
                                        <th class="select-filter">Fecha Liq.</th>
                                        <th class="select-filter">Liquidado en:</th>
                                        <th>Grupo</th>
                                        <th>CódOS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <!-- <th>Mes</th> -->
                                        <th>Periodo Fact.</th>
                                        <th>Obra Social</th>
                                        <th>Presentación</th>
                                        <th>Razon Social</th>
                                        <th></th>
                                        <th class="select-filter">Fecha Liq.</th>
                                        <th class="select-filter">Liquidado en:</th>
                                        <th>Grupo</th>
                                        <th>CódOS</th>
                                    </tr>
                                </tfoot>
                        </table>
                </table>   
                </div>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>

             </div>
         </div>
     </div>
 </div>
 <!-- /.modal -->


 
<script>

/*$(document).on('click', '#tambulatorio', function(){
    alert(1);
})*/


/*function myFunction() {
  let x = document.getElementById("demo");
  x.style.fontSize = "25px"; 
  x.style.color = "red"; 

}*/

function detallefactu(zmes, zanio, zgrupo){
    //alert(zgrupo);
    //alert(zmes +"-"+ zanio);
    //zgrupo="Pami";
    $.ajax({
        url: "vistas/datos.php",
        method: "POST",
        //data:{zmes:zmes, zanio:zanio, opcion:2, zgrupo:zgrupo},
        data: {zmesdesde:"", zmeshasta:"", zmes:zmes, zanio:zanio, zgrupo:zgrupo, znroos:"", opcion:2},
        dataSrc:"",
    })
    .done(function(result) {
              //alert(result);
              //console.log(result);
              var datos = JSON.parse(result);
              //console.log(datos);
              var table=  $('#tblDetalleResumenFactu').DataTable({
                "bDestroy": true,
                "processing": true,
                "responsive":true,
                "paging" : true,
                "searching": true,
                //"autoWidth": true,
                "info":true,
                dom: 'lBfrtip',
                data : datos,
                "columns": [
                    {"data": "Periodo"},                                        
                    {"data": "Sigla"},
                    {"data": "Presentacion"},
                    {"data": "RazonSocial"},  
                    {"data": "TotalGral", render: $.fn.dataTable.render.number( ',', '.', 2, '')},
                    {"data": "FechaLiquidacion"},
                    {"data": "PeriodoLiq"},
                    {"data": "GrupoObraSocial"},
                    {"data": "IDObraSocial"}

                ],
                order: [[1, 'asc']],                
                "language": {
                        "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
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
                }           	                
                });
                //table.draw();              
    });

    $(".modal-header").css("background-color", "#5D6D7E");
    $(".modal-footer").css("background-color", "#F2F4F4");
    $(".modal-header").css("color", "white");
    $('.modal-title').html("Resumen Facturación");	
    $("#modelId").modal("show");
}

function buscar(zmes, zanio) {
     //alert(zmes);
     //alert(zanio);
    $.ajax({
            url: "vistas/datos.php",
            method: "POST",
            //data: {zmes: zmes, zanio: zanio, opcion:1, zgrupo:""},
            data: {zmesdesde:"", zmeshasta:"", zmes:zmes, zanio:zanio, zgrupo:"", znroos:"", opcion:1},
            dataSrc: ""
        })
        .done(function(resultado) {
            //alert(resultado);
            var datos = JSON.parse(resultado);
            //alert(datos);
            if (resultado.length) {
                $("#totalosepambulatorio").html("$" + datos["a"].replace(/\d(?=(\d{3})+\.)/g, "$&,"));
                $("#totalosepinterndos").html("$" + datos["b"].replace(/\d(?=(\d{3})+\.)/g, "$&,"));
                $("#totaloseppractamb").html("$" + datos["c"].replace(/\d(?=(\d{3})+\.)/g, "$&,"));
                $("#totalpami").html("$" + datos["d"].replace(/\d(?=(\d{3})+\.)/g, "$&,"));
                $("#totalvarias").html("$" + datos["e"].replace(/\d(?=(\d{3})+\.)/g, "$&,"));
            } else {
                $("#totalosepambulatorio").html("0");
                $("#totalosepinterndos").html("0");
                $("#totaloseppractamb").html("0");
                $("#totalpami").html("0");
                $("#totalvarias").html("0");
            };
        });
}

function graficar(zmes, zanio) {
    //var zmes = 12;
    //var zanio = 2023;
    //alert(zmes);
    $.ajax({
            url: "vistas/graficos.php",
            method: "POST",
            //data: {zmes: zmes, zanio: zanio},
            data: {zmesdesde:"", zmeshasta:"", zmes:zmes, zanio:zanio, zgrupo:"", znroos:"", opcion:""},
            dataSrc: ""
        })
        .done(function(resultado) {
           
            var eitquetaejex = [];
            var datosgrafico = [];
            var datos = JSON.parse(resultado);
            var table =  $('#tblResumenFacturacion').DataTable( {
			"bDestroy": true,
            "processing": true,
            //"responsive":true,
            "paging" : false,
            //"autoWidth": true,
            "searching": false,
            "info":false,
            data : datos,
            "columns": [
                {"data": "Mes_Fac"},                                        
                {"data": "Año_Fac"},                                        
                {"data": "GrupoObraSocial"},                                        
                {"data": "SumaDeTotalGral", render: $.fn.dataTable.render.number( ',', '.', 2, '')},
                {"data": "opcion"}  
            ],
			"columnDefs": [
					{ "targets": 0, visible: false },
                    { "targets": 1, visible: false }
			],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
              },
              "drawCallback":function(){
                //alert("La tabla se está recargando"); 
                // var api = this.api();
                // $(api.column(12).footer()).html(
                //     'Total: '+api.column(12, {page:'current'}).data().sum()
                // )
                var api = this.api();
                //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
                var zcoldoce=api.column(3, {page:'current'}).data().sum();
                zcoldoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zcoldoce); 
                $(api.column(3).footer()).html('Total: '+zcoldoce);		                                

                }              	                
            });  

            //--con este codigo refresco el grafico lo borro y la vuelvo a crear-----
            document.getElementById("myChart").remove();
            var canvas = document.createElement("canvas");
            canvas.id = "myChart"; 
            document.getElementById("contgrafico").appendChild(canvas);

            for (i = 0; i < datos.length; i++) {
                eitquetaejex.push(datos[i]["GrupoObraSocial"]);
                datosgrafico.push(datos[i]["SumaDeTotalGral"]);
            }
            
            const ctx = document.getElementById('myChart');
            //chart.destroy();
            var chart=new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: eitquetaejex,
                    datasets: [{
                        label: 'Resumen Facturación',
                        data: datosgrafico,
                        backgroundColor: [
                            'rgba(23,162,184, 1)',
                            'rgba(40,167,69, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255,193,7, 1)',
                            'rgba(220,53,69, 1)'
                        ],
                        borderColor: [
                            'rgba(23,162,184, 1)',
                            'rgba(40,167,69, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255,193,7, 1)',
                            'rgba(220,53,69, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    // scales: {
                    //     y: {
                    //         beginAtZero: true
                    //     }
                    // }
                    
                }
            });

            //---Aqui cambio lo atributos del grafico por css------------------
            $("#myChart").css({'min-height': '250px', 'height': '300px', 'max-height': '350px', 'width': '100%'});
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
    buscar(zmes, zanio);
    graficar(zmes, zanio)
});


$(document).on('click', '.btnVerDetalle', function() {
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = $(this).closest("tr").find('td:eq(0)').text();
    detallefactu(zmes, zanio, zgrupo)
})


$("#tOsepambulatorio").click(function(){
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = "Osep"
    detallefactu(zmes, zanio, zgrupo)
});

$("#tOsepinterndos").click(function(){
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = "Osep Internados"
    detallefactu(zmes, zanio, zgrupo)
});

$("#toseppractamb").click(function(){
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = "Osep Prácticas Amb."
    detallefactu(zmes, zanio, zgrupo)
});

$("#tPami").click(function(){
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = "Pami"
    detallefactu(zmes, zanio, zgrupo)
});

$("#tVarias").click(function(){
    //alert(2);
    //let z = document.getElementById("caja1");
    //z.style.fontSize = "25px"; 
    //z.style.color = "blue";
    //z.style.backgroundcolor="red";
        //alert($("#datepicker").val());
    // $("#carga").show();
    //$("#content").show();
    //$('#content').html(
    //'<div class="loading"><img src="images/loader.gif"/><br/>Un momento, por favor...</div>');
    var periodo = $("#datepicker").val();
    var zmes = periodo.slice(-2);
    var zanio = periodo.slice(0, 4);
    var zgrupo = "Varias"
    detallefactu(zmes, zanio, zgrupo)
});



$(document).ready(function() {
    var f = new Date();
    var zmes=(f.getMonth()+1);
    var zanioactual = f.getFullYear();
   // alert(zmes);
  //  alert(zanioactual);
    if (zmes === 1) {
        var zmesactual=12;
        var zanioactual = zanioactual - 1;
    }else{
        var zmesactual = (f.getMonth() + 1)-1;
        var zmesactual = (zmesactual < 10 ? '0' : '') + zmesactual
        var zanioactual = zanioactual ;
    }

    var periodoinicial = $("#datepicker").val(zanioactual  + '-' + zmesactual);
    var zmesinicial = periodoinicial.slice(-2);
    var zanioinicial = periodoinicial.slice(0, 4);
    buscar(zmesactual, zanioactual);
     graficar(zmesactual, zanioactual)
    //--Activar-recargar los importes de los card con Funcion SetInterval cada 15 minutos--------------
    setInterval(() => {
     buscar(zmesactual, zanioactual);
     graficar(zmesactual, zanioactual)
    },15 * 60 * 1000); 
   
   //--Activar-recargar los importes de los card con Funcion SetInterval con barra de progreso--------------
    /*$('.information').show();
    var percent = 0;
    timerId = setInterval(function() {
     //increment progress bar
     percent += 5;
     $('.progress-bar').css('width', percent+'%');
     $('.progress-bar').attr('aria-valuenow', percent);
     $('.progress-bar').text(percent+'%');

     //complete
     if (percent == 100) {
         clearInterval(timerId);
         $('.information').hide();
         $('.progress-bar').hide();
     }else if (percent == 15 || percent == 30 || percent == 45 || percent == 60 || percent == 75  || percent == 90  ) {
        buscar(zmesactual, zanioactual);
        graficar(zmesactual, zanioactual)

     }

    }, 3000);*/

});
</script>