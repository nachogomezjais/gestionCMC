<?php
session_start();
include("encabezado.php");   
?>

<link href="Sorteos/Sorteo/css/css.css" rel="stylesheet">
<!-- <link rel='stylesheet prefetch' href='Sorteos/Sorteo/css/bootstrap.min.css'> -->
<link rel='stylesheet prefetch' href='Sorteos/Sorteo/css/animate.min.css'>
<link rel="stylesheet prefetch" href="Sorteos/Sorteo/css/font-awesome.css" />
<link rel="stylesheet" href="Sorteos/Sorteo/css/style.css">

<style>
.sorteo {
    padding: 1%;
  /* margin: 0 auto; */
     /* width: 80vw; */
    background-color: #1abc9c;
   color: white;  
}

.btn-circle.btn-sm {
	width: 30px;
	height: 30px;
	padding: 6px 0px;
	border-radius: 15px;
	font-size: 8px;
	text-align: center;
}
.btn-circle.btn-md {
	width: 50px;
	height: 50px;
	padding: 7px 10px;
	border-radius: 25px;
	font-size: 10px;
	text-align: center;
}
.btn-circle.btn-xl {
	width: 70px;
	height: 70px;
	padding: 10px 16px;
	border-radius: 35px;
	font-size: 12px;
	text-align: center;
}

table.dataTable thead {
/*background-color:#ff851b;*/
/*color:#fff;*/
font-size: 18px;
text-align: center;
}

table.dataTable tbody {
/*background-color:#d2d6de;*/
/*color:#111111;*/
font-size: 18px;
text-align: center;
}

table.dataTable tfoot {
/*background-color:#ff851b;
color:#fff;*/
font-size: 16px;
text-align: center;
}

</style>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <!-- <h1 class="mt-4">Obras Sociales</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Obras Sociales</li>
            </ol> -->
            <br>
            <div class="row">
                <?php
                    include("menu.php");   
                ?>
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
                <div class="card-header   text-white  bg-dark">
                    <i class="fas fa-table me-1"></i>
                    <?php 
                        echo "Sorteos Usuario: " .$_SESSION['idusuario']. " - ". $_SESSION['nombreusuario'] ;
                    ?>
                </div>
                <div class="card-body">
                <!--------Tabla Sorteos-------------> 
                <h3>SORTEO CENA DIA DEL MEDICO - GANADORES</h3>           
                <!-- <button class="btn btn-primary btn-md float-right"  id="BorrarSorteos">Borrar Sorteos</button> -->
                <hr>
                <table id="tablasorteos" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Premio</th>
                            <th>Nro</th>
                            <th>Ganador</th>
							<th>Premio</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Premio</th>
                            <th>Nro</th>
                            <th>Ganador</th>
							<th>Premio</th>
                        </tr>
                    </tfoot>
                </table>

                <!--------Inicio cuerpo Sorteo------------->
                <!-- <div class="sorteo">
                <canvas id="c" style="display:none;z-index:-1;"></canvas>
                        <div class="container-fluid">
                            <div>
                                <div class="random_quotes text-center">
                                    <br />
                                    <br />
                                </div>
                                <div id="ganadores" class="col-md-12">
                                </div>
                                <div class="col-md-12">
                                <div class="quote-block">
                                    <div class="content">
                                        <hr/>
                                        <div class="form-row">
                                            <h1 id="bot" class="ban text-center">
                                                <span id="copa" style="float: left;"></span>
                                                <span id="nUMil" style=" margin-left: 0%;float: left; width: 60px !important;">0</span>
                                                <span id="nCentenas" style="float: left; width: 60px !important;">0</span>
                                                <span id="nDecenas" style="float: left; width: 60px !important;">0</span>
                                                <span id="nUnidades" style="float: left; width: 60px !important;">0</span>
                                            </h1>
                                        </div>    
                                    </div>
                                    <div class="form-row">
                                        <div class="button row text-center">
                                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <hr />
                                                <button id="getQuote" class="btn btn-lg ban" onclick="GenerarSiguienteGanador();">Siguiente Ganador</button>
                                            </div>
                                        </div>
                                    </div>    
                                </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <br>
                        <br> 
                    </div>     -->
                    <!--------Fin cuerpo Sorteo------------->

                </div>
            </div>
        </div>
    </main>

<?php
include("pie.php");   
?>

    <script type="text/javascript" src='Sorteos/Sorteo/js/jquery.min.js'></script>
    <script type="text/javascript" src='Sorteos/Sorteo/js/bootstrap.min.js'></script>
    <script type="text/javascript" src="Sorteos/Sorteo/js/index.js"></script>
    <script type="text/javascript" src="Sorteos/lib/sotoreMaster/dist/basil.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>

    $(document).on('click', '#BorrarSorteos', function(event){
        //alert("borro datos");
        event.preventDefault();
        Swal.fire({
                    title: 'Borrar Datos?',
                    text: "Est\u00E1 seguro que desea borrar los datos?",
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    cancelButtonText: 'No',
                    confirmButtonText: 'Si'
                    }).then((result) => {
                        if (result.isConfirmed) {
                        $.ajax({
                            url: "crudsorteos.php",
                            method: "POST",
                            data: {opcion:3},
                            dataSrc:""
                            })
                            .done(function(resultado) {
                                listasorteos()
                                Swal.fire("Borrar Datos Sorteo!", "Los datos han sido borrados!", "success");
                            });
                        }else{        
                            Swal.fire("Atención Datos No Borrados!", "Ud decidio no borrar los datos!", "error");
                    }            
                });
    })

    function listasorteos(){
        var table = $('#tablasorteos').DataTable({
                "paging" : false,
                "info": false,
                "searching": false,
                "responsive": true,
                "bDestroy": true,
                "async" : false,
                "ajax":{            
                    "url": "crudsorteos.php", 
                    "method": "POST", //usamos el metodo POST
                    "data":{opcion:1}, //enviamos opcion 4 para que haga un SELECT
                    "dataSrc":""
                },		
                "columns":[
                    {"data": "PremioNro"},
                    {"data": "NroPremio"},
                    {"data": "NombreGanador"},
					{"data": "DetallePremio"}
                    ],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                }	
            });
        }    

    $(document).ready(function(){

        listasorteos()        
    });     
    //setInterval("location.reload()",5000);           
    function actualizar(){
        //$('#sensor').fadeOut("slow").load('prueba1.php').fadeIn("slow");
        listasorteos() 
    }
        setInterval( "actualizar()", 10000 );
    </script>
    
    <script type="text/javascript">
	function loadScript(url, callback)
	{
		// Adding the script tag to the head as suggested before
		var head = document.getElementsByTagName('head')[0];
		var script = document.createElement('script');
		script.type = 'text/javascript';
		script.src = url;

		// Then bind the event to the callback function.
		// There are several events for cross browser compatibility.
		script.onreadystatechange = callback;
		script.onload = callback;

		// Fire the loading
		head.appendChild(script);
	}
	
	loadScript("Sorteos/lib/animarGano.js",function(){});
    
	</script>



    </body>
</html>
