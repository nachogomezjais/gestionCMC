<?php
//header("Content-Type: text/html;charset=utf-8");
include('BDconect.php');
?>

<html>

<style type="text/css">
#menu2 li{
       list-style:none;
	   
       }
</style>	  

<body>

<!-- Trigger the modal with a button 
<button type="button" class="btn btn-success openBtn">Open Modal</button>-->

<!-- Modal -->
<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Datos Legajo M&eacutedico</h4>
              </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
 

<div class="row">
	<div class="col-12 col-md-12"> 
		<div class="table-responsive">
			<table id="table" class="table table-bordered table-hover">
			<thead class="thead-dark">
			<th width="13%">Acci&oacuten</th>			
			<th width="10%">M.P.</th>
			<th width="22%">Nombre</th>
			<th width="12%">Tipo</th>
			<th width="15%">Sexo</th>
			<th width="15%">Edad</th>
			<th width="15%">Dpto</th>
			<th width="15%">Reside en</th>
			<th width="15%">Cond. IVA</th>
			<th width="13%">Especialidad</th>
			<th width="13%">Prest Pami</th>
			</thead>
			<tbody>
			<?php
			  
			  $sql="SELECT * FROM vista_LegajoMedico";	
				$query = $connect -> prepare($sql); 
				$query -> execute(); 
				while($result = $query->fetch(PDO::FETCH_OBJ)){
						echo "<tr>
						<td>
							<!--<button type='button' class='btn btn-success openBtn' zmatricula=".$result -> MatriculaProvincial." >Ver Legajo</button>-->
							<div id='menu2'>
									<!-- <li><a href='http://www.cirmedcat.org.ar/buscadormedico/pdf/index.php?mp=".$result -> MatriculaProvincial."' target='_blank''><i class='fa fa-chevron-circle-right'></i> Const. Acredit.</a></li>-->
									<li><a href='carnet.php?mp=".$result -> MatriculaProvincial."' target='_blank''><i class='fa fa-chevron-circle-right'></i> Carnet</a></li>
									
				            </div>								
						</td>						
						<td>".$result -> MatriculaProvincial."</td>
						<td>".utf8_encode($result -> Nombre)."</td>
						<td>".utf8_encode($result -> Descripcion)."</td>
						<td>".$result -> Sexo."</td>
						<td>".$result -> Edad."</td>
						<td>".utf8_encode($result -> Departamento)."</td>
						<td>".utf8_encode($result -> LugarOrigen)."</td>
						<td>".utf8_encode($result -> CondicionIVA)."</td>
						<td>".utf8_encode($result -> Especialidad)."</td>
						<td>".utf8_encode($result -> PrestadorPami)."</td>
						</tr>";
						
					};
				
			?>
			</tbody>
			</table>
		</div>
	</div>
</div>
<!--<button type='button' class='btn btn-info' data-toggle='modal' data-target='#modal-default' href='javascript:;' onclick='BuscaRLiq(".$result -> MatriculaProvincial.")'>Ver mas...</button>-->

<script>
$('.openBtn').on('click',function(e){
     e.preventDefault();
     var zmp = $(this).attr('zmatricula');
	 //alert(zmp);
    $('.modal-body').load('verdatos.php?id='+zmp ,function(){
        $('#myModal').modal({show:true});
    });
});
</script>

<!--<script>
$('.openBtn').on('click',function(){
    $('.modal-body').load('content.html',function(){
        $('#myModal').modal({show:true});
    });
});
</script>-->
</body>
</html>