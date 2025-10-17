<?php
session_start();
include("encabezado.php");   
?>

<?php   
	include("referenciascss.php");
?>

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
                <div class="card-header  text-white  bg-dark">
                    <i class="fas fa-table me-1"></i>
                    <?php 
                        echo "Reserva tu Mesa Usuario: " .$_SESSION['idusuario']. " - ". $_SESSION['nombreusuario'] ;
                    ?>
				<a id="nombre_marcador3"></a>					
                </div>
                <div class="card-body">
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
                </div>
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
        </div>
    </main>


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
        <button type="button" class="btn btn-dark" data-dismiss="modal" id="BotonSalir1">Salir</button>
      </div>
    </div>
  </div>
</div>
<!-----Fin Modal Reservas---------------------->


<?php
include("pie.php");   
?>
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

$("#BotonSalir").on('click', function(){
	$("#ModalVistaDetalle").modal('hide');
});

$("#BotonSalir1").on('click', function(){
	$("#ModalVistaDetalle").modal('hide');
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
	
	//case "<button class='btn btn-success btn-circle btn-md'><h4>3</h4></button>":
	case "<button class='btn btn-primary btn-circle btn-md'><h4>3</h4></button>":		
	      nromesa=3
			break;
/* 	case "<button class='btn btn-primary btn-circle btn-md'><h4>2</h4></button>":	
			nromesa=3
			break;
	case "<button class='btn btn-primary btn-circle btn-md'><h4>2</h4></button>":		
			nromesa=3
			break; */
			
	// case "<button class='btn btn-success btn-circle btn-md'><h4>4</h4></button>":    
	case "<button class='btn btn-primary btn-circle btn-md'><h4>4</h4></button>":		
	      nromesa=4
			break;	
/* 	case "<button class='btn btn-warning btn-circle btn-md'><h4>4</h4></button>":
	      nromesa=4
			break;		
	case "<button class='btn btn-danger btn-circle btn-md'><h4>4</h4></button>":
		    nromesa=4
			break;	 */
			
	//case "<button class='btn btn-success btn-circle btn-md'><h4>5</h4></button>":
	case "<button class='btn btn-primary btn-circle btn-md'><h4>5</h4></button>":		
		    nromesa=5
			break;	
/* 	case "<button class='btn btn-warning btn-circle btn-md'><h4>5</h4></button>":
		    nromesa=5
			break;	
	case "<button class='btn btn-danger btn-circle btn-md'><h4>5</h4></button>":
	      nromesa=5
			break;	 */
			
	//case "<button class='btn btn-success btn-circle btn-md'><h4>6</h4></button>":
	case "<button class='btn btn-primary btn-circle btn-md'><h4>6</h4></button>":		
	 	    nromesa=6
			break;
/* 	 case "<button class='btn btn-warning btn-circle btn-md'><h4>6</h4></button>":
	 	    nromesa=6
			break;
	 case "<button class='btn btn-danger btn-circle btn-md'><h4>6</h4></button>":
	      nromesa=6
			break; */		
			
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
	      nromesa>10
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
	
	if ( nromesa==1 || nromesa==2 || nromesa==3 || nromesa==4 || nromesa==5 || nromesa==6){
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
						url:"borroreservamesa.php",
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
			
			//zdnivalido=1;
			//alert('Despues de validar dni Registro');
			//console.log("valor zdnivaldi");
			//console.log(zdnivalido);
			if (zdnivalido==1){
			      //alert('Registro');

				//--Primer ajax valido si ya tiene una compra de tarjeta echa-------//
				$.ajax({
						url: "validocompratarjeta.php",
						async:false,
						method: "POST",
						data: {dni:dni, opcion:1},
						dataSrc:""
						})
						.done(function(resultadocompra) {
							//alert(resultadocompra);
							if (resultadocompra == 0) {
								Swal.fire("Atención Comprar Tarjeta!", "Para reservar la mesa, ud tiene que comparar primero la tarjeta de la cena. ", "success");
								//return false;
							}else{
								//alert(dni);
								//alert("Si tiene tarjeta");
								$.ajax({
									url:"crudreservas.php",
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


