<?php
include("Connections\Conn.php");
mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");
?>

<?php 
//header ('Content-type: text/html; charset=utf-8');
 
/* Para iniciar las sesiones. */ 
/*session_start(); */

include("Connections\Conn.php");

$link = mysql_connect("localhost", "wi550602", "baneZAti73") or die ("No se puede conectar");
mysql_select_db("wi550602_cmc", $link);
$sqlDatos = "SELECT IDObraSocial, Sigla, UltimoPago, FechaUltimoPago FROM obrassociales where IDObraSocial=" . $zcodigoos; 
$rs_Datos = mysql_query($sqlDatos); 
// Pasamos los datos de la query a un array con un bucle while. 
while(@$fila = mysql_fetch_array($rs_Datos)) { 
// Sacamos todas las filas de la base con el array. 
//echo "Apellido/s: "; 
//echo $fila["Apellidos"] . " | "; 
//echo "Nombre/s: "; 
//echo $fila["Nombres"] . " | "; 
//echo "DNI: "; 
//echo $fila["DNI"] . " | "; 
//echo "Provincia: "; 
//echo $fila["Provincia"] . " | "; 
//echo "email: "; 
//echo $fila["Email"] . "<br /><br />"; 
// Pasmos el id seleccionado a una sesi�n y las dem�s filas = campos. 
$_SESSION["IDObraSocial"]=$fila["IDObraSocial"];
$_SESSION["Sigla"]=$fila["Sigla"]; 
$_SESSION["UltimoPago"]=$fila["UltimoPago"]; 
$_SESSION["FechaUltimoPago"]=$fila["FechaUltimoPago"]; 
$_SESSION["Estado"]=$fila["Estado"]; 
} 
// En el formulario pasamos los datos en cada celda. 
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
    </header>
    <!-- End Header -->

    <!-- Start Breadcrumb 
    ============================================= -->
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url(assets/img/banner/004.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Actualización de Datos</h1>
                    <ul class="breadcrumb">
                            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                            <li class="active">Actualización de Datos</li>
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
                            <h4>Actualización de Datos</h4>

                                <form name="form2" id="form2" action="update-campoabmos.php" method="post" accept-charset="utf-8">  
                                <input type="hidden" name="txtNroOS" value="<?php echo  $zcodigoos;?>">
                                <table width="100%"  border="0" cellspacing="0" cellpadding="0">
                                <tr bgcolor="#848078">
                                <td bgcolor="#848078"></td>
                                </tr>

                                <tr bgcolor="#D2CBAC">
                                <td width="29%"><div align="left">Nro O.S.:<br />
                                <input name="NroOS" type="text" id="NroOS" value="<?php echo $_SESSION['IDObraSocial'];?>" size="40" style="text-transform:uppercase" readonly></div>	</td>	
                                </tr>		

                                <tr bgcolor="#D2CBAC">	
                                <td width="29%"><div align="left">Sigla:<br />
                                <input name="Sigla" type="text" id="Sigla" value="<?php echo $_SESSION['Sigla'];?>" size="40" style="text-transform:uppercase" readonly></div>	</td>
                                </tr>

                                <tr bgcolor="#D2CBAC">	
                                <td width="35%"><div align="left">Utimo Pago:<br />
                                <input name="UP" type="text" id="UP" value="<?php echo $_SESSION['UltimoPago'];?>" size="40" style="text-transform:uppercase" required></div>	</td>
                                </tr>	

                                <tr bgcolor="#D2CBAC">
                                <td width="35%"><div align="left">Fecha:<br />
                                <input name="FUP" type="text" id="FUP" value="<?php echo $_SESSION['FechaUltimoPago'];?>" size="40" style="text-transform:uppercase" ></div>	</td>
                                </tr>

                                <tr bgcolor="#848078">
                                <td>
                                <select name="Estado" id="Estado" value="<?php echo $_SESSION['Estado'];?>">
                                <option>Habilitada</option>
                                <option>Suspendida</option>
                                <option>Sin Convenio</option>
                                </select>
                                </td>
                                </tr>

                                <tr>
                                <td height="80" colspan="2"><div align="center">
                                <input class="btn btn-primary" name="submit" type="submit" value="Actualizar Datos" />
                                <input class="btn btn-primary" type="button" value="Cancelar" name="Cancelar" onClick="history.back()" />
                                </div></td>
                                </tr>
                                </table>

                                </form>                                            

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
</body>
</html>