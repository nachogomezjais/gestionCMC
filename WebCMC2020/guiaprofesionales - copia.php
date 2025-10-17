<?php

//Mostramos la conexion para realizar la actualizacion
//Usaremos PDO para conectar PHP con MySQL

/*$connect = new PDO("mysql:host=localhost;dbname=php_consultapdo", "root", "");*/
	
$servidor = "66.97.34.80";
$usuario = "siscmc18";
$password = "CNcirculo2018";
$basedato="cmc";
 
try {
	$connect = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);      
	$connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	//echo "Conexión realizada Satisfactoriamente";
  }

catch(PDOException $e)
  {
  echo "La conexión ha fallado: " . $e->getMessage();
  }


?>
<!DOCTYPE html>
<html lang="en">

<head>
<?php
	    include('titulo.php');
?>

  <link href="styletables.css" rel="stylesheet">
  <!-- DataTables -->		
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.0/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/searchpanes/1.1.1/css/searchPanes.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  

</head>

<body>

    <!-- Preloader Start -->
    <div class="se-pre-con"></div>
    <!-- Preloader Ends -->
    <!-- Header 
    ============================================= -->
    <header id="home">
		<?php
		  include('encabezado.php');
		?>
    </header>
    <!-- End Header -->

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url(assets/img/banner/004.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Guia de Profesionales</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                        <!--<li><a href="index.htm#">Pages</a></li>
						<li class="active">Team</li>-->
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Cuerpo
    ============================================= -->
    <br>
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12">
						<!--Inicio Tabla paginada-->
						<div class="table-responsive">
							<table id="table1" class="table table-bordered table-hover">
								<thead>
					              <tr>
                                    <th >Nombre de Profesional</th>
                                    <th >Especialidad</th>	                                    
					                <th >Horario</th>									
					                <th >Telef Lab.</th>			  
					                <th >Celular Lab.</th>
					                <th >Calle Lab.</th>				
					                <th >Nro</th>								
					                <th >Departamento</th>
					                <th >Atenci&oacute;n Interior</th>								
					                <th >Lugar</th>									
									
					              </tr>
								  
								</thead>
								 <tbody>
									<?php

									//$result = mysql_query("SELECT nomencladorweb.IDObraSocial, obrassocialesweb.Sigla, nomencladorweb.NomCodigo, nomencladorweb.NomDescripcion, nomencladorweb.pesos FROM nomencladorweb INNER JOIN obrassocialesweb ON nomencladorweb.IDObraSocial = obrassocialesweb.IDObraSocial WHERE nomencladorweb.NomDescripcion like 'consul%' Order by nomencladorweb.IDObraSocial", $Conncmc);

                                    $sql="SELECT MatriculaProvincial, Nombre, Descripcion, Departamento, TelefonoLaboral, CelularLaboral, CalleLaboral, NroCasaLaboral, HorarioLunes, MatriculaEspecialidad, AtencionInterior, LugaresAtencionInteriror FROM RegPorfNuevo ORDER BY Nombre";
                                    $query = $connect -> prepare($sql); 
                                    $query -> execute(); 
                                    while($result = $query->fetch(PDO::FETCH_OBJ)){
                                            echo "<tr>
                                            <td>".utf8_encode($result -> Nombre)."</td>
                                            <td>".utf8_encode($result -> Descripcion)."</td>
                                            <td>".$result -> HorarioLunes."</td>
                                            <td>".$result -> TelefonoLaboral."</td>
                                            <td>".utf8_encode($result -> CelularLaboral)."</td>
                                            <td>".utf8_encode($result -> CalleLaboral)."</td>
                                            <td>".utf8_encode($result -> NroCasaLaboral)."</td>
                                            <td>".utf8_encode($result -> Departamento)."</td>
                                            <td>".$result -> AtencionInterior."</td>
                                            <td>".utf8_encode($result -> LugaresAtencionInteriror)."</td>
                                            </tr>";
                                        }
									?>		
								</tbody>
					        </table>
                        </div>
            </div>                            
        </div>
    </div>
    <br>
    <!-- End Cuerpo -->
    <?php
	    include('piepagina.php');
	?>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.0/js/buttons.html5.min.js"></script> 

<script src="https://cdn.datatables.net/searchpanes/1.1.1/js/dataTables.searchPanes.min.js"></script>
<script src="https://cdn.datatables.net/select/1.3.1/js/dataTables.select.min.js"></script>    

<script>
$(document).ready(function() {

    $('#table1').DataTable( {
		'paging'      : true,
		'searching'   : true,
		'destroy'     : true,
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
                targets: [0,2,3,4,5,6,8,9]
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