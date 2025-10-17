<?php
//header("Content-Type: text/html;charset=utf-8");
include('BDconect.php');
?>


<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>

  <meta charset="utf-8">
  <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
  
  <title>Admin. | Circulo M&eacutedico Catamarca - Argentina</title>
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
        page. However, you can choose any other skin. Make sure you
        apply the skin class to the body tag so the changes take effect. -->
  <link rel="stylesheet" href="dist/css/skins/skin-blue.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

 <!-- DataTables -->		
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.0/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  
  <link rel="stylesheet" href="css/style.css" type="text/css">	

<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchpanes/1.1.1/css/searchPanes.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css">
  
 
</head>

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


<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
<!-- Optionally, you can add Slimscroll and FastClick plugins.
     Both of these plugins are recommended to enhance the
     user experience. -->
	 

<!-- DataTables -->
<script src="https://code.jquery.com/jquery-3.3.1.js"></script>
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/buttons.html5.min.js"></script>  


<script src="https://cdn.datatables.net/searchpanes/1.1.1/js/dataTables.searchPanes.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>

<script type="text/javascript" src ="js/script.js"></script>

<script>
$(document).ready(function() {

    $('#table').DataTable( {
		'paging'      : true,
		'searching'   : true,
		'destroy'     : true,
		'responsive'  : true,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
		searchPanes:{
            cascadePanes: true,
			viewTotal: true,
        },
	    dom: 'PlBfrtipB',
		columnDefs: [
            {
                searchPanes: {
                    show:false
                },
                targets: [2]
            }
        ],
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
                titleAttr: 'Exportar a Excel'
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
            }
        ],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    });

} );

</script>	



</body>
</html>