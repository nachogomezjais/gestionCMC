<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <title>Sistema Reservas C.M.C. - Argentina </title>
  </head>

<?php   
	include("referenciascss.php");
?>

  <body>
		<div class="container-fluid" class="shadow-lg p-3 mb-5 bg-white">
			<a href="http://www.cirmedcat.org.ar/reservas/" title="Reservas CMC Fiesta d&iacutea del M&eacutedico 2022">
			<img src="logoBase.png" class="logo" alt="Logo"></a>
			<br>
			<a href="http://www.cirmedcat.org.ar/reservas/" title="Reservas CMC Fiesta d&iacutea del M&eacutedico 2022">
			<h4 class="m-0 font-weight-bold text-primary">Reservas Fiesta d&iacutea del M&eacutedico 2024</h4></a>
			<hr>
				
		<!-- Contador regresivo -->
	        <p>
	           <!--Quedan <span id="days"></span> d&iacuteas / <span id="hours"></span> horas / <span id="minutes"></span> minutos / <span id="seconds"></span> segundos-->
	        </p>
		<!-- Fin contador regresivo -->								 
				
				<ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item active" role="presentation">
						<a class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-exclude" viewBox="0 0 16 16">
  <path d="M0 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2H2a2 2 0 0 1-2-2V2zm12 2H5a1 1 0 0 0-1 1v7h7a1 1 0 0 0 1-1V4z"/>
</svg>
Gesti&oacuten Reservas</a>
						
					<!--<button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true"></button>-->
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link" id="profileBusqueda-tab" data-toggle="tab" data-target="#busqueda" type="button" role="tab" aria-controls="profile" aria-selected="false" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
</svg> Busqueda</a>
						
						<!--<button class="nav-link" id="profileBusqueda-tab" data-toggle="tab" data-target="#busqueda" type="button" role="tab" aria-controls="profile" aria-selected="false"></button>-->
					</li>					
					<li class="nav-item" role="presentation">
					<a class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-card-list" viewBox="0 0 16 16">
  <path d="M14.5 3a.5.5 0 0 1 .5.5v9a.5.5 0 0 1-.5.5h-13a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h13zm-13-1A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h13a1.5 1.5 0 0 0 1.5-1.5v-9A1.5 1.5 0 0 0 14.5 2h-13z"/>
  <path d="M5 8a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7A.5.5 0 0 1 5 8zm0-2.5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm0 5a.5.5 0 0 1 .5-.5h7a.5.5 0 0 1 0 1h-7a.5.5 0 0 1-.5-.5zm-1-5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zM4 8a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0zm0 2.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0z"/>
</svg> Informes</a>
					
						<!--<button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false"></button>-->
					</li>
					<li class="nav-item" role="presentation">
					    <a class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false" href="#"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-video3" viewBox="0 0 16 16">
  <path d="M14 9.5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm-6 5.7c0 .8.8.8.8.8h6.4s.8 0 .8-.8-.8-3.2-4-3.2-4 2.4-4 3.2Z"/>
  <path d="M2 2a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h5.243c.122-.326.295-.668.526-1H2a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v7.81c.353.23.656.496.91.783.059-.187.09-.386.09-.593V4a2 2 0 0 0-2-2H2Z"/>
</svg> Contactos</a>
						<!--<button class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false"></button>-->					
						</li>
				    <li class="nav-item">
				      <a class="nav-link" href="http://www.cirmedcat.org.ar"  target="_blank" title="Pagina Web Circulo Medico de Catamarca"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-globe" viewBox="0 0 16 16">
  <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.877.138-1.718.312-2.5H1.674a6.958 6.958 0 0 0-.656 2.5h2.49zM4.847 5a12.5 12.5 0 0 0-.338 2.5H7.5V5H4.847zM8.5 5v2.5h2.99a12.495 12.495 0 0 0-.337-2.5H8.5zM4.51 8.5a12.5 12.5 0 0 0 .337 2.5H7.5V8.5H4.51zm3.99 0V11h2.653c.187-.765.306-1.608.338-2.5H8.5zM5.145 12c.138.386.295.744.468 1.068.552 1.035 1.218 1.65 1.887 1.855V12H5.145zm.182 2.472a6.696 6.696 0 0 1-.597-.933A9.268 9.268 0 0 1 4.09 12H2.255a7.024 7.024 0 0 0 3.072 2.472zM3.82 11a13.652 13.652 0 0 1-.312-2.5h-2.49c.062.89.291 1.733.656 2.5H3.82zm6.853 3.472A7.024 7.024 0 0 0 13.745 12H11.91a9.27 9.27 0 0 1-.64 1.539 6.688 6.688 0 0 1-.597.933zM8.5 12v2.923c.67-.204 1.335-.82 1.887-1.855.173-.324.33-.682.468-1.068H8.5zm3.68-1h2.146c.365-.767.594-1.61.656-2.5h-2.49a13.65 13.65 0 0 1-.312 2.5zm2.802-3.5a6.959 6.959 0 0 0-.656-2.5H12.18c.174.782.282 1.623.312 2.5h2.49zM11.27 2.461c.247.464.462.98.64 1.539h1.835a7.024 7.024 0 0 0-3.072-2.472c.218.284.418.598.597.933zM10.855 4a7.966 7.966 0 0 0-.468-1.068C9.835 1.897 9.17 1.282 8.5 1.077V4h2.355z"/>
</svg> Web C.M.C.</a>
				    </li>				
				</ul>
				<div class="tab-content" id="myTabContent">
						  <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
								<!--</br>
								<h4>Estado de las Reservas</h4>	
								</br>--->
								<table id="example" class="table table-striped table-bordered" style="width:100%">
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
								<div class="alert alert-primary" role="alert">
									<h4 class="alert-heading">Referencias</h4>
									<p>La mesa seleccionada no hace referencia  a una ubicaci&oacuten  espec&iacutefica en el sal&oacuten.</p>
									<button type="button" class="btn btn-primary btn-circle btn-xl" Title="Mesas Reservadas Autoridades C.M.C.">Res. CMC</button>
								    <button type="button" class="btn btn-success btn-circle btn-xl" Title="Mesas Libre Sin Reservas Cargadas">Libre</button>
								    <button type="button" class="btn btn-warning btn-circle btn-xl" Title="Mesas Con Reservas Cargadas de 1 a 9 Integrantes">Semi</button>
								    <button type="button" class="btn btn-danger btn-circle btn-xl" class="text-left" Title="Mesas Con Reserva Completa 10 Integrantes">LLena</button>
									<hr>
								   <div class="row">
									<!-- Start Google Maps
									============================================= -->
									<div class="mapouter"><div class="gmap_canvas"><iframe width="100%" height="500" id="gmap_canvas" src="https://maps.google.com/maps?q=club%20medico%20catamarca&t=&z=15&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe><a href="https://123movies-to.org">123 movies</a><br><style>.mapouter{position:relative;text-align:right;height:500px;width:100%;}</style><a href="https://www.embedgooglemap.net">google maps websites</a><style>.gmap_canvas {overflow:hidden;background:none!important;height:500px;width:100%;}</style></div></div>  	
									<!-- End Google Maps -->								
									</div>	 								
								</div>	

						  </div>
						  <div class="tab-pane fade" id="busqueda" role="tabpanel" aria-labelledby="profile-tab">
										<?php  
										 include ('consultareservas.php');
										?>
						  </div>
						  <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
									<?php  
										include ('informepormesa.php');
									?>
						  </div>
						  <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
								     <?php 
										include("contactos.php");
									 ?>

						  </div>
				</div>
						
				
		</div>
		
<!-- Modal -->
<div class="modal fade" id="ModalVistaDetalle" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Vista Previa Detalle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
	  
			<!--<li class="list-group-item">
			<b>Codigo:</b> <a class="float-right" id="at-IDCodigoDpto"></a>
			<br>
			<b>Departamento:</b> <a class="float-right" id="at-NombreDpto"></a>
			</li>-->
				<!--<div class="container">-->
				<div class="container-fluid border">
				<!--<div class="container border">-->
				<!--<div class="container p-3 my-3 bg-dark text-white">-->
				<!--<div class="container p-3 my-3 bg-primary text-white">-->
                    <!-- DataTales Example -->
					  <!--<div class="card shadow mb-2">
						<div class="card-body">	-->
						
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
								<h4>Formulario de Reserva:</h4>
								  <!-- Inicio Formulario -->
									<!--<form class="row g-3">-->
									<form class="form-horizontal" id="formPersonas" enctype="multipart/form-data">
									<input type="hidden" name="action" id="action">    
									<input type="hidden" name="id" id="id"> 
										<div class="row">	
											 <div class="col-md-2">
											    <label for="inputNroMesa" class="form-label">Mesa</label>
											    <input type="text" class="form-control form-control-sm" id="inputNroMesa" disabled>
											  </div>
											  <div class="col-md-4">
											    <label for="inputdni" class="form-label">DNI</label>
											    <input type="number" class="form-control form-control-sm" id="inputdni"   autocomplete="off" autofocus required>
											  </div>
											  <div class="col-md-4">
											  <label for="inputtipo" class="form-label">En Condici&oacuten de</label>
												<select class="form-select" name="inputtipo" id="inputtipo"  class="form-control" aria-label="Default select example" required>
												  <option value="1" selected>Socio</option>
												  <!--<option value="2">Conyugue</option>
												  <option value="3">Hijo</option>-->
												  <option value="4">Acompa&ntildeante</option>
												</select>	
											</div>

											 <!-- <div class="col-md-3">
											    <label for="inputdnititular" class="form-label">DNI Socio Titular</label>
											    <input type="number" class="form-control form-control-sm" id="inputdnititular"   autocomplete="off" autofocus required>
											  </div>-->
											
										</div>
										<div class="row">
											  <div class="col-md-10">
											    <label for="inputNombre" class="form-label">Apellido y Nombre</label>
											    <input style="text-transform: uppercase;" type="text" class="form-control form-control-sm" form-control-sm id="inputNombre"  autocomplete="off" required>
											  </div>

										</div>
										
										<div class="row">								
											  <div class="col-10">
											    <label for="inputNroCelular" class="form-label" >Nro Celular</label>
											    <input type="number" class="form-control form-control-sm" id="inputNroCelular" placeholder="3834999999" autocomplete="off" required>
											  </div> 
										</div>
										<div class="row">	  
											  <div class="col-md-10">
											    <label for="inputmail" class="form-label">e-mail</label>
											    <input type="email" class="form-control form-control-sm" id="inputmail" placeholder="name@example.com" autocomplete="off" required>
											  </div>
										</div>	  
									  <br>	
									  <div class="d-grid gap-2 col-4 mx-auto">
									    <button class="btn btn-primary btn-md" type="submit">Registrar Reserva</button>
										<div id="respuesta"></div>
									  </div>	
									  <br>
									</form>
									<!-- Fin Formulario -->
							</div>
					</div>				
				
                </div>
                <!-- /.container-fluid -->

			
			
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dark" data-dismiss="modal">Salir</button>
      </div>
    </div>
  </div>
</div>
		
		

<!-----Fin Modal ayuda---------------------->
		
	<!--<h4>Normal Circle Buttons</h4>
    <button type="button" class="btn btn-primary btn-circle btn-sm">Blue</button>
    <button type="button" class="btn btn-secondary btn-circle btn-sm">Gray</button>
    <button type="button" class="btn btn-success btn-circle btn-sm">Green</button>
    <button type="button" class="btn btn-danger btn-circle btn-sm">Red</button>
    <button type="button" class="btn btn-warning btn-circle btn-sm">Yellow</button>
    <button type="button" class="btn btn-light btn-circle btn-sm">White</button>
    <button type="button" class="btn btn-dark btn-circle btn-sm">Black</button>
  
    <h4>Referencias</h4>
  <button type="button" class="btn btn-primary btn-circle btn-xl">Blue</button>
    <button type="button" class="btn btn-secondary btn-circle btn-xl">Gray</button>
    <button type="button" class="btn btn-success btn-circle btn-xl">Libre</button>
    <button type="button" class="btn btn-warning btn-circle btn-xl">SemiOcupada</button>
    <button type="button" class="btn btn-danger btn-circle btn-xl">Ocupada</button>
    <button type="button" class="btn btn-light btn-circle btn-xl">White</button>
    <button type="button" class="btn btn-dark btn-circle btn-xl">Black</button> -->
 
<?php
include("referenciasjs.php");
?>

<script>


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

$(document).on('click', '.btnBorrar', function(){
	var zdocumento = $(this).attr("zdoc");
	Swal.fire({
	title: 'Cancela Reserva?',
	text: "Est\u00E1 seguro que desea cancelar la reserva",
	icon: 'warning',
	showCancelButton: true,
	confirmButtonColor: '#3085d6',
	cancelButtonColor: '#d33',
	cancelButtonText: 'No',
	confirmButtonText: 'Si'
  	}).then((result) => {
	if (result.isConfirmed) {
			let valor1 = prompt("Ingrese C\u00F3digo de la Reserva");
			if(!isNaN(valor1) && valor1 != null && valor1 != ''){
				if (valor1 !=''){ 
					$.ajax({
						url:"borroreserva.php",
						//async:false,
						method:'POST',
						data:{dni:zdocumento, codigoreserva:valor1}, //enviamos opcion 4 para que haga un SELECT
						success: function(respuestaborroreserva){

							var datosresp=JSON.parse(respuestaborroreserva);
							if (datosresp.status=='success'){
								Swal.fire({icon: datosresp.status, title: datosresp.message})
								$('#ModalVistaDetalle').modal('hide');
								table.ajax.reload();
							} else {
								Swal.fire({icon: datosresp.status, title: datosresp.message})
							} 

						}
						});	
						
			
				}else{
				   Swal.fire({icon: 'success', title: 'Debe ingresar el c\u00F3digo de la reserva a anular'})
				}
			}else{
				   Swal.fire({icon: 'error', title: 'El c\u00F3digo de reserva debe ser un n\u00FAmero'})
			}  
	}
	})		
});
 
 
$(document).ready(function(){

	$("#formPersonas").submit(function(event){
		event.preventDefault();  
		var nromesa = $.trim($("#inputNroMesa").val());
		var dni = $.trim($("#inputdni").val());
		var nombre = $.trim($("#inputNombre").val());
		var tipo = $.trim($("#inputtipo").val());  
		var nrocelular  = $.trim($("#inputNroCelular").val());
		var mail = $.trim($("#inputmail").val());
		//var dnititular = $.trim($("#inputdnititular").val());
		var action = $('#action').val(); 
		//var zdnivalido='1';
		
		//alert(action);
		var action='create';
		//alert(tipo);
		if(dni != '' && nombre != '' && tipo != '' && nrocelular != '' && mail !='')
		{
			validaDNI(dni, nromesa)
			
			
			//alert('Despues de validar dni Registro');
			//console.log("valor zdnivaldi");
			//console.log(zdnivalido);
			if (zdnivalido==1){
			      //alert('Registro');
					$.ajax({
						url:"crud.php",
						async:false,
						method:'POST',
			            data:{nromesa:nromesa, dni:dni, nombre:nombre, tipo:tipo,  nrocelular:nrocelular,  mail: mail}, //enviamos opcion 4 para que haga un SELECT
						success:function(data){
							if (data ==1){ 
								$('#formPersonas')[0].reset();
								$('#ModalVistaDetalle').modal('hide');
								if(action == 'create'){
									$.ajax({
										url:"correoreservar.php",
										method:'POST',
										data:{nromesa:nromesa, dni:dni, nombre:nombre, tipo:tipo,  nrocelular:nrocelular,  mail: mail}, //enviamos opcion 4 para que haga un SELECT	
										});
									Swal.fire({icon: 'success', title: 'Reserva Registrada con \u00c9xito! V\u00eda  mail recibir\u00e1 su C\u00F3digo de Reserva'})
									
									document.getElementById('formPersonas').reset();
									table.ajax.reload();
									//tablaPersonas.ajax.reload();	
								}
								//tablaPersonas.ajax.reload();
							}else{ 
								//$('#createRow').modal('hide');
								//tablaPersonas.ajax.reload();
								//swal("Actualizado!", "Registro guardado sin cambios!", "warning");
								//Swal.fire("Hubo un error, intente nuevamente!")
								Swal.fire({icon: 'warning', title: 'ud ya tiene cargada una reserva'})
								//alert("No Actualizado!");
							}
						},
						error: function(data) {
						    //alert("Hubo un error, intente nuevamente!");
							Swal.fire('Hubo un error, intente nuevamente!')
							//swal("Error!", "Hubo un error, intente nuevamente!", "error");
						}	
						
					});
			}
			else
			{
				//Swal.fire({icon: 'warning', title: 'Dni erroneo, por favor verifique el nro'})
				if (zdnivalido==2){
				   Swal.fire({icon: 'warning', title: 'DNI erroneo, formato no v\u00E1lido, por favor  verifique el n\u00FAmero, DNI menor a 10 millones completar con cero a la izquierda'}) 
				} else if (zdnivalido==3) {
				   Swal.fire({icon: 'warning', title: 'Ud ya tiene cargada una reserva'})
				   document.getElementById('formPersonas').reset();
				 }else if (zdnivalido==4) {
				   Swal.fire({icon: 'warning', title: 'Mesa Completa'})
				   document.getElementById('formPersonas').reset();				   
				}   
				
				
			}
		}		
	}); 
					
		
	function validaDNI(dni, nromesa){
	  var ex_regular_dni; 
	  ex_regular_dni = /^\d{8}(?:[-\s]\d{4})?$/;
	  if(ex_regular_dni.test (dni) == true){
				
		   zdnivalido=1;
		   // alert('Dni valido');
			
		$.ajax({
		 url: 'validoreserva.php',
		 async:false,
		 type: 'POST',
		 //timeout: 10000,
		 data: {id: dni, nromesa:nromesa},
		success: function(respuestavalida){
				//console.log(respuesta);
				var datos=JSON.parse(respuestavalida);
				//console.log(datos);
				//console.log("veresto "); 
				//console.log(datos[0].total); 
				//zdnivalido=datos[0].total;
				//console.log("antes de succe");
				//console.log(zdnivalido);
				
				zdnivalido=datos[0];
				//console.log("depues de succe");
				console.log(zdnivalido);
				///if (zdnivalido <= 0 ){
				if (zdnivalido == 1 ){
					
					//console.log(zdnivalido);
					//alert('Por por 0');	
					zdnivalido=1 
				}else if (zdnivalido == 3 ){
					
					zdnivalido=3
					//console.log(zdnivalido);
					//alert('Por por 1');
				}if (zdnivalido == 4 ){
					
					zdnivalido=4
					//console.log(zdnivalido);
					//alert('Por por 1');							
				}
			
			 }
		})		
			
	  }else{ 
	       zdnivalido=2;
	     //'alert('Dni erroneo, formato no válido');
	   }
	}
	
});

 document.addEventListener('DOMContentLoaded', () => { 

        //===
        // VARIABLES
        //===
        const DATE_TARGET = new Date('12/03/2022 08:00 PM');
        // DOM for render
        const SPAN_DAYS = document.querySelector('span#days');
        const SPAN_HOURS = document.querySelector('span#hours');
        const SPAN_MINUTES = document.querySelector('span#minutes');
        const SPAN_SECONDS = document.querySelector('span#seconds');
        // Milliseconds for the calculations
        const MILLISECONDS_OF_A_SECOND = 1000;
        const MILLISECONDS_OF_A_MINUTE = MILLISECONDS_OF_A_SECOND * 60;
        const MILLISECONDS_OF_A_HOUR = MILLISECONDS_OF_A_MINUTE * 60;
        const MILLISECONDS_OF_A_DAY = MILLISECONDS_OF_A_HOUR * 24

        //===
        // FUNCTIONS
        //===

        /**
        * Method that updates the countdown and the sample
        */
        function updateCountdown() {
            // Calcs
            const NOW = new Date()
            const DURATION = DATE_TARGET - NOW;
            const REMAINING_DAYS = Math.floor(DURATION / MILLISECONDS_OF_A_DAY);
            const REMAINING_HOURS = Math.floor((DURATION % MILLISECONDS_OF_A_DAY) / MILLISECONDS_OF_A_HOUR);
            const REMAINING_MINUTES = Math.floor((DURATION % MILLISECONDS_OF_A_HOUR) / MILLISECONDS_OF_A_MINUTE);
            const REMAINING_SECONDS = Math.floor((DURATION % MILLISECONDS_OF_A_MINUTE) / MILLISECONDS_OF_A_SECOND);
            // Thanks Pablo Monteserín (https://pablomonteserin.com/cuenta-regresiva/)

            // Render
            SPAN_DAYS.textContent = REMAINING_DAYS;
            SPAN_HOURS.textContent = REMAINING_HOURS;
            SPAN_MINUTES.textContent = REMAINING_MINUTES;
            SPAN_SECONDS.textContent = REMAINING_SECONDS;
        }

        //===
        // INIT
        //===
        updateCountdown();
        // Refresh every second
        setInterval(updateCountdown, MILLISECONDS_OF_A_SECOND);
    });
	//---recarga la pagina cada 1 minuto-----------
	setInterval("location.reload()",300000);	
	
	//----funcion para recargar archivo php en un determinado tiempo------
	/*setInterval(
		function(){
			$('#seccionRecargar').load('consultareservas.php');	
		},2000
	);*/	
	
	
</script>

<!--<div id="seccionRecargar"></div>-->

</body>
 </html>
