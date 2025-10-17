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
                    <h1>PAGOS - ESTADOS NOVEDADES OBRAS SOCIALES</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                        <li class="active">Pagos - Estados Obras Sociales</li>
                        <li><a href="novedadesobrassocialescmc.php">Novedades Obras Sociales</a></li>
                        <li ><a href="socios.php">Socios</a></li>
                        <li><a href="contact.php">Contactos</a></li>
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
                    <!-- Single Item -->
                    <div class="process-item about-list">
                        <div class="info">
                            <h4><i class="fa fa-check-circle"></i> Pagos - Estados Obras Sociales:</h4>
                            <p>
                            <li align="left" class="text-strong text-dark">Convenios: estado de los convenios con Nuestra Institución.</li>
                            <li align="left" class="text-strong text-dark">Pagos: realizados que ingresaron a Nuestra Institución. Serán liquidados en el transcurso del mes.</li>
                            <li align="left" class="text-strong text-dark">Actualizado: <script type="text/javascript">
																		var date = new Date();
																		var d  = date.getDate();
																		var day = (d < 10) ? '0' + d : d;
																		var m = date.getMonth() + 1;
																		var month = (m < 10) ? '0' + m : m;
																		var yy = date.getYear();
																		var year = (yy < 1000) ? yy + 1900 : yy;
																		document.write(day + "/" + month + "/" + year);
																		</script></p>
                            </li>
                        </div>
                    </div>
                    <!-- End Single Item -->
                        <!--Inicio Tabla paginada-->
						<div class="table-responsive">
		  <div>
          <table id="table" class="display" cellspacing="0" width="100%">
		  <thead>
              <tr>
                <th width="50">CODIGO</th>
				<th width="513">OBRA SOCIAL</th>
				<th width="200">FECHA ULTIMO PAGO</th>
				<th width="300">PERIODO PAGADO</th>               
                <th width="215">ESTADO</th>												
				<!--<th width="150">Cód. O.S.</th>
				<th width="150">Novedades</th>-->
              </tr>
			 </thead>
			  <tbody>
                <?php
				
                $sql="SELECT IDObraSocial, Sigla, Estado, FechaUltimoPago, UltimoPago FROM obrassociales WHERE Estado='Habilitada' AND IDObraSocial<='999999' ORDER BY FechaUltimoPago DESC";
                $query = $connect -> prepare($sql); 
                $query -> execute(); 
                while($result = $query->fetch(PDO::FETCH_OBJ)){

                   
                    if(is_null($result ->FechaUltimoPago)){
                        $zFecha="";
                        $zUltimoPago="";

                    } else{
                        $zFecha=date("Y-m-d", strtotime($result ->FechaUltimoPago));
                        $zUltimoPago=utf8_encode($result -> UltimoPago);
                    }    

                   // var_dump($zfecha);

                    echo "<tr>
					<td>".$result -> IDObraSocial."</td>
                    <td>".utf8_encode($result -> Sigla)."</td>
                    <td>".$zFecha."</td>
                    <td>".$zUltimoPago."</td>					
                    <td>".$result -> Estado."</td>
                    </tr>";
                }    

				?>
			  </tbody>
            </table>
			</div>	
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

    $('#table').DataTable( {
		'paging'      : true,
		'searching'   : true,
		'destroy'     : true,
		pageLength: 25,
        //dom: 'lfrtipB', debo activar para que los botones esten al pie de la tabla
		searchPanes:{
            cascadePanes: true,
			viewTotal: true,
			columns: [ 0,1,2,3 ],
			dtOpts: {
	          select: { style: 'multi'},
	          order: [[ 0, "desc" ]]
	        }        
        },
		
		/*searchPanes:  {
	        cascadePanes: true,
			viewTotal: true,
	        columns: [ 0,1,2 ],
	        dtOpts: {
	          select: { style: 'multi'},
	          order: [[ 0, "desc" ]]
	        }                                 
		},		*/
		
	    dom: 'PlBfrtipB',
		columnDefs: [
            {
                searchPanes: {
                    show:false
                },
				targets: [3],
				targets: [4]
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
		order: [[2, 'desc']],
		"language": {
            "url": "//cdn.datatables.net/plug-ins/9dcbecd42ad/i18n/Spanish.json"
        }	
    });

} );

</script>	
</body>
</html>