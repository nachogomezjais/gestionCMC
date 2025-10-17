<?php   
	include("referenciascss.php");
?>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
<div class="modal-dialog modal-lg">
    <div class="modal-content">
    <div class="modal-header bg-info">
        <h5 class="modal-title text-white" id="staticBackdropLabel">Reservas Fiesta día del Médico</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <div class="modal-body">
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

    <div class="modal-footer bg-secondary">
        <button type="button" class="btn btn-secondary bg-danger" data-dismiss="modal">Cerrar</button>
        <!-- <button type="button" class="btn btn-primary">Understood</button> -->
    </div>
    </div>
</div>
</div>  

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

</script>
