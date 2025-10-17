<?php
include("Connections\Conn.php");
mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");
session_start();
session_register("$varnrosoc"); // registrar $variable en session.
$varnrosocio=$variable; // El valor de la $variable se puede dar


?>   	

<?php   
include("Connections\Conn.php");
mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");

$result = mysql_query("SELECT  dni, password, Nombre FROM usuarios WHERE dni='".$variable."'", $Conn); 
if (mysql_num_rows($result)){ 
echo"Usuario:";
while ($row = @mysql_fetch_array($result)) { 
echo  '<tr border=0  cellpadding=1 cellspacing=1 bordercolor=#CCCCCC bgcolor=#F3F3EF>
	  <td>'.$row["Nombre"].' - </td> 
	  <td>DNI:' .$row["dni"].'</td> 
	</tr>';

			  $varnrosocio=$row["dni"]; 
			  $login=$row["dni"];
  }
  echo "</table> \n"; 
}
else
  echo "&iexcl; No se ha encontrado ning&uacute;n registro !";
?>	 

<!DOCTYPE html>
<html lang="en">

<head>
<?php
    include('titulo.php');
?>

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
    <link href="styletables.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

    </header>
    <!-- End Header -->

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url(assets/img/banner/004.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>ABMOS C.M.C.</h1>
                    <ul class="breadcrumb">
                            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                            <li class="active">ABMOS CMC</li>
                            <li><a href="socios.php" title="Accesos Directos Atención al Socio">Socios</a></li>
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
        <!-- Start Word Process
            ============================================= -->
            <div class="work-process-area bg-gray ">
                <div class="col-md-12 process-items">
                    <!-- Single Item -->
                    <div class="process-item">
                        <div class="icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="info">
                            <span>-.</span>
                            <h4>Modificación Obras Sociales</h4>
                            <br>
                            <span class="text-primary"><a href="loginintranet.php">Cerrar Sesión</a></span>
                            <hr>
                                <!--Inicio Tabla paginada-->
                                <table id="table1" class="display" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>NRO O.S.</th>
                                        <th>OBRA SOCIAL</th>
                                        <th>ULTIMO PAGO</th>
                                        <th>FECHA</th>
                                        <th>ESTADO</th>								
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        //$result = mysql_query('SELECT IDObraSocial, Sigla, UltimoPago, FechaUltimoPago, Estado FROM obrassociales WHERE Estado="Habilitada" AND IDObraSocial<>0 order by IDObraSocial', $Conn);
                                        $result = mysql_query('SELECT IDObraSocial, Sigla, UltimoPago, FechaUltimoPago, Estado FROM obrassociales order by IDObraSocial', $Conn);
                                        while ($row = @mysql_fetch_array($result)) { 
                        //				printf("<option>%s</option>",$row["IDObraSocial"]."  -  ".substr($row["Sigla"],0,40));
                                    echo  '<tr>
                                        <td><strong><a href=actualizacion-de-datos.php?zcodigoos='.$row["IDObraSocial"].'>'.$row["IDObraSocial"].'</a></strong></td>
                                        <td><strong>'.$row["Sigla"].'</strong></td> 
                                        <td><strong>'.$row["UltimoPago"].'</strong></td> 
                                        <td><strong>'.$row["FechaUltimoPago"].'</strong></td> 
                                        <td><strong>'.$row["Estado"].'</strong></td> 								
                                        </tr>';
                                        }
                                        ?>		
                                    </tbody>
                                </table>
                                            

                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
                <!-- End Work Process -->            
        </div>
    </div>
    <br>
    <!-- End Cuerpo -->
    <?php
	    include('piepagina.php');
	?>
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#table1').DataTable();
    } );
    </script>
</body>
</html>