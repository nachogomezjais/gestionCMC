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
 
	<!--tabla paginada-->
	<link rel="stylesheet" href="http://cdn.datatables.net/1.10.2/css/jquery.dataTables.css">
	<!--<script src="http://code.jquery.com/jquery-2.1.1.min.js"></script>-->
	<script type="text/javascript" src="http://cdn.datatables.net/1.10.2/js/jquery.dataTables.min.js"></script>
	<script src="jstabla/table.js"></script>	
	<script src="jstabla/dataTables.jqueryui.min.js"></script>	
	
		<!--Easy Responsive Tabs to Accordion-->
    <meta charset='utf-8'>
    <meta http-equiv="X-UA-Compatible" content="chrome=1">
    <link rel="stylesheet" type="text/css" href="css/easy-responsive-tabs.css " />
    <!--<script src="js/jquery-1.9.1.min.js"></script>-->
    <script src="js/easyResponsiveTabs.js"></script>

<?php
include("Connections\Conn.php");
mysql_select_db ("wi550602_cmc", $Conn) OR die ("No se puede conectar");
session_start();
session_register("$varnrosoc"); // registrar $variable en session.
$varnrosocio=$variable; // El valor de la $variable se puede dar


?>   	
  </head>
  
  <!--
  You can change the color scheme of the page. Just change the class of the <body> tag. 
  You can use this class: "primary-color-white", "primary-color-yellow", "primary-color-red", "primary-color-orange", "primary-color-pink", "primary-color-blue", "primary-color-aqua", "primary-color-green", "primary-color-dark" 
  -->
  
  <!--
  Each element is able to have its own background or text color. Just change the class of the element.  
  You can use this class: 
  "background-white", "background-yellow", "background-red", "background-orange", "background-pink", "background-blue", "background-aqua", "background-green", "background-primary" 
  "text-white", "text-yellow", "text-red", "text-orange", "text-pink", "text-blue", "text-aqua", "text-green", "text-primary"
  -->
  
  <!-- 
  If you want animated elements after scroll, add class "animated" or "animated slow" (for slower animation) to the elements.
  -->
  <body class="size-1140 primary-color-aqua">
  
    <!-- HEADER -->
    <header role="banner">    
      <!-- Top Bar -->
      <div class="top-bar background-white">
        <div class="line">
          <div class="s-12 m-6 l-6">
            <div class="top-bar-contact">
              <p class="text-size-12">Contacto: Hipolito Yrigoyen 1233 - (0383)-4431747-4434907 Tel. Fax (0383)-4430481 | <a class="text-orange-hover" href="mailto:info@cirmedcat.org.ar">info@cirmedcat.org.ar</a></p>
            </div>
          </div>
          <div class="s-12 m-6 l-6">
            <div class="right">
              <ul class="top-bar-social right">
                <li><a href="https://www.facebook.com/cirmedcat" target="_blank"><i class="icon-facebook_circle text-orange-hover"></i></a></li>
                <li><a href="#"><i class="icon-twitter_circle text-orange-hover"></i></a> </li>
                <li><a href="#"><i class="icon-google_plus_circle text-orange-hover"></i></a></li>
                <li><a href="#"><i class="logo"><img src="img/banderaar2.png"></i></a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Top Navigation -->
      <!--<nav class="background-white background-primary-hightlight ">-->
	  <nav class="background-white background-primary-hightlight sticky">
	  <div class="s-12 l-five">
			<!--<a href="loginintranet.php" class="logo"><img src="img/logo.png" alt="" ></a>-->
            <a href="index.html" class="logo"><img src="img/logoBase.png" alt=""></a>			
  	  </div>	
            <div class="top-nav s-12 l-10">
            <p class="nav-text"></p>
            <ul class="right chevron">
              <li>
			    <a>Clave Ingreso</a>
				<ul>
                  <li><a href="cambioclaveintranet.php">Cambiar clave Ingreso</a></li>
                </ul>								  				
				</li>
              <li><a href="loginintranet.php">Cerrar Sesión</a></li>
            </ul>
          </div>
      </nav>
    </header>
    
    <!-- MAIN -->
    <main role="main">
      <!-- Content -->
      <article>
<br>
<div class="background-primary padding text-left">
 <div align="left"><img src="img/autoridades/usuarioweb.png" alt="" class="th"></div>
<div class="line">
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
<div class="line">
</div>
</div>
</div>
		
		
  </article>

			
	<div align="Center">
       <div class="section background-white"> 
          <div class="line">
            <div class="margin">
		<!--<div align="Center">
			<a class="button rounded-full-btn submit-btn margin-bottom" href="NormasObrasSociales.pdf" target="_blank"><i class="icon-printer"></i> Imprimir Normas</a>	
		</div>-->
<!--Curpo------->	


<!--Horizontal Tab-->
<div id="parentHorizontalTab">
	<ul class="resp-tabs-list hor_1">
		<li><h4 class="text-uppercase text-strong"><span class="text-primary"><i class="icon-sli-layers"></i></span> ACTUALIZACION DE PAGOS O.S.</h4></li>
	</ul>
	<div class="resp-tabs-container hor_1">
		<!--Inicio pagos OS-->	
		<div>
			<br>
			<div>
				<div class="line">
					<div class="margin">
            <p align="left" class="text-strong text-dark">Pago Obras Sociales Actualizado al: <script type="text/javascript">
																		var date = new Date();
																		var d  = date.getDate();
																		var day = (d < 10) ? '0' + d : d;
																		var m = date.getMonth() + 1;
																		var month = (m < 10) ? '0' + m : m;
																		var yy = date.getYear();
																		var year = (yy < 1000) ? yy + 1900 : yy;
																		document.write(day + "/" + month + "/" + year);
																		</script></p>
			<br>	
		 <!--Inicio Tabla paginada-->
      <table id="tabla" class="display" cellspacing="0" width="100%">
		  <thead>
              <tr>
			    <th width="150" bgcolor="#414141">NRO O.S.</th>
                <th width="513" bgcolor="#414141">OBRA SOCIAL</th>
                <th width="300" bgcolor="#414141">ULTIMO PAGO</th>
                <th width="200" bgcolor="#414141">FECHA</th>
                <th width="215" bgcolor="#414141">ESTADO</th>								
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
			 </div>			
			<br>
			<p>_____</p>
		</div>
		
	</div>
		
</div>		
<!--Fin Horizontal Tab-->		
      <div id="nested-tabInfo">
            Ficha Seleccionada: <span class="tabName"></span>
        </div>
          </div>
        </div>
<!--Fin Curpo------->				
      </div>
  </div>
	  </div>
	  </div>
          
      <div class="background-primary padding text-center">
        <a href="https://www.facebook.com/cirmedcat" target="_blank"><i class="icon-facebook_circle icon2x text-white"></i></a> 
        <a href=""><i class="icon-twitter_circle icon2x text-white"></i></a>
        <a href=""><i class="icon-google_plus_circle icon2x text-white"></i></a>
        <a href=""><i class="icon-instagram_circle icon2x text-white"></i></a>                                                                        
      </div>	  
    
    <!--FOOTER -->
    <footer>
      <!-- Main Footer -->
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
	
<!-- Para icono r arriba -->	
<!--<script src="js/jquery.js"></script>					
<script src="js/bootstrap.min.js"></script>	
<script src="js/superfish.js"></script>
<script type="text/javascript" src="js/scripts.js"></script>-->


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