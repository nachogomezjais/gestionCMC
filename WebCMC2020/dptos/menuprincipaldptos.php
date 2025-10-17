<?php
include('restrict.php');
include("Connections\Conn.php");
include("Connections\Conncmc.php");
mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");


$hostname_Conn1 = "66.97.34.80";
$database_Conn1 = "cmc";
$username_Conn1 = "siscmc18";
$password_Conn1 = "CNcirculo2018";
$Conncmc = mysql_connect($hostname_Conn1, $username_Conn1, $password_Conn1) or trigger_error(mysql_error(),E_USER_ERROR); 

mysql_select_db ("cmc", $Conncmc) OR die ("No se puede conectar");

?>   

<?php
//initialize the session
session_start();

// Se asume como global $variable.
// No distinguiendo si es de sesión o de otro metodo 
// Si fallase el inico de session, una $variable
// entrando por GET podria ser considerado 
// como la varaible de la sesión:
// lee_variable.php?variable=mi_valor_trampa
//echo $variable; 

session_register("varnrosocio"); // registrar $variable en session.
session_register("login"); // registrar $variable en session.
//$varnrosocio=$_GET['usuario']; // El valor de la $variable se puede dar
// en cuanquier momento.


// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}
if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  //to fully log out a visitor we need to clear the session varialbles
  session_unregister('MM_Username');
  session_unregister('MM_UserGroup');
  $logoutGoTo = "login.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
}

?>
<!DOCTYPE html>
<html lang="en-US">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="Last-Modified" content="0">
	<meta http-equiv="Pragma" content="no-cache"> 
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="description" content="" />
	<meta name="keywords" content="" />
    <title>Circulo Médico de Catamarca</title>
	<link rel="shortcut icon" href="favicon.ico" />

	 <!--Para ico ir arriba-->
	<link rel="stylesheet" href="css/bootstrap.css" >
    <link rel="stylesheet" href="css/font-awesome.min.css" >
	<link rel="stylesheet" href="css/theme.css" >		

    <link rel="stylesheet" href="css/components.css">  
    <link rel="stylesheet" href="css/icons.css">  
    <link rel="stylesheet" href="css/responsee.css">
    <link rel="stylesheet" href="owl-carousel/owl.carousel.css">
    <link rel="stylesheet" href="owl-carousel/owl.theme.css">
    <link rel="stylesheet" href="css/lightcase.css">
	
    <!-- CUSTOM STYLE -->
    <link rel="stylesheet" href="css/template-style.css">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,700,800&subset=latin,latin-ext' rel='stylesheet' type='text/css'>
    <script type="text/javascript" src="js/jquery-1.8.3.min.js"></script>
    <script type="text/javascript" src="js/jquery-ui.min.js"></script>    
    <script type="text/javascript" src="js/validation.js"></script> 
    

		<!--Easy Responsive Tabs to Accordion-->
    <meta charset='utf-8'>
    <meta http-equiv="X-UA-Compatible" content="chrome=1">
    <link rel="stylesheet" type="text/css" href="css/easy-responsive-tabs.css " />
    <script src="js/jquery-1.9.1.min.js"></script>
    <script src="js/easyResponsiveTabs.js"></script>

	<!--tabla paginada-->
	<link rel="stylesheet" href="http://cdn.datatables.net/1.10.2/css/jquery.dataTables.css">
	<script type="text/javascript" src="http://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
	<script src="jstabla/table.js"></script>	
	<script src="jstabla/dataTables.jqueryui.min.js"></script>	

  <body class="size-1140 primary-color-aqua">
  
    <!-- HEADER -->
    <header role="banner">    
      
      <!-- Top Navigation -->
      <nav class="background-white background-primary-hightlight">
	  <div class="s-12 l-five">
            <a href="index.html" class="logo"><img src="img/logoBase.png" alt=""></a>
			<!--<a href="index.html" class="logo"><img src="img/logoBase.png" alt=""></a>-->			
  	  </div>	
            <div class="top-nav s-12 l-10">
            <p class="nav-text"></p>
            <ul class="right chevron">
              <li>
			    <a>Clave Ingreso</a>
				<ul>
                  <li><a href="cambioclave.php">Cambiar clave Ingreso</a></li>
                </ul>								  				
			  </li>
              <li><a href="login.php">Cerrar Sesión</a></li>
            </ul>
          </div>
      </nav>
<div align="center">
	<h2 class="margin-bottom-0 text-thin text-strong" align="center" style="font-size:24px" >Sistema de Consultas</h2>
</div>	  

<style type="text/css" rel="stylesheet">
#containerID1 {
   margin:30px;
   width:auto;
}

.button {
  display: inline-block;
  border-radius: 4px;
  background-color: #3a61aa;
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 14px;
  padding: 15px;
  width: 150px;
  transition: all 0.5s;
  cursor: pointer;
  margin: 15px;
}

.button span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}

.button span:after {
  content: '»';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}

.button:hover span {
  padding-right: 25px;
}

.button:hover span:after {
  opacity: 1;
  right: 0;
}

.luz.on{
  color: #0099ff;/*color del texto al cambiar*/
  text-shadow:
     1px  1px rgba(255, 255, 255, .1),
    -1px -1px rgba(0, 0, 0, .88),
     0px  0px 20px #0099ff;/*color de la luz del texto*/
}
.luz{
  font-size:16px;/*tamaño de la fuente*/
  color: #FFFFFF;
}  

.footer {
    height: 50px;
    bottom: 0;
    color:#fff;
    padding-top:20px;
    width: 100%;
    background: #00003E;
    background: -webkit-linear-gradient(to right, #31BDE6, #00003E); 
    background: linear-gradient(to right, #31BDE6, #00003E);
    text-align:center;
}

.video {
   position: relative;
   padding-bottom: 56.25%;
   overflow: hidden;
}

.video iframe {
    position: absolute;
    display: block;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

</style>
</head>
	
<div class="background-primary padding text-left">
		
		<div class="line">
		<div align="left"><img src="img/autoridades/usuarioweb.png" alt="" class="th"></div>	
			<?php      
			include("Connections\Conn.php");
			mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");
			$result = mysql_query("SELECT IDNroInscripcion, Nombre, Documento FROM LegajoMedico where Documento='".$variable."'", $Conn); 
			if (mysql_num_rows($result)){ 

			   echo"Usuario:";
			  while ($row = @mysql_fetch_array($result)) { 
			echo  '<tr border=0  cellpadding=1 cellspacing=1 bordercolor=#CCCCCC bgcolor=#F3F3EF>
				  <td>'.$row["Nombre"].' - </td> 
				  <td>Nro Socio: '.$row["IDNroInscripcion"].' - </td>
				  <td>DNI:' .$row["Documento"].'</td> 
				</tr>';

						  $varnrosocio=$row["IDNroInscripcion"]; 
						  $login=$row["Documento"];
			  }
			  echo "</table> \n"; 
			}
			else
			  echo "&iexcl; No se ha encontrado ning&uacute;n registro !";
			?>
		</div>
			 
		<div class="line">
			<?php      
			$result25 = mysql_query("SELECT LegajoMedico.IDNroInscripcion, LegajoMedico.Nombre, LegajoMedico.MatriculaProvincial, LegajoMedico.Documento, ClavesOSEP.ClaveOSEP
			FROM LegajoMedico INNER JOIN  ClavesOSEP ON LegajoMedico.MatriculaProvincial = ClavesOSEP.MP where Documento='".$variable."'", $Conn); 
			if (mysql_num_rows($result25)){ 
			  echo "Su Contrase&ntilde;a para la Validaci&oacute;n de Ordenes Web OSEP: "; 
			   while ($row = @mysql_fetch_array($result25)) { 
			echo  '<tr border=0  cellpadding=1 cellspacing=1 bordercolor=#CCCCCC bgcolor=#F3F3EF>
			       <td width=300 >'.$row["ClaveOSEP"].'</td> 
			    </tr>';

			  }
			  echo "</table> \n"; 
			}
			else
			  echo "&iexcl; No se ha encontrado ning&uacute;n registro !";
			?>
		</div>

		<div class="line">
			<?php 
			$result26 = mysql_query("SELECT LegajoMedico.IDNroInscripcion, LegajoMedico.Nombre, LegajoMedico.MatriculaProvincial, LegajoMedico.Documento, Recertificados.EPECIALIDAD, 
			 Recertificados.FECHAINICIO, DATE_FORMAT(Recertificados.FECHAVENC, '%d/%m/%Y') AS fecha, Recertificados.Vencida FROM LegajoMedico LEFT OUTER JOIN
			 Recertificados ON LegajoMedico.IDNroInscripcion = Recertificados.IDNroInscripcion where Documento='".$variable."'", $Conn); 
			if (mysql_num_rows($result26)){ 
			  echo "Estado Matricula de Especialista:  "; 
			   while ($row = @mysql_fetch_array($result26)) { 
			echo  '<tr border=0  cellpadding=1 cellspacing=1 bordercolor=#CCCCCC bgcolor=#F3F3EF>
			       <td width=300 >'.$row["Vencida"].'</td> 
				   <td width=300 >'.'Vencida - Fecha vencimiento:  '.'</td> 
			       <td width=300 >'.$row["fecha"].'</td> 

			    </tr>';
			  }
			  echo "</table> \n"; 
			}
			else
			  echo "&iexcl; No se ha encontrado ning&uacute;n registro !";
			?>
		</div>
</div>

    
<div id="containerID1"><!----inicio Container--->

	<!--Horizontal Tab-->
	<div id="parentHorizontalTab">
		<ul class="resp-tabs-list hor_1">
			<li>Liquidaciones Individuales</li>
			<li>Facturación</li>
			<li>Descuentos</li>
            <li>Resumenes</li>
			<li>Valor consulta por Obra Social</li>
			<li>Nomenclador Osep</li>						
			<li>Nomenclador por Obra Social</li>			
			<li>Convenio vigente OSEP</li>			
			<li>Reservas Dptos - Salón - Club</li>			
		</ul>

		<div class="resp-tabs-container hor_1">
			<div>
                <div> <!----Inicio- Liquidaciones-->
					 	<!-- <h6 class="text-thin" align="left"><i class="icon-list text-white"></i> Consulta Liquidaciones Individuales <span class="tooltip-container"><span class="tooltip-content tooltip-top">Para visualizar su recibo de honorario, debe seleccionar año, mes y nro . de liquidacion a consultar luego haga clic en el boton cunsultar.</span>ver ayuda!</span> </h6>-->
					 	 <!--<h6 class="text-thin" align="left"><i class="icon-check_circle"></i> Liquidaciones Individuales  </h6>-->
					 	<h1 style="font-size:14px">Atención en Abril/2018 se realizó una sola liquidación correspondiente a: (OSEP Enero/2018 Primer Nivel y OSEP Diciembre/2017 Segundo Nivel)</h1>
						<h1 style="font-size:18px"><span><b>Esto está reflejado en Período Liquidado: Año: 2018   Mes: 04    Nro Liq.: 2 </b></span></h1>
		                <form action="listar.php" method="get" name="form10" target="_blank" >
						<div class="form-group">
					    <div align="left">Seleccione  A&ntilde;o:</div>
						<select name="selectAnno" id="selectAnno" title="Año">
						<option>2019</option>
						<option>2018</option>	
						<option>2017</option>	
						<option>2016</option>
						<option>2015</option>
						<option>2014</option>
						<option>2013</option>
						<option>2012</option>
						<option>2011</option>
						<option>2010</option>
						<option>2009</option>
						<option>2008</option>
						<option>2007</option>
						<option>2006</option>
						</select>
						</div>
						<div class="form-group">
						<div align="left" >Seleccione  Mes: </div>
							<select name="selectMes" id="selectMes"  title="Mes">							
							  <option>01</option>
							  <option>02</option>
							  <option>03</option>
							  <option>04</option>
							  <option>05</option>
							  <option>06</option>
							  <option>07</option>
							  <option>08</option>
							  <option>09</option>
							  <option>10</option>
							  <option>11</option>
							  <option>12</option>
							</select>
						</div>
						<div class="form-group">						
						<div align="left" >Seleccione Nro Liq.: </div>
						  <select name="selectNroLiq" id="selectNroLiq">
							<option>1</option>
							<option>2</option>
							<option>3</option>
							<option>4</option>
							<option>5</option>
						  </select> 
						</div>

					<div class="form-group">
						<button class="button" style="vertical-align:left"><span>Consultar</span></button>
					</div>					  
					</form>
                </div> <!----Fin Liquidaciones--->				
			<p></p>
			</div>
			
			<div><!-- inicio vertical Tabs-->
				<p>
					<!--vertical Tabs-->
					<div id="ChildVerticalTab_1">
						<ul class="resp-tabs-list ver_1">
							<li>Facturación Ambulatorio</li>
							<li>Facturación Mensual por Obra Social</li>
							<li>Facturación Mensual, Detalle por Obra Social y Práctica</li>
							<li>Facturación por Subcódigo/Socio</li>
							<li>Facturado/Liquidado por Subcódigo</li>
						</ul>
						<div class="resp-tabs-container ver_1">
									<div>
										<h1 style="font-size:14px"><span><b>Facturación Mensual - Fecha de Liquidación</b></span></h1>
										<form  action="FacturacionMedicosLiquidadas.php" method="get" name="form10" target="_blank" id="form10">
										<div class="form-group">						
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoFac" id="select8" title="Año">
										  <option>2019</option>
										  <option>2018</option>	
										  <option>2017</option>	
										  <option>2016</option>
										  <option>2015</option>
										  <option>2014</option>
										  <option>2013</option>
										  <option>2012</option>
										  <option>2011</option>
										  <option>2010</option>
										  <option>2009</option>
										  <option>2008</option>
										  <option>2007</option>
										  <option>2006</option>
										</select>

										</div>
										<div class="form-group">						
										Seleccione Mes:
										<br>
										<select name="selectMesFac" id="select9" title="Mes">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>

										</div>
										<div class="form-group">
										<button class="button" style="vertical-align:left"><span>Consultar</span></button>
										</div>
										</form>																
									</div>
							<div>
										<h1 style="font-size:14px"><span><b>Facturación Mensual por Obra Social</b></span></h1>
										<form  action="FacturacionMedicosLiquidadasporOS.php" method="get" name="form10" target="_blank" id="form10">
										<div class="form-group">
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoFac" id="select3" title="Año">
										<option>2019</option>
										<option>2018</option>	
										<option>2017</option>	
										<option>2016</option>
										<option>2015</option>
										<option>2014</option>
										<option>2013</option>
										<option>2012</option>
										<option>2011</option>
										<option>2010</option>
										<option>2009</option>
										<option>2008</option>
										<option>2007</option>
										<option>2006</option>
										</select>

										</div>
										<div class="form-group">
										Seleccione Obra Social:
										<br>
										<select name="selectOS" id="selectOS" title="Obra Social">
										<?php
										$result = mysql_query('SELECT IDObraSocial, Sigla FROM ObrasSociales Order by IDObraSocial', $Conn);
										while ($row = @mysql_fetch_array($result)) { 
										printf("<option>%s</option>",$row["IDObraSocial"]."  -  ".substr($row["Sigla"],0,40));
										}
										?>
										</select>
										</div>
										<div class="form-group">
										<button class="button" style="vertical-align:middle"><span>Consultar</span></button>
										</div>
										</form>                  								
							</div>
							
							<div>
									<h1 style="font-size:14px"><span><b>Facturación Mensual, Detalle por Obra Social y Práctica</b></span></h1>
									<form  action="FacturacionMedicos.php" method="get" name="form1" target="_blank">
									<div class="form-group">
									Seleccione A&ntilde;o:
									<br>
									<select name="selectAnoFac" id="select3" title="Año">
									<option>2019</option>
									<option>2018</option>	
									<option>2017</option>	
									<option>2016</option>
									<option>2015</option>
									<option>2014</option>
									<option>2013</option>
									<option>2012</option>
									<option>2011</option>
									<option>2010</option>
									<option>2009</option>
									<option>2008</option>
									<option>2007</option>
									<option>2006</option>
									</select>
									</div>
									<div class="form-group">						
									Seleccione Mes:
									<br>
									<select name="selectMesFac" id="select" title="Mes">
									<option>01</option>
									<option>02</option>
									<option>03</option>
									<option>04</option>
									<option>05</option>
									<option>06</option>
									<option>07</option>
									<option>08</option>
									<option>09</option>
									<option>10</option>
									<option>11</option>
									<option>12</option>
									</select>
									</div>
									<div class="form-group">						
									<button class="button" style="vertical-align:middle"><span>Consultar</span></button>
									</div>
									</form>								
							</div>

<div>
									<h1 style="font-size:14px"><span><b>Facturación Mensual, Detalle por Obra Social y Práctica</b></span></h1>
									<form action="FacturacionSubCodigosSocio.php" method="get" name="form6" target="_blank">
									<div class="form-group">
									Seleccione A&ntilde;o:
									<br>
									<select name="selectAnoSubCodigo" id="select11" title="Año">
									  <option>2019</option>
									  <option>2018</option>	
									  <option>2017</option>
									  <option>2016</option>
									  <option>2015</option>
									  <option>2014</option>
									  <option>2013</option>
									  <option>2012</option>
									  <option>2011</option>
									  <option>2010</option>
									  <option>2009</option>
									  <option>2008</option>
									  <option>2007</option>
									  <option>2006</option>
									</select>
									</div>
									<div class="form-group">						
									Seleccione Mes:
									<br>
									<select name="selectMesSubCodgigo" id="select12">
									<option selected>01</option>
									<option>02</option>
									<option>03</option>
									<option>04</option>
									<option>05</option>
									<option>06</option>
									<option>07</option>
									<option>08</option>
									<option>09</option>
									<option>10</option>
									<option>11</option>
									<option>12</option>
									</select>
									</div>
									<div class="form-group">
									<button class="button" style="vertical-align:middle"><span>Consultar</span></button>
									</div>
									</form>								
							</div>

							<div>							
									<h1 style="font-size:14px"><span><b>Facturado/Liquidado por Subcódigo</b></span></h1>
									<form action="FacturacionMedicosAnaAna.php" method="get" name="form5" target="_blank">
									<div class="form-group">
									Seleccione A&ntilde;o:
									<br>
									<select name="selectAnoFacAnaAna" id="select5">
									  <option>2019</option>
									  <option>2018</option>	
									  <option>2017</option>
									  <option>2016</option>
									  <option>2015</option>
									  <option>2014</option>
									  <option>2013</option>
									  <option>2012</option>
									  <option>2011</option>
									  <option>2010</option>
									  <option>2009</option>
									  <option>2008</option>
									  <option>2007</option>
									  <option>2006</option>
									</select>
									</div>
									<div class="form-group">						
									Seleccione Mes:
									<br>
									<select name="selectMesAnaAna" id="select6">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
									</select>
								    </div>
									<div class="form-group">						
									Seleccione Socio:
									<br>
									<select name="selectNroSocio" id="selectNroSocio">
									<?
									$result5 = mysql_query("SELECT distinct IDNroInscripcion FROM CodigosAna WHERE IDNroInscripcionAA ='".$varnrosocio."'", $Conn); 
									while ($row = @mysql_fetch_array($result5)) { 
											$varnrosocio1=$row["IDNroInscripcion"]; 
									printf("<option>%s</option>",$row["IDNroInscripcion"]);
									}
									?>
									</select>
									</div>
									<div class="form-group">						
									Seleccione SubCodigo:
									<br>
									<select name="selectSubCodigo" id="selectSubCodigo">
									<?
									$result6 = mysql_query("SELECT  distinct codigoAnaAnaEfector FROM CodigosAna WHERE codigoAnaAnaEfector > 99 AND IDNroInscripcionAA ='".$varnrosocio."' ORDER BY codigoAnaAnaEfector", $Conn); 
									while ($row = @mysql_fetch_array($result6)) { 
									printf("<option>%s</option>",$row["codigoAnaAnaEfector"]);
									}
									?>
									</select>
								    </div>
									<div class="form-group">						
										<button class="button" style="vertical-align:middle"><span>Consultar</span></button>
									</div>
									</form>

							</div>							
							
						</div>
					</div>
				</p>
				<br>
				<br>
				<p>__________</p>
				
			</div><!--fin vertical Tabs-->
	
			
			<div>

                        <!--vertical Tabs-->
                        <div id="ChildVerticalTab_2">
                            <ul class="resp-tabs-list ver_1">
                                <li>Ingresos Brutos</li>
								<li>Ganancias</li>
                            </ul>
                            <div class="resp-tabs-container ver_1">
									<div>
										<h1 style="font-size:14px"><span><b>Ingresos Brutos descontados por liquidación</b></span></h1>
										<form action="IngresosBrutos.php" method="get" name="form3" target="_blank">
										<div class="form-group">
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoIB" id="selectAnoIB">
										<option>2019</option>
										<option>2018</option>	
										<option>2017</option>
										<option>2016</option>
										<option>2015</option>
										<option>2014</option>
										<option>2013</option>
										<option>2012</option>
										<option>2011</option>
										<option>2010</option>
										<option>2009</option>
										<option>2008</option>
										<option>2007</option>
										<option>2006</option>
										</select>
										</div>
										<div class="form-group">						
										Seleccione Desde Mes:
										<br>										
										<select name="selectMesDesdeIB" id="selectMesDesdeIB">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>
										</div>
										<div class="form-group">						
										Seleccione Hasta Mes:
										<br>																				
										<select name="selectMesHastaIB" id="selectMesHastaIB">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>
										</div>
										<div class="form-group">						
										<button class="button" style="vertical-align:left"><span>Consultar</span></button>
										</div>
										</form>
					                    
					                </div>
									
									<div>
										<h1 style="font-size:14px"><span><b>Ganancias descontadas por liquidación</b></span></h1>	
										<form action="Ganancias.php" method="get" name="form4" target="_blank">
										<div class="form-group">
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoGana" id="selectAnoGana">
										<option>2019</option>
										<option>2018</option>	
										<option>2017</option>
										<option>2016</option>
										<option>2015</option>
										<option>2014</option>
										<option>2013</option>
										<option>2012</option>
										<option>2011</option>
										<option>2010</option>
										<option>2009</option>
										<option>2008</option>
										<option>2007</option>
										<option>2006</option>
										</select>
										</div>
										<div class="form-group">						
										Seleccione Desde Mes:
										<br>										
										<select name="selectMesDesdeGana" id="selectMesDesdeGana">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select> 
										</div>
										<div class="form-group">						
										Seleccione Hasta Mes:
										<br>
										<select name="selectMesHastaGana" id="selectMesHastaGana">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>
										</div>
										<div class="form-group">						
										<button class="button" style="vertical-align:left"><span>Consultar</span></button>
										</div>
										</form>

					                </div>
							</div>
						</div>	
                    <br>
                    <br>
				<p>__________</p>
			</div>
			
			<div>
                        <!--vertical Tabs-->
                        <div id="ChildVerticalTab_3">
                            <ul class="resp-tabs-list ver_1">
                                <li>Resumen Honorarios Médico Anuales</li>
								<li>Resumen Honorarios Médico Anuales con Descuentos Fijos</li>

                            </ul>
                            <div class="resp-tabs-container ver_1">
									<div>
										<h1 style="font-size:14px"><span><b>Resumen Honorarios Médico Anuales</b></span></h1>
										<form action="ResumenHonoAnual.php" method="get" name="form4" target="_blank">
										<div class="form-group">
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoHonoAnual" id="select2">
										<option>2019</option>
										<option>2018</option>	
										<option>2017</option>
										<option>2016</option>
										<option>2015</option>
										<option>2014</option>
										<option>2013</option>
										<option>2012</option>
										<option>2011</option>
										<option>2010</option>
										<option>2009</option>
										<option>2008</option>
										<option>2007</option>
										<option>2006</option>
										</select>
										</div>
										<div class="form-group">						
										Seleccione Desde Mes:
										<br>										
										<select name="selectMesDesdeHAnual" id="select4">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>
										</div>
										<div class="form-group">						
										Seleccione Hasta Mes:
										<br>
										<select name="selectMesHastaHAnual" id="select7">
										<option>01</option>
										<option>02</option>
										<option>03</option>
										<option>04</option>
										<option>05</option>
										<option>06</option>
										<option>07</option>
										<option>08</option>
										<option>09</option>
										<option>10</option>
										<option>11</option>
										<option>12</option>
										</select>
										</div>
										<div class="form-group">
										<button class="button" style="vertical-align:left"><span>Consultar</span></button>
										</div>
										</form>

					                </div>
									
									<div>
										<h1 style="font-size:14px"><span><b>Resumen Honorarios Médico Anuales con Descuentos Fijos</b></span></h1>
										<form action="ResumenHonoAnualFijos.php" method="get" name="form4" target="_blank">
										<div class="form-group">
										Seleccione A&ntilde;o:
										<br>
										<select name="selectAnoHonoAnual" id="select2">
										<option>2019</option>
										<option>2018</option>	
										<option>2017</option>
										<option>2016</option>
										<option>2015</option>
										<option>2014</option>
										<option>2013</option>
										<option>2012</option>
										<option>2011</option>
										<option>2010</option>
										<option>2009</option>
										<option>2008</option>
										<option>2007</option>
										<option>2006</option>
										</select>
										</div>
										<div class="form-group">
										<button class="button" style="vertical-align:left"><span>Consultar</span></button>
										</div>
										</form>

					                </div>
							</div>
						</div>	
					
				<br>
				<br>
				<p>________</p>
			</div>

			<div>
						<!--Inicio Tabla paginada-->
						<div class="table-responsive">
							<table id="tabla" class="display" cellspacing="1" width="100%">
								<thead>
					              <tr>
					                <th width="50">Nro O.S.:</th>			  
					                <th width="300">Sigla</th>
					                <th width="100">Código</th>				
					                <th width="300">Descripción</th>								
					                <th width="80">Valor</th>
					              </tr>
								</thead>
								 <tbody>
									<?php

									$result = mysql_query("SELECT nomencladorweb.IDObraSocial, obrassocialesweb.Sigla, nomencladorweb.NomCodigo, nomencladorweb.NomDescripcion, nomencladorweb.pesos FROM nomencladorweb INNER JOIN obrassocialesweb ON nomencladorweb.IDObraSocial = obrassocialesweb.IDObraSocial WHERE nomencladorweb.NomDescripcion like 'consul%' Order by nomencladorweb.IDObraSocial", $Conncmc);
									//$result = mysql_query('SELECT nomencladorweb.IDObraSocial, obrassocialesweb.Sigla, nomencladorweb.NomCodigo, nomencladorweb.NomDescripcion, nomencladorweb.pesos FROM nomencladorweb INNER JOIN obrassocialesweb ON nomencladorweb.IDObraSocial = obrassocialesweb.IDObraSocial WHERE nomencladorweb.NomCodigo='42010100' ORDER BY nomencladorweb.IDObraSocial', $Conncmc); 	
									
									while ($row = @mysql_fetch_array($result)) { 
					//				printf("<option>%s</option>",$row["IDObraSocial"]."  -  ".substr($row["Sigla"],0,40));
									
								echo  '<tr>
									<td><strong>'.$row["IDObraSocial"].'</strong></td> 
									<td><strong>'.$row["Sigla"].'</strong></td> 
									<td><strong>'.$row["NomCodigo"].'</strong></td> 								
									<td><strong>'.$row["NomDescripcion"].'</strong></td> 
									<td><strong>'.$row["pesos"].'</strong></td> 
									</tr>';
									}
									?>		
								</tbody>
					        </table>
						</div>				
				<br>
				<br>
				<p></p>
			</div>

			<div>
					 <!--Inicio Tabla paginada-->
					  <div class="table-responsive">
			          <table id="tabla1" class="display" cellspacing="0" width="100%">
				  
					  <thead>
			              <tr>
			                <th width="200">Práctica</th>			  
			                <th width="1200">Nombre Práctica</th>
			                <!--<th width="215">UH</th>				
							<th width="215">UG</th>-->								
			                <th width="300">Importe</th>
			              </tr>
						 </thead>
						  <tbody>
							<?php
							$zcodigoos=327;
							//$result = mysql_query('SELECT IDObraSocial, Sigla, UltimoPago, FechaUltimoPago FROM obrassociales WHERE Estado="Habilitada" and UltimoPago<>"" order by Sigla', $Conn);
							//$result = mysql_query('SELECT IDObraSocial, Sigla, RazonSocial, CUIT, Estado, IDNomenclador FROM obrassocialesweb Order by IDObraSocial', $Conncmc);
							$result = mysql_query("SELECT NomCodigo, NomDescripcion, GalenoEsp, UG, Pesos FROM nomencladorweb WHERE IDNomenclador='".$zcodigoos."' order by NomCodigo", $Conncmc);
							while ($row = @mysql_fetch_array($result)) { 
			//				printf("<option>%s</option>",$row["IDObraSocial"]."  -  ".substr($row["Sigla"],0,40));

							//<td><strong>'.$row["GalenoEsp"].'</strong></td> 								
							//<td><strong>'.$row["UG"].'</strong></td> 
							
						echo  '<tr>
							<td><strong>'.$row["NomCodigo"].'</strong></td> 
							<td><strong>'.$row["NomDescripcion"].'</strong></td> 
							<td><strong>'.$row["Pesos"].'</strong></td> 
							</tr>';
							}
							?>		
						  </tbody>
			            </table>
						</div>			
				<br>
				<br>
				<p></p>
			</div>			
			
			<div>
							<!--Inicio Tabla paginada-->
							<div class="table-responsive">
							<table id="tabla2" class="display" cellspacing="1" width="100%">
								<thead>
								  <tr>
									<th width="100">Nro O.S.:</th>			  
									<th width="513">Sigla</th>
									<th width="513">Razón Social</th>				
									<th width="200">CUIT</th>								
									<th width="200">ESTADO</th>
									<th width="300">Aranceles</th>
								  </tr>
								</thead>
								  <tbody>
									<?php
									//$result = mysql_query('SELECT IDObraSocial, Sigla, UltimoPago, FechaUltimoPago FROM obrassociales WHERE Estado="Habilitada" and UltimoPago<>"" order by Sigla', $Conn);
									$result = mysql_query('SELECT IDObraSocial, Sigla, RazonSocial, CUIT, Estado, IDNomenclador FROM obrassocialesweb WHERE IDObraSocial<=999 Order by IDObraSocial', $Conncmc);
									while ($row = @mysql_fetch_array($result)) { 
							//				printf("<option>%s</option>",$row["IDObraSocial"]."  -  ".substr($row["Sigla"],0,40));
								//<td><strong>'.utf8_encode($row["NOMBRE"]).'</strong></td>	
								echo  '<tr>
									<td><strong>'.$row["IDObraSocial"].'</strong></td> 
									<td><strong>'.$row["Sigla"].'</strong></td> 
									<td><strong>'.$row["RazonSocial"].'</strong></td> 								
									<td><strong>'.$row["CUIT"].'</strong></td> 
									<td><strong>'.$row["Estado"].'</strong></td> 
									<td><strong><span class="text-primary"><i class="icon-sli-magnifier"></i></span><a target=_blank  href=ListaNomencladorOS.php?zcodigoos='.$row["IDNomenclador"].''.$row["Sigla"].' >'.' Ver Nomenclador'.'</a></strong></td>
									</tr>';
									}
									?>		
								  </tbody>
							</table>
							</div>				
				<br>
				<br>
				<p></p>
			</div>						
		
			<div> <!--Convenio OSEP -->
				<div class="jumbotron">
				  <div class="container"  style="background-color: #fcf9fa;opacity:0.8;">
					<div class="media-left">
					    <img src="img/img-04.jpg" class="rounded">
					</div>				  
				    <h1><span class="border-bottom shadow">Convenio con la Obra Social de los Empleados Públicos Públicos - OSEP- Firmado el año 2016</span></h1>
					<div class="video">
						<iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/ConvenioOsep2016.pdf&embedded=true" style="height:100%;" frameborder="0"> </iframe>
					</div>							              	
				  </div>
				</div>											
				<br>
				<br>
				<p></p>
			</div>									
			
			<div> <!--ReservasDptos -->
				    <h1><span class="border-bottom shadow">Reservas Departamentos</span></h1>
						<h1 style="font-size:14px"><span><b>Seleccione un Departamentos</b></span></h1>
						<form action="/ca/reservadptos.php" method="get" name="form4" target="_blank">
						<div class="form-group">
						<select name="codigodpto" id="select2">
						<option>1 - DPTO. CORDOBA - CHACABUCO</option>
						<option>2 - DPTO. CORDOBA - AYACUCHO</option>	
						<option>3 - DPTO. CORDOBA - ROUNDEAU</option>
						<option>4 - DPTO. BUENOS AIRES - TUCUMAN</option>						
						<option>5 - DPTO. BUENOS AIRES - URIBURU</option>						
						<option>6 - DPTO. CATAMARCA - MAIPU</option>												
						<option>7 - CABAÑA 1 CLUB MEDICO</option>																		
						<option>8 - CABAÑA 2 CLUB MEDICO</option>																		
						<option>9 - DPTO. BUENOS AIRES - CARLOS CALVO</option>
						<option>13 - SALON SEDE</option>						
						<option>14 - SALON CLUB MEDICO</option>	
						<option>25 - CABAÑA 3 CLUB MEDICO</option>							
						</select>
						</div>
						<div class="form-group">
						<button class="button" style="vertical-align:left">Consultar Disponibilidad</button>
						</div>
						</form>					
				<br>
				<br>
				<p></p>
			</div>												
			
		</div>
	</div><!--Fin Horizontal Tab-->
	<div id="nested-tabInfo">
		Ficha Seleccionada: <span class="tabName"></span>
	</div>
	<br/>
	<br/>
	<br/>
	
</div><!----Fin Container--->
		
<hr class="break break-small background-primary">
 <div class="background-primary padding text-center">
	<a href="https://www.facebook.com/cirmedcat" target="_blank"><i class="icon-facebook_circle icon2x text-white"></i></a> 
	<a href=""><i class="icon-twitter_circle icon2x text-white"></i></a>
	<a href=""><i class="icon-google_plus_circle icon2x text-white"></i></a>
	<a href=""><i class="icon-instagram_circle icon2x text-white"></i></a>                                                                        
 </div>	  
    
<!--FOOTER -->
<footer>
   <!-- Main Footer -->
  <hr class="break margin-top-bottom-0" style="border-color: rgba(0, 38, 51, 0.80);">
  <!-- Bottom Footer -->
 <section class="padding background-dark">
	<div class="line">
	  <div class="s-12 l-6">
		<p class="text-size-12">Copyright 2016, Circulo Médico de Catamarca</p>
		<p class="text-size-12">Todas las imágenes pertenecen a Circulo Médico de Catamaraca. No utilice las imágenes en su sitio web.</p>
	  </div>
	  <div class="s-12 l-6">
		<a class="right text-size-12" href="http://www.cirmedcat.org.ar" title="Circulo Médico de Catamarca">Diseñado y Desarrollado<br> por Lic. Dardo O. Reinoso - Dpto Computos C.M.C.</a>
	  </div>
	</div>
	<!-- Para icono r arriba -->
	<a href="#"><i class="go-top hidden-phone hidden-tablet  icon-double-angle-up"></i></a>
  </section>
</footer>

	
<!--Plug-in Initialisation-->
<script type="text/javascript">
    $(document).ready(function() {
        //Horizontal Tab
        $('#parentHorizontalTab').easyResponsiveTabs({
            type: 'default', //Types: default, vertical, accordion
            width: 'auto', //auto or any width like 600px
            fit: true, // 100% fit in a container
            tabidentify: 'hor_1', // The tab groups identifier
            activate: function(event) { // Callback function if tab is switched
                var $tab = $(this);
                var $info = $('#nested-tabInfo');
                var $name = $('span', $info);
                $name.text($tab.text());
                $info.show();
            }
        });

        // Child Tab
        $('#ChildVerticalTab_1').easyResponsiveTabs({
            type: 'vertical',
            width: 'auto',
            fit: true,
            tabidentify: 'ver_1', // The tab groups identifier
            activetab_bg: '#fff', // background color for active tabs in this group
            inactive_bg: '#F5F5F5', // background color for inactive tabs in this group
            active_border_color: '#c1c1c1', // border color for active tabs heads in this group
            active_content_border_color: '#5AB1D0' // border color for active tabs contect in this group so that it matches the tab head border
        });

        $('#ChildVerticalTab_2').easyResponsiveTabs({
            type: 'vertical',
            width: 'auto',
            fit: true,
            tabidentify: 'ver_1', // The tab groups identifier
            activetab_bg: '#fff', // background color for active tabs in this group
            inactive_bg: '#F5F5F5', // background color for inactive tabs in this group
            active_border_color: '#c1c1c1', // border color for active tabs heads in this group
            active_content_border_color: '#5AB1D0' // border color for active tabs contect in this group so that it matches the tab head border
        });

        $('#ChildVerticalTab_3').easyResponsiveTabs({
            type: 'vertical',
            width: 'auto',
            fit: true,
            tabidentify: 'ver_1', // The tab groups identifier
            activetab_bg: '#fff', // background color for active tabs in this group
            inactive_bg: '#F5F5F5', // background color for inactive tabs in this group
            active_border_color: '#c1c1c1', // border color for active tabs heads in this group
            active_content_border_color: '#5AB1D0' // border color for active tabs contect in this group so that it matches the tab head border
        });		

        //Vertical Tab
        $('#parentVerticalTab').easyResponsiveTabs({
            type: 'vertical', //Types: default, vertical, accordion
            width: 'auto', //auto or any width like 600px
            fit: true, // 100% fit in a container
            closed: 'accordion', // Start closed if in accordion view
            tabidentify: 'hor_1', // The tab groups identifier
            activate: function(event) { // Callback function if tab is switched
                var $tab = $(this);
                var $info = $('#nested-tabInfo2');
                var $name = $('span', $info);
                $name.text($tab.text());
                $info.show();
            }
        });
    });
</script>
	
<!-- Para icono r arriba 	
<script src="js/jquery.js"></script>					
<script src="js/bootstrap.min.js"></script>	
<script src="js/superfish.js"></script>
<script type="text/javascript" src="js/scripts.js"></script>
<!-- Fin -->	
	
    <script type="text/javascript" src="js/responsee.js"></script>
    <script type="text/javascript" src="js/jquery.countTo.js"></script>
    <script type="text/javascript" src="js/parallax.min.js"></script> 
    <script type="text/javascript" src="js/lightcase.js"></script>
    <script type="text/javascript" src="js/jquery.events.touch.js"></script>
    <script type="text/javascript" src="owl-carousel/owl.carousel.js"></script>
    <script type="text/javascript" src="js/typed.min.js"></script> 
    <script type="text/javascript" src="js/template-scripts.js"></script>


</body>
</html>