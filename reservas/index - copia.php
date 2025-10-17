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
			<h2 class="m-0 font-weight-bold text-primary">Reservas CMC Fiesta d&iacutea del M&eacutedico 2022</h2> 
			    <hr>
				
				<ul class="nav nav-tabs" id="myTab" role="tablist">
					<li class="nav-item active" role="presentation">
						<button class="nav-link active" id="home-tab" data-toggle="tab" data-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true">Gesti&oacuten Reservas</button>
					</li>
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="profileBusqueda-tab" data-toggle="tab" data-target="#busqueda" type="button" role="tab" aria-controls="profile" aria-selected="false">Busqueda</button>
					</li>					
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="profile-tab" data-toggle="tab" data-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false">Informes</button>
					</li>
					<li class="nav-item" role="presentation">
						<button class="nav-link" id="contact-tab" data-toggle="tab" data-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false">Contactos</button>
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
	
	switch(idmesa) {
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
						
						//data:new FormData(this),
						//contentType:false,
						//processData:false,
						success:function(data){
						    //alert(data);
							if (data ==1){ 
								$('#formPersonas')[0].reset();
								$('#ModalVistaDetalle').modal('hide');
								if(action == 'create'){
									//swal("Registrado!", "El registro se guardo con éxito!", "success");
									//alert("Registrado!");
									//Swal.fire('Ud esta Registrado!')		
									$.ajax({
										url:"correoreservar.php",
										method:'POST',
										data:{nromesa:nromesa, dni:dni, nombre:nombre, tipo:tipo,  nrocelular:nrocelular,  mail: mail}, //enviamos opcion 4 para que haga un SELECT	
										});
									Swal.fire({icon: 'success', title: 'Reserva Registrada con Exito!'})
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
				}else if (zdnivalido == 2 ){
					
					zdnivalido=2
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

</script>
</body>
 </html>
