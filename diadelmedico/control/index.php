<?php
include("config.php");   
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <!-- <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

     Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">  -->

<?php
 //include("referenciascss.php");   
?>
  <!-- ========== Meta Tags ========== -->
  <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="keywords" content="circulo m&eacutedico, circulom&eacutedico, cirmedcat, cirmedcat.org.ar, circulo m&eacutedico catamarca, circulo m&eacutedico de catamarca, circulom&eacutedicodecatamarca, m&eacutedicos catamarca, m&eacutedicos de catamarca" />
    <!-- ========== Page Title ========== -->
    <title>Circulo M&eacutedico de Catamarca - Argentina</title>

    <!-- ========== Favicon Icon ========== -->
    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap4.min.css">

    <!-- Custom fonts for this template -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.7.2/css/all.min.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.css" />
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">
	
	<!-- DataTables para botones -->		
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  		
	

	<!-- CDN para iconos por ejemplo de los botones -->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">  
<!-- Image and text -->
<nav class="navbar navbar-dark bg-dark">
  <a class="navbar-brand" href="#">
    <!-- <img src="http://www.cirmedcat.org.ar/assets/img/logoBase.png"  class="d-inline-block align-top" alt=""> -->
    <h3>C.M.C. Administrador</h3>
  </a>
</nav>

  </head>
  <style>


    #tablaacomp tbody {
        /* background-color:#ffff; */
        background-color:#ffffff33; 
        /* color:#111111; */
        font-size: 12px;
        font-family: Verdana;
        /* font-weight: lighter; */
    }

    #tablaacomp th {
        font-family: Verdana;
        background-color:#ff851b; 
        /*background-color:#55608f;*/ 
        color:#fff;
        font-size: 12px;
        font-weight: lighter;
    }

    #tablaacomp tbody tr:hover {
           background-color: #f4f4f4; 
           /*color:#ffff;*/
     }    


    table.dataTable thead {
        font-family: Verdana;
        background-color:#ff851b; 
        /*background-color:#55608f;*/ 
        color:#fff;
        font-size: 12px;
        font-weight: lighter;
    }

    table.dataTable tbody {
        /* background-color:#ffff; */
        background-color:#ffffff33; 
        /* color:#111111; */
        font-size: 12px;
        font-family: Verdana;
        /* font-weight: lighter; */
    }

    table.dataTable tfoot {
    background-color:#8a9597;
    color:#fff;
    font-size: 12px;
    font-family: Verdana;
    font-weight: lighter;
    }   

    table.dataTable tbody tr:hover {
           background-color: #f4f4f4; 
           /*color:#ffff;*/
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

   </style>

  <body>

<div class="container-fluid">
        <br>
        <div class="alert alert-primary" role="alert">
            <h5>CONTROL COMPRA/RESERVAS TARJETAS CENA - ASADO DIA DEL MEDICO</h5>     
        </div>


        <div class="accordion" id="accordionExample">
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="fas fa-table me-1"></i>Listado Control Cena
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="alert alert-info" role="alert">                    
                                <?php
                                $sql = "SELECT Sum(cantidadTitular + cantAcomp) as cantidadpersonas FROM ventastarjetas";
                                $query = $connect -> prepare($sql); 
                                $query -> execute(); 
                                $result=$query->fetchAll();

                                foreach($result as $row){
                                    $cuentacena=$row['cantidadpersonas'] ;
                                } 
                                //echo "Total de Personas: ".$cuenta;
                                ?>                   
                                <h5><label>Cantidad Peronas para Cena: <?php echo $cuentacena ?></label>
                                <br>
                                <button class="btn btn-primary" id="btnlistaasistentescena">Listado Asistentes Cena</button>
                        </div>                
                        <div class="table-responsive">
                            <table id="tablacena" class="table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Personas</th>                                    
                                        <th>Importe</th>
                                        <th>Tarjeta</th>
                                        <th>Ver</th> 
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Titular</th>
                                        <th>Importe</th>
                                        <th>Acomp.</th>
                                        <th>Importe</th>
                                        <th>C. Reserva</th>
                                        <th>F. Registro</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Cantidad</th>                                    
                                        <th>Total</th>
                                        <th>Tarjeta</th>
                                        <th>Ver</th> 
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                        <th>C. Reserva</th>
                                        <th>F. Registro</th>
                                    
                                    </tr>
                                </tfoot>
                            </table>
                        </div> 
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <i class="fas fa-table me-1"></i> Listado Control Asado
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="alert alert-info" role="alert">                    
                            <?php
                                $sql1 = "SELECT Sum(cantidadTitular + cantAcomp) as cantidadpersonas FROM ventastarjetasasado";

                                $query1 = $connect -> prepare($sql1); 
                                $query1 -> execute(); 
                                $result1=$query1->fetchAll();

                                foreach($result1 as $row1){
                                    $cuentaasado=$row1['cantidadpersonas'] ;
                                } 
                                    //echo "Total de Personas: ".$cuenta;
                                ?>                   
                                <h5><label>Cantidad Peronas para Asado: <?php echo $cuentaasado ?></label> 
                        </div>
                        <div class="table-responsive">
                            <table id="tablaasado" class="table" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Personas</th>                                    
                                        <th>Importe</th>
                                        <th>Tarjeta</th>
                                        <th>Ver</th>                                        
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Titular</th>
                                        <th>Importe</th>
                                        <th>Acomp.</th>
                                        <th>Importe</th>
                                        <th>C. Reserva</th>
                                        <th>F. Registro</th>
                                        
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                        <th>Tarjeta</th>
                                        <th>Ver</th>                                        
                                        <th>Socio</th>
                                        <th>MP</th>
                                        <th>Nombre</th>
                                        <th>DNI</th>
                                        <th>Celular</th>
                                        <th>mail</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                        <th>Cantidad</th>
                                        <th>Total</th>
                                        <th>C. Reserva</th>
                                        <th>F. Registro</th>
                                    
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <i class="fas fa-table me-1"></i> Listado Control Mesas
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                <div class="accordion-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-bordered  display nowrap" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Mesa</th>
                                    <th>Mesa</th>
                                    <th>Mesa</th>
                                    <th>Mesa</th>
                                    
                                </tr>
                            </thead>
                        </table>
                        <hr>
                        <!--Referencias------->
                        <div class="alert alert-primary" role="alert">
                        <h4 class="alert-heading">Referencias</h4>
                        <p>La mesa seleccionada no hace referencia  a una ubicaci&oacuten  espec&iacutefica en el sal&oacuten.</p>
                        <button type="button" class="btn btn-primary btn-circle btn-xl" Title="Mesas Reservadas Autoridades C.M.C.">Res. CMC</button>
                        <button type="button" class="btn btn-success btn-circle btn-xl" Title="Mesas Libre Sin Reservas Cargadas">Libre</button>
                        <button type="button" class="btn btn-warning btn-circle btn-xl" Title="Mesas Con Reservas Cargadas de 1 a 9 Integrantes">Semi</button>
                        <button type="button" class="btn btn-danger btn-circle btn-xl" class="text-left" Title="Mesas Con Reserva Completa 10 Integrantes">LLena</button>
                        <hr>                
                    </div> 
                </div>
                    <hr>            
                    <?php  
					    include ('consultareservas.php');
					?>
                    <hr>
                    <?php  
						include ('informepormesa.php');
					?>

            </div>
        </div>
</div>

                  
    </div><!---Este div cierra el contenedor--->
   
<!-- Modal Reeservas-->
<div class="modal fade" id="ModalVistaDetalle" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Vista Previa Detalle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" id="BotonSalir">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
				<div class="container-fluid border">
                    <div>
						<div>		
							<h4>Integrantes de la mesa:</h4>
                            <div class="table-responsive">
								<table id="tableReservas" class="table table-striped table-bordered  table-hover table-condensed" style="width:100%">
                                    <thead>
                                        <tr>
											<th>Anular</th>
							                <th>Nombre</th>
							                <!--<th>DNI</th>-->
											<th>Tipo</th>
											<!--<th>Celular</th>-->
											<th>Fecha Reserva</th>
                                        </tr>
                                    </thead>

                                </table>
                            </div>
						</div>	
                    </div>
					<hr>
					<div >
						<div >
								<!-- <h4>Formulario de Reserva:</h4> -->
								  <!-- Inicio Formulario -->
									<form class="form-horizontal" id="formPersonas" enctype="multipart/form-data">

									</form>
									<!-- Fin Formulario -->
							</div>
					</div>				
				
                </div>
                <!-- /.container-fluid -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-dismiss="modal" id="BotonSalir1">Salir</button>
      </div>
    </div>
  </div>
</div>
<!-----Fin Modal Reservas---------------------->


<!-- Modal ver tarjeta Cena-->
<div class="modal fade" id="modaltarjetacena" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="closecena" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <label>Nro de Socio</label>
            <input autocomplete="off" name="znrosocioCena" id="znrosocioCena" type="text"  class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
            <br>
            <label>Nombre</label>
            <input autocomplete="off" name="nombreCena" id="nombreCena" type="text"  class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
            <br>
            <hr>
            <form role="form" id ="form4" name="form4" action="http://www.cirmedcat.org.ar/diadelmedico/pdf/index.php" method="post" target="_blank">
                <button class="btn btn-primary btn-md float-center" type="submit" id="guarda">Ver tarjeta en PDF
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                </svg>
                <input autocomplete="off" name="IDNroInscripcion"  type="hidden" id="zsoc" class="form-control IDNroInscripcion" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
                </button>
            </form>
            <hr>
            <h3>Listado de Acompañantes</h3>   
            

            <table id="tablaacomp" class="table table-striped table-bordered  table-hover table-condensed" style="width:100%">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>DNI</th>
                        <th>Fecha Nac.</th>
                    </tr>
                </thead>
            </table>

     </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btnmodalcena">Cerrar</button>
      </div>
    </div>
  </div>
</div> 
<!-- Fin  Modal ver tarjeta-->



<!-- Modal ModalListaAsistentesCena-->
<div class="modal fade" id="ModalListaAsistentesCena" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Lista Asistentes Cena</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

            <!-- <h4>Lista Asistentes Cena:</h4> -->
                <div class="table-responsive">
                    <table id="tableListaAsistentesCena" class="table table-striped table-bordered  table-hover table-condensed" style="width:100%">
                        <thead>
                            <tr>
                                <th>id</th>
                                <th>Nro Socio</th>
                                <th>MP</th>
                                <th>Nombre</th>
                                <th>DNI</th>
                                <th>Nombre Acomp.</th>
                                <th>DNI Acomp.</th>
                                <th>Cant. Titular</th>
                                <th>Cant. Acomp.</th>
                            </tr>
                        </thead>

                    </table>
                </div>      

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cerrarasistentescena">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-- Fin  Modal ver tarjeta-->

<!-- Modal ver tarjeta Asado-->
<div class="modal fade" id="modaltarjetaasado" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <br>
            <label>Nro de Socio</label>
            <input autocomplete="off" name="znrosocioAsado" id="znrosocioAsado" type="text"  class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
            <br>
            <label>Nombre</label>
            <input autocomplete="off" name="nombreAsado" id="nombreAsado" type="text"  class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
            <br>
            <hr>
            <form role="form" id ="form4" name="form4" action="http://www.cirmedcat.org.ar/diadelmedico/pdf/tarjetaasado.php" method="post" target="_blank">
                <button class="btn btn-primary btn-md float-center" type="submit" id="guarda">Ver tarjeta en PDF
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0z"/>
                <path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8zm8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7z"/>
                </svg>
                <!-- <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="hidden"  value="<?php echo $zsocio=2685; ?>" class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly> -->
                <input autocomplete="off" name="IDNroInscripcion" id="IDNroInscripcion" type="hidden"  class="form-control" rel="gp" data-size="6" data-character-set="A-Z,0-9" placeholder="Nro Socio" ReadOnly>
                </button>
            </form>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" id="cerrar">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<!-- Fin  Modal ver tarjeta-->


   
   <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>   
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>

    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap4.min.js"></script>

    <!-- Bootstrap core JavaScript para -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>

      <!--  Datatables JS-->
      <script type="text/javascript" src="https://cdn.datatables.net/v/bs4/dt-1.10.20/datatables.min.js"></script>   
    <!-- SUM()  Datatables-->
    <script src="https://cdn.datatables.net/plug-ins/1.10.20/api/sum().js"></script>

    <!--Export-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.5/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.colVis.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.flash.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.2/js/buttons.print.min.js"></script>




<script src="https://code.highcharts.com/highcharts.js"></script>	


    <script>
    function listacena(){
        var table = $('#tablacena').DataTable({
                "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "async" : true,
                "dom": 'lBfrtip',
                    buttons: [
                    {
                        extend:    'copyHtml5',
                        footer: true,
                        text:      '<i class="fa fa-files-o"></i>',
                        titleAttr: 'Copiar'
                    },
                    {
                        extend:    'excelHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Exportar a Excel',
                        className: 'btn btn-success'
                        
                    },
                    {
                        extend:    'csvHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-text-o"></i>',
                        titleAttr: 'Exportar a CSV Formato Texto'
                    },
                    {
                        extend:    'pdfHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-pdf-o"></i>',
                        titleAttr: 'Imprime en PDF'
                    },
                    {
                        extend: 'colvis',
                        className: 'btn btn-success',
                        titleAttr: 'Ocultar/Mostrar Columnas'
                    },
                    {
                        extend: 'print',
                        init: (api, node, config) => $(node).removeClass('btn-secondary'),
                        className: 'btn btn-success',
                        text: '<i class="fas fa-print"></i> Imprimir ',
                        className: 'btn btn-success',
                    }

                ],                
                "ajax":{            
                    "url": "listacontrolcena.php", 
                    "method": "POST", //usamos el metodo POST
                    "data":{opcion:1}, //enviamos opcion 4 para que haga un SELECT
                    "dataSrc":""
                },		
                "columns":[
                    {"data": "cantpersonas"},                    
                    {"data": "importetotal"},
                    {"data": "id"},
                    {"data": "op"},
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Nombre"},
                    {"data": "DNI"},
                    {"data": "nrocelular"},
                    {"data": "mail"},
                    {"data": "cantidadTitular"},
                    {"data": "importetitular"},
                    {"data": "cantAcomp"},
                    {"data": "importeAcomp"},
                    {"data": "codigoreserva"},
                    {"data": "FechaRegistro"},
                    ],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
                //----Funcion  para poner filtros en las columans Sub Codigo, Practicat, etc..-------------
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
					//----Funcion  para poner sumar las columans TH, TG , etc..-------------
                    "drawCallback":function(){
                      //alert("La tabla se está recargando"); 
                      var api = this.api();
                      $(api.column(10).footer()).html('Cantidad: '+api.column(10, {page:'current'}).data().sum());
					  
                      var api8 = this.api();
                      //$(api1.column(11).footer()).html('Total H: '+api1.column(11, {page:'current'}).data().sum());
					  var zocho=api.column(11, {page:'current'}).data().sum();
					  zocho = $.fn.dataTable.render.number(',', '.', 2, '').display(zocho); 
					  $(api.column(11).footer()).html('Total: '+zocho);					  
					  
                      var api9 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var znueve=api.column(12, {page:'current'}).data().sum();
					  znueve = $.fn.dataTable.render.number(',', '.', 0, '').display(znueve); 
					  $(api.column(12).footer()).html('Cantidad: '+znueve);	
					  
                      var api10 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zdiez=api.column(13, {page:'current'}).data().sum();
					  zdiez = $.fn.dataTable.render.number(',', '.', 2, '').display(zdiez); 
					  $(api.column(13).footer()).html('Total: '+zdiez);	

                      var api11 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zonce=api.column(0, {page:'current'}).data().sum();
					  zonce = $.fn.dataTable.render.number(',', '.', 0, '').display(zonce); 
					  $(api.column(0).footer()).html('Cantidad: '+zonce);	


                      var api12 = this.api();
                      //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
					  var zdoce=api.column(1, {page:'current'}).data().sum();
					  zdoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zdoce); 
					  $(api.column(1).footer()).html('Total: '+zdoce);						  
                }                       	
            });
        }    

        function listaasado(){
        var table = $('#tablaasado').DataTable({
                "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "bDestroy": true,
                "async" : true,
                "dom": 'lBfrtip',
                    buttons: [
                    {
                        extend:    'copyHtml5',
                        footer: true,
                        text:      '<i class="fa fa-files-o"></i>',
                        titleAttr: 'Copiar'
                    },
                    {
                        extend:    'excelHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Exportar a Excel',
                        className: 'btn btn-success'
                        
                    },
                    {
                        extend:    'csvHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-text-o"></i>',
                        titleAttr: 'Exportar a CSV Formato Texto'
                    },
                    {
                        extend:    'pdfHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-pdf-o"></i>',
                        titleAttr: 'Imprime en PDF'
                    },
                    {
                        extend: 'colvis',
                        className: 'btn btn-success',
                        titleAttr: 'Ocultar/Mostrar Columnas'
                    },
                    {
                        extend: 'print',
                        init: (api, node, config) => $(node).removeClass('btn-secondary'),
                        className: 'btn btn-success',
                        text: '<i class="fas fa-print"></i> Imprimir ',
                        className: 'btn btn-success',
                    }

                ],                
                "ajax":{            
                    "url": "listadocontrolasado.php", 
                    "method": "POST", //usamos el metodo POST
                    "data":{opcion:1}, //enviamos opcion 4 para que haga un SELECT
                    "dataSrc":""
                },		
                "columns":[
                    {"data": "cantpersonas"},
                    {"data": "importetotal"},
                    {"data": "id"},
                    {"data": "op"},                    
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Nombre"},
                    {"data": "DNI"},
                    {"data": "nrocelular"},
                    {"data": "mail"},
                    {"data": "cantidadTitular"},
                    {"data": "importetitular"},
                    {"data": "cantAcomp"},
                    {"data": "importeAcomp"},
                    {"data": "codigoreserva"},
                    {"data": "FechaRegistro"},
                    ],
                "language": {
                "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
                },
                //----Funcion  para poner filtros en las columans Sub Codigo, Practicat, etc..-------------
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
					//----Funcion  para poner sumar las columans TH, TG , etc..-------------
                    "drawCallback":function(){
                      //alert("La tabla se está recargando"); 
                      var api = this.api();
                      $(api.column(10).footer()).html('Cantidad: '+api.column(10, {page:'current'}).data().sum());
					  
                      var api8 = this.api();
                      //$(api1.column(11).footer()).html('Total H: '+api1.column(11, {page:'current'}).data().sum());
					  var zocho=api.column(11, {page:'current'}).data().sum();
					  zocho = $.fn.dataTable.render.number(',', '.', 2, '').display(zocho); 
					  $(api.column(11).footer()).html('Total: '+zocho);					  
					  
                      var api9 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var znueve=api.column(12, {page:'current'}).data().sum();
					  znueve = $.fn.dataTable.render.number(',', '.', 0, '').display(znueve); 
					  $(api.column(12).footer()).html('Cantidad: '+znueve);	
					  
                      var api10 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zdiez=api.column(13, {page:'current'}).data().sum();
					  zdiez = $.fn.dataTable.render.number(',', '.', 2, '').display(zdiez); 
					  $(api.column(13).footer()).html('Total: '+zdiez);	

                      var api11 = this.api();
                      //$(api2.column(12).footer()).html('Total G: '+api1.column(12, {page:'current'}).data().sum()); 
					  var zonce=api.column(0, {page:'current'}).data().sum();
					  zonce = $.fn.dataTable.render.number(',', '.', 0, '').display(zonce); 
					  $(api.column(0).footer()).html('Cantidad: '+zonce);	


                      var api12 = this.api();
                      //$(api2.column(13).footer()).html('Total: '+api1.column(13, {page:'current'}).data().sum())                      
					  var zdoce=api.column(1, {page:'current'}).data().sum();
					  zdoce = $.fn.dataTable.render.number(',', '.', 2, '').display(zdoce); 
					  $(api.column(1).footer()).html('Total: '+zdoce);						  
                }                    

            });
        }      
        
        
    var table = $('#example').DataTable({
			"paging" : false,
			"info": false,
			"searching": false,
		    "responsive": true,
			"bDestroy": true,
			"async" : false,
			"ajax":{            
	            "url": "reservasmesas.php", 
	            "method": "POST", //usamos el metodo POST
	            "dataSrc":""
	        },		
	        "columns":[
	            {"data": "Columna1"},
				{"data": "Columna2"},
				{"data": "Columna3"},
				{"data": "Columna4"}
				],
			order: [[0, 'asc']],	
			"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
			}			
    });        

  
    
$("#btnlistaasistentescena").on('click', function(){
    //alert();

    var table = $('#tableListaAsistentesCena').DataTable({
        "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "bDestroy": true,
                "async" : true,
                "dom": 'lBfrtip',
                    buttons: [
                    {
                        extend:    'copyHtml5',
                        footer: true,
                        text:      '<i class="fa fa-files-o"></i>',
                        titleAttr: 'Copiar'
                    },
                    {
                        extend:    'excelHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-excel-o"></i>',
                        titleAttr: 'Exportar a Excel',
                        className: 'btn btn-success'
                        
                    },
                    {
                        extend:    'csvHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-text-o"></i>',
                        titleAttr: 'Exportar a CSV Formato Texto'
                    },
                    {
                        extend:    'pdfHtml5',
                        footer: true,
                        text:      '<i class="fa fa-file-pdf-o"></i>',
                        titleAttr: 'Imprime en PDF'
                    },
                    {
                        extend: 'colvis',
                        className: 'btn btn-success',
                        titleAttr: 'Ocultar/Mostrar Columnas'
                    },
                    {
                        extend: 'print',
                        init: (api, node, config) => $(node).removeClass('btn-secondary'),
                        className: 'btn btn-success',
                        text: '<i class="fas fa-print"></i> Imprimir ',
                        className: 'btn btn-success',
                    }

                ], 
			"ajax":{            
	            "url": "listaasistentescena.php", 
	            "method": "POST", //usamos el metodo POST
	            "dataSrc":""
	        },		
	        "columns":[
                    {"data": "id"},
                    {"data": "IDNroInscripcion"},
                    {"data": "MatriculaProvincial"},
                    {"data": "Nombre"},                    
                    {"data": "DNI"},                    
                    {"data": "NombreAcomp"},
                    {"data": "DNIAcomp"},
                    {"data": "cantidadTitular"},
                    {"data": "cantAcomp"}
                    ],
			order: [[0, 'asc']],	
			"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
			}			
    });       
    $(".modal-header").css("background-color", "#28a745");
	$(".modal-footer").css("background-color", "#28a745");
	$(".modal-header").css("color", "white");    
    $('.modal-title').html("Lista Asistentes Cena");
	$("#ModalListaAsistentesCena").modal('show');
});

$("#cerrarasistentescena").on('click', function(){
	$("#ModalListaAsistentesCena").modal('hide');
});

$("#BotonSalir").on('click', function(){
	$("#ModalVistaDetalle").modal('hide');
});


$("#cerrar").on('click', function(){
	$("#modaltarjetaasado").modal('hide');
});

$(".close").on('click', function(){
	$("#modaltarjetaasado").modal('hide');
});


$("#BotonSalir1").on('click', function(){
	$("#ModalVistaDetalle").modal('hide');
});

$("#btnmodalcena").on('click', function(){
	$("#modaltarjetacena").modal('hide');
});

$(".closecena").on('click', function(){
	$("#modaltarjetacena").modal('hide');
});

$('#example tbody').on('click', 'td', function () {
    //alert( table.cell( this ).data() );
	var idmesa=table.cell( this ).data() ;
	//console.log(idmesa);
	document.getElementById('formPersonas').reset();
	console.log(idmesa);	

	switch(idmesa) {
			
	  case "<button class='btn btn-success btn-circle btn-md'><h4> </h4></button>": 
			nromesa=0
			break;
	 //case "<button class='btn btn-success btn-circle btn-md'><h4>1</h4></button>": 
	 case "<button class='btn btn-primary btn-circle btn-md'><h4>1</h4></button>": 
		  nromesa=1
			break;
	 //case "<button class='btn btn-success btn-circle btn-md'><h4>2</h4></button>":
	 case "<button class='btn btn-primary btn-circle btn-md'><h4>2</h4></button>":
	      nromesa=2
			break;
	
	case "<button class='btn btn-success btn-circle btn-md'><h4>3</h4></button>":
	      nromesa=3
			break;
	case "<button class='btn btn-warning btn-circle btn-md'><h4>3</h4></button>":
			nromesa=3
			break;
	case  "<button class='btn btn-danger btn-circle btn-md'><h4>3</h4></button>":
			nromesa=3
			break;
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>4</h4></button>":    
	      nromesa=4
			break;	
	case "<button class='btn btn-warning btn-circle btn-md'><h4>4</h4></button>":
	      nromesa=4
			break;		
	case "<button class='btn btn-danger btn-circle btn-md'><h4>4</h4></button>":
		    nromesa=4
			break;	
			
	case "<button class='btn btn-success btn-circle btn-md'><h4>5</h4></button>":
		    nromesa=5
			break;	
	case "<button class='btn btn-warning btn-circle btn-md'><h4>5</h4></button>":
		    nromesa=5
			break;	
	case "<button class='btn btn-danger btn-circle btn-md'><h4>5</h4></button>":
	      nromesa=5
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>6</h4></button>":
	 	    nromesa=6
			break;
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>6</h4></button>":
	 	    nromesa=6
			break;
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>6</h4></button>":
	      nromesa=6
			break;		
			
	case "<button class='btn btn-success btn-circle btn-md'><h4>7</h4></button>":
		    nromesa=7
			break;
	case "<button class='btn btn-warning btn-circle btn-md'><h4>7</h4></button>":
		    nromesa=7
			break;
	case "<button class='btn btn-danger btn-circle btn-md'><h4>7</h4></button>":
	      nromesa=7
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>8</h4></button>": 
	 	    nromesa=8
			break;
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>8</h4></button>":
	        nromesa=8
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>8</h4></button>":
	      nromesa=8
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>9</h4></button>": 
	      nromesa=9
			break;		 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>9</h4></button>":
	      nromesa=9
			break;		 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>9</h4></button>":
	      nromesa=9
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>10</h4></button>":
	      nromesa=10
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>10</h4></button>": 
	      nromesa=10
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>10</h4></button>":
	      nromesa=10
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>11</h4></button>":
	      nromesa=11
			break;		 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>11</h4></button>": 
	      nromesa=11
			break;		 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>11</h4></button>":
	      nromesa=11
			break;	
			
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>12</h4></button>": 
	      nromesa=12
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>12</h4></button>": 
	      nromesa=12
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>12</h4></button>":
	      nromesa=12
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>13</h4></button>": 
	      nromesa=13
			break;		 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>13</h4></button>": 
	      nromesa=13
			break;		 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>13</h4></button>":
	      nromesa=13
			break;	

	 case "<button class='btn btn-success btn-circle btn-md'><h4>14</h4></button>": 
	      nromesa=14
			break;		 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>14</h4></button>": 
	      nromesa=14
			break;		 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>14</h4></button>":
	      nromesa=14
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>15</h4></button>": 
	      nromesa=15
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>15</h4></button>": 
	      nromesa=15
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>15</h4></button>":
	      nromesa=15
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>16</h4></button>": 
	      nromesa=16
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>16</h4></button>":
	      nromesa=16
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>16</h4></button>":
	      nromesa=16
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>17</h4></button>": 
	      nromesa=17
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>17</h4></button>": 
	      nromesa=17
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>17</h4></button>":
	      nromesa=17
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>18</h4></button>": 
	      nromesa=18
			break;		 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>18</h4></button>": 
	      nromesa=18
			break;		 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>18</h4></button>":
	      nromesa=18
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>19</h4></button>":
	      nromesa=19
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>19</h4></button>":
	      nromesa=19
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>19</h4></button>":
	      nromesa=19
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>20</h4></button>":
	      nromesa=20
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>20</h4></button>":
	      nromesa=20
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>20</h4></button>":
	      nromesa=20
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>21</h4></button>":
	      nromesa=21
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>21</h4></button>": 
	      nromesa=21
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>21</h4></button>":
	      nromesa=21
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>22</h4></button>":
	      nromesa=22
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>22</h4></button>":
	      nromesa=22
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>22</h4></button>":
	      nromesa=22
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>23</h4></button>":
	      nromesa=23
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>23</h4></button>":
	      nromesa=23
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>23</h4></button>":
	      nromesa=23
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>24</h4></button>":
	      nromesa=24
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>24</h4></button>": 
	      nromesa=24
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>24</h4></button>":
	      nromesa=24
			break;	
	 case "<button class='btn btn-success btn-circle btn-md'><h4>25</h4></button>": 
	      nromesa=25
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>25</h4></button>": 
	      nromesa=25
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>25</h4></button>":
	      nromesa=25
			break;		
	 case "<button class='btn btn-success btn-circle btn-md'><h4>26</h4></button>": 
	      nromesa=26
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>26</h4></button>": 
	      nromesa=26
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>26</h4></button>":
	      nromesa=26
			break;
	 case "<button class='btn btn-success btn-circle btn-md'><h4>27</h4></button>": 
	      nromesa=27
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>27</h4></button>": 
	      nromesa=27
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>27</h4></button>":
	      nromesa=27
			break;	
			
/*---- Cadigo que habilita las mesas 28 29 y 30 -------------------------
/*	 case "<button class='btn btn-success btn-circle btn-md'><h4>28</h4></button>": 
	      nromesa=28
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>28</h4></button>": 
	      nromesa=28
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>28</h4></button>":
	      nromesa=28
			break;	
			
	 case "<button class='btn btn-success btn-circle btn-md'><h4>29</h4></button>": 
	      nromesa=29
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>29</h4></button>": 
	      nromesa=29
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>29</h4></button>":
	      nromesa=29
			break;				

	 case "<button class='btn btn-success btn-circle btn-md'><h4>30</h4></button>": 
	      nromesa=30
			break;	 
	 case "<button class='btn btn-warning btn-circle btn-md'><h4>30</h4></button>": 
	      nromesa=30
			break;	 
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>30</h4></button>":
	      nromesa=30
			break;	*/				
	default:
    	
	};
	//console.log(nromesa);
    var table1 = $('#tableReservas').DataTable({
			'paging'      : false,
		    "responsive": true,
			"bDestroy": true,
			"async" : false,
			"ajax":{            
	            "url": "listareservas.php", 
	            "method": "POST", //usamos el metodo POST
				"data":{nromesa:nromesa}, //enviamos opcion 4 para que haga un SELECT
	            "dataSrc":""
	        },		
	        "columns":[
				{"data": "op"},
				{"data": "nombre"},
				//{"data": "dni"},
				{"data": "ztipo"},
				//{"data": "nrocelular"},
				{"data": "fecha"}
				],
			"columnDefs": [
					{ "width": "15%", "targets": 0 }
				],	
			order: [[3, 'desc']],	
			"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
			}	
	    });
	
	if ( nromesa==1 || nromesa==2){
		  Swal.fire({icon: 'info', title: 'Mesa reservada - Autoridades C\u00EDrculo M\u00E9dico'})
		  $('#ModalVistaDetalle').modal('hide');
	}else if (nromesa==0){
		  $('#ModalVistaDetalle').modal('hide');
		  document.getElementById('formPersonas').reset();	
	}else{	  
		var zidemesa='<button class="btn btn-dark btn-circle btn-md"><h4>' +  nromesa + '</h4></button>'
		$('#inputNroMesa').val(nromesa);
		$(".modal-header").css("background-color", "#28a745");
		$(".modal-footer").css("background-color", "#28a745");
	    $(".modal-header").css("color", "white");
		$('.modal-title').html("Reservas Mesa n&uacutemero : " + zidemesa );	
		$('#ModalVistaDetalle').modal('show');
		
		
	}
	
    } );

    $(document).ready(function(){

        listacena()
        listaasado()    

        //Cambio el icono del control de cena
        $('#sidebarCollapsecena').on('click', function (){
            //$('#sidebar').toggleClass('active');
            $(this).children("i").toggleClass("fa-chevron-down").toggleClass("fa-chevron-up");
        });

        //Cambio el icono del control de asado
        $('#sidebarCollapseasado').on('click', function (){
            //$('#sidebar').toggleClass('active');
            $(this).children("i").toggleClass("fa-chevron-down").toggleClass("fa-chevron-up");
        });        


    });



//botón Ver tarjeta Cena
$(document).on('click', '.btnVerTarjetaCena', function(){
    var znrotarjetacena = $(this).closest("tr").find('td:eq(2)').text();
    var IDNroInscripcioncena = $(this).closest("tr").find('td:eq(4)').text();
    var znombrecena = $(this).closest("tr").find('td:eq(6)').text();
    $(".modal-header").css("background-color", "#0b5394");
    $(".modal-footer").css("background-color", "#eeeeee");
	$(".modal-header").css("color", "white");    
    $('.modal-title').html("Ver Tarjeta Cena nro: " + znrotarjetacena);
    //--Asigno por la clase---.IDNroInscripcion---porque tengo el mismo input-
    $('.IDNroInscripcion').val(IDNroInscripcioncena);
    $('#znrosocioCena').val(IDNroInscripcioncena);
    $('#nombreCena').val(znombrecena);
    //alert(IDNroInscripcioncena);

    var table = $('#tablaacomp').DataTable({
                "paging" : true,
                "info": true,
                "searching": true,
                "responsive": true,
                "bDestroy": true,
                "async" : true,
			"ajax":{            
	            "url": "listaacomp.php", 
	            "method": "POST", //usamos el metodo POST
				"data":{IDNroInscripcioncena:IDNroInscripcioncena}, //enviamos opcion 4 para que haga un SELECT
	            "dataSrc":""
	        },		
	        "columns":[
				{"data": "NombreAcomp"},
				{"data": "DNIAcomp"},
				{"data": "FechaNacAcomp"}
				],
				"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
			}	
	    });       
    $('#modaltarjetacena').modal('show');  
   
 

      

    
});	 

//botón Ver tarjeta Asado
$(document).on('click', '.btnVerTarjetaAsado', function(){
    var znrotarjetaasado = $(this).closest("tr").find('td:eq(2)').text();
    var IDNroInscripcionasado = $(this).closest("tr").find('td:eq(4)').text();
    var znombreasado = $(this).closest("tr").find('td:eq(6)').text();
    $(".modal-header").css("background-color", "#0b5394");
    $(".modal-footer").css("background-color", "#eeeeee");
	$(".modal-header").css("color", "white");    
    $('.modal-title').html("Ver Tarjeta Asado nro: " + znrotarjetaasado);
    //--Asigno por id---#IDNroInscripcion--porque tengo el mismo input--
    $('#IDNroInscripcion').val(IDNroInscripcionasado);
    $('#znrosocioAsado').val(IDNroInscripcionasado);
    $('#nombreAsado').val(znombreasado);
    $('#modaltarjetaasado').modal('show');    
});	    




	</script>
  </body>
</html>