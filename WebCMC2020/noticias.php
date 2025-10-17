<!DOCTYPE html>
<html lang="en">

<head>
    <?php
	    include('titulo.php');
	?>
<!-- Inicio Para Facebook -->    
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_ES/sdk.js#xfbml=1&version=v7.0" nonce="UBGj8ikU"></script>    
<!-- Fin Para Facebook -->    
</head>

<body onLoad="scrollStart();">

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
    <!-- Start Banner 
    ============================================= -->
<!--PARA MARQUESINA -->	
<style type="text/css">
.scrollWrapper   {
        width:auto;height:300px;
        overflow:hidden;
        border:2px solid #2c3e50;
        font-family:Arial;font-size:14px;
        color:tomato;
        -o-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        -moz-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        -webkit-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);			
        }
.scrollTitle {
        background-color:#8e44ad;
        color:#fff;
        padding:10px;
        font-weight:bold;
        text-align:center;
        }
        #scroll    {
            position:relative;
            width:auto;
            margin:1px;
            z-index: -1;
            padding:5px;
        }
        #scroll .title  {font-weight:bold;margin-top:20px;}
</style>

 <script type="text/javascript">
        // determina el numero de pixeles que se moveran las noticias para
        // cada iteracion en milisegundos de "speedjump"
        var scrollspeed=1;
        // determina la velocidad en milisgundos
        var speedjump=30;
        // segundos antes de empezar el movimiento
        var startdelay= 2;
        // posicion inicial superior en pixeles para cuando inicia
        var topspace=-10;
        // altura del marco donde se mostraran las noticias
        // Si se modifica la altura del contenedor de las noticas hay que
        // modificar tambien este valor
        //var frameheight=270;
		var frameheight=100;
        // variable temporal que variara su valor en función de si estan las
        // noticias en movimiento o paradas
        current=scrollspeed;
 
        /**
         * Inicio del scroll
         * Esta función es llamada en el body de la pagina.
         * Tiene que recibir el id del scroll
         */
        function scrollStart()
        {
            dataobj = document.getElementById("scroll");
            // cogemos la altura maxima de la capa de las noticias
            alturaNoticias = dataobj.offsetHeight;
            // posicionamos la capa del scroll en su posicion inicial
            dataobj.style.top = topspace + 'px';
 
            setTimeout("scrolling()", (startdelay * 1000));
        }
 
        /**
         * Funcion que realiza el movimiento
         */
        function scrolling() {
            // Restamos a la propiedad top de la capa el valor en pixeles
            // establecido en la variable "scrollspeed", para hacer el
            // movimiento hacia arriba.
            dataobj.style.top = parseInt(dataobj.style.top) - scrollspeed + 'px';
            // Si la capa ha sobrepasado la altura del area por donde se muestran
            // las noticias ("alturaNoticias")
            if (parseInt(dataobj.style.top) < alturaNoticias * (-1))
            {
                // Posicionamos la capa en la parte inferior del recuadro, para
                // que simule que vienen las noticias de la parte inferior
                dataobj.style.top = frameheight + 'px';
                setTimeout("scrolling()", 0);
            }else{
                setTimeout("scrolling()", speedjump);
            }
        }
  </script>	
<!--FIN  MARQUESINA -->

    <div class="banner-area">
        <div id="bootcarousel" class="carousel slide animate_text" data-ride="carousel">
            <!-- Wrapper for slides -->
            <div class="carousel-inner heading-uppercase text-dark">
                <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInLeft">Bienvenido a nuestro sitio web</h1>
                                            <p data-animation="animated slideInUp">
                                                Aqui encotrar&aacute todas las novedades sobre nuesta Instituci&oacuten, <br> como as&iacute tambi&eacuten todo lo relacionado a distintos temas y &aacutereas que administramos.
                                            </p>
											<!--<a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="index.htm#">Autoridades Circulo M&eacutedico Catamarca</a>-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-fixed" style="background-image: url(assets/img/banner/001.jpg);">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInDown">Sistema de Autogesti&oacuten</h1>
                                            <p data-animation="animated slideInUp">
                                                Sistema para el control de liquidaciones y facturaciones on online
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="http://autogestioncmcat.org.ar" target="_blank" title="Ingreso Autogestión">Ingrese aqu&iacute</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-fixed" style="background-image: url(assets/img/banner/006.jpg);">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInDown">CMC - online Consultorio M&eacutedico Online</h1>
                                            <p data-animation="animated slideInUp">
                                                La forma m&aacutes directa de comunicarse con nuestros profesionales
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="https://cmconline.myddoc.com/login/main" title="Accesos Directos Consultorio M&eacutedico Online" target="_blank">Ingrese aqu&iacute</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item bg-fixed" style="background-image: url(assets/img/banner/0058.jpg);">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <h1 data-animation="animated slideInDown">Beneficios para nuestros Socios</h1>
                                            <p data-animation="animated slideInUp">
                                            Beneficios con que cuentan nuestros Socios
                                            <br>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="beneficiossocioscmc.php">Ver Beneficios</a>                                                        

                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                

            </div>
            <!-- End Wrapper for slides -->
            <!-- Left and right controls -->
            <a class="left carousel-control" href="index.htm#bootcarousel" data-slide="prev">
                <i class="fa fa-angle-left"></i>
                <span class="sr-only">Previous</span>
            </a>
            <a class="right carousel-control" href="index.htm#bootcarousel" data-slide="next">
                <i class="fa fa-angle-right"></i>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
    <!-- End Banner -->
    <!-- Inicio Marquisina -->
    <div class="top-bar-area1 bg-dark one-line text-light">
	            <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" onclick="this.parentNode.parentNode.removeChild(this.parentNode);" class="close" data-dismiss="alert"><span aria-hidden="true">×</span><span class="sr-only">Close</span></button>
                    <strong><i class="fa fa-warning"></i> Noticias sobre Pagos/acreditaciones:</strong> 
                    <marquee  style="color:teal;" direction="up"  height="60px" scrollamount="4" scrolldelay="300" onMouseOver="stop()" onMouseOut="start()">
                    <!--<br><i class="fas fa-calendar-alt" style="color:#1e3799"></i> 26/05/2022: PAMI Cápita Abril/2022  PAMI Prestaciones Febrero/Marzo 2022 - Centro de Salud Fiambala Termal – II NIVEL – Noviembre/2021
                    <hr>                    
                    <br><i class="fas fa-calendar-alt" style="color:#1e3799"></i> 24/05/2022: PAMI Cápita Abril/2022  PAMI Prestaciones Febrero/Marzo 2022 - Centro de Salud Fiambala Termal – II NIVEL – Noviembre/2021
                    <hr>
                    <br><i class="fas fa-calendar-alt" style="color:#1e3799"></i> 23/05/2022: OSEP AMBULATORIO I Nivel 100% Febrero/2022 - Sanatorio Junin – Amb. – Rx/Eco Enero/2022 - Sanatorio Junin – Amb. – Tac Enero/2022 - Instituto Médico Privado – II Nivel - Enero/2022-->
                    <?php
	                    include('infoliq.php');
	                ?>
                    </marquee>
                </div>
    </div>
  <!-- Fin Marquisina -->

  <!-- Start About    
    ============================================= -->
    <div class="top-bar-area1 bg-dark one-line text-light">
        <div class="container">
            <div class="row">
                <div class="col-md-12 address-items">
                    <div class="info box">
                        <ul>
                        <li>
                                <div style="display: flex">
                                    <i class="fa fa-share fa-2x" style="color:tomato"></i>
                                <div style="margin-left: 10px"><h4>Ir a:</h4></div>
                                </div>

                            </li>

                            <li>
                                <a href="http://autogestioncmcat.org.ar" target="_blank" title="Ingreso Autogestión"><i class="fas fa-user-circle fa-3x"></i>Autogestión</a>
                            </li>

                            <li>
                                <a href="socios.php" title="Accesos Directos Atención al Socio"><i class="fas fa-user-circle fa-3x"></i>Socios</a>
                            </li>

                            <li>
                                <a href="http://web.osep.gob.ar:8080/OSEP_NUCLEO/servlet/uswbienvenido" title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck"><i class="fas fa-chevron-circle-down fa-3x"></i>Validación Online OSEP</a> 
                            </li>

                            <li>
                                <a href="http://18.190.101.122" target="_blank" title="Ingreso Sistema Control Validaciones OSEP" target="_blanck"><i class="fas fa-user-plus fa-3x"></i>S. Control Validaciones OSEP</a> 
                            </li>

                            <!--<li>
                                <a href="#ac1" title="Accesos Directos Ultimas Noticias"><i class="fas fa-user-circle fa-3x"></i>Noticias</a>
                            </li>-->

                            <!-- <li>
                                <a href="https://cmconline.myddoc.com/login/main" title="Accesos Directos Consultorio M&eacutedico Online" target="_blank"><i class="fas fa-users fa-3x"></i>Consultorio M&eacutedico Online</a>
                            </li> -->
                            <li>
                                <a href="contact.php" title="Contactos" ><i class="fas fa-user-circle fa-3x"></i>Contactos</a> 
                            </li>                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Blog
    ============================================= -->
    <div class="blog-area single full-blog right-sidebar full-blog default-padding">
        <div class="container">
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <div class="item">

                                <h3>Estimados Socios/as y P&uacuteblico en General</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 29 de Junio, 2020
                                </div>
								<blockquote>
                                <p>
									Comisi&oacuten Directiva del Circulo M&eacutedico de Catamarca, por medio de la presente, expresa su m&aacutes sincero agradecimiento por el gran trabajo realizado bajo el proyecto AYUDAR PARA AYUDAR de la Escuela T&eacutecnica EPET N 4 de la Ciudad de Andalgala de nuestra provincia.
									El mencionado proyecto a cargo de la Directora Profesora Ang&eacutelica Castro, coordinador General Profesor Cesar Saracho, junto a su esquipo conformado por: Jos&eacute Garay, H&eacutector Reinoso, Jorge Berbel, &Aacutengel Clemente Olas, Germ&aacuten Vergara, Paul Ortega, Rodolfo Anaya, Mario Gordillo, se&ntildeorita Rosana Edith Ca&ntildeete, profesor &Oacutescar Nieva. Tuvo como objetivo la fabricaci&oacuten de m&aacutescaras de protecci&oacuten facial. Que desde nuestra sede del Circulo Medico pudimos ofrecer a cada socio como parte del kit de seguridad y prevenci&oacuten por el COVID 19.-
                                </p>
								<img src="assets/img/comision/reunion29-06-2020.jpg" width="100%" height="300px" alt="Thumb">
                                </blockquote>	

								<h3>Estimados Socios/as</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 20 de Junio, 2020
                                </div>		
                                <blockquote>
                                    <p>
										Hoy S&aacutebado 20 de Junio de 2020
										Nos reunimos analizando el plan de seguimiento, al cumplirse el plazo de pago por parte de la Obra Social de los Empleados P&uacuteblicos (OSEP). Trabajamos permanentemente en pos de asegurar el cobro de honorarios establecido en el convenio con nuestra Instituci&oacuten, manteniendo conversaciones permanentes con el Poder Ejecutivo, Ministerio de Hacienda y OSEP.
										Mantendremos informados a nuestros socios sobre las gestiones.
										Comisi&oacuten Directiva 
                                    </p> 
									<img src="assets/img/comision/reunion20-06-2020.jpg" width="100%" height="300px" alt="Thumb">
                                </blockquote>
								
								<h3>Delegados del Interior</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 6 de Junio, 2020
                                </div>									
								<blockquote>
                                <p>
                                    Compartimos reuni&oacuten virtual entre miembros de la Comisi&oacuten con M&eacutedicos/as delegados del Interior, sobre temas prestacionales de los departamentos. Seguiremos con &eacutesta modalidad receptando los problemas de los colegas, llevando o intermediando soluciones.
									Comisi&oacuten Directiva
                                </p>
									<img src="assets/img/comision/reunion06-06-2020.jpg" width="100%" height="500px"alt="Thumb">
								</blockquote>
                                <!-- Start Post Tag s-->
			                        <!-- Pagination -->
									<br>
			                        <div class="row">
			                            <div class="col-md-12 pagi-area">
			                                <nav aria-label="navigation">
			                                    <ul class="pagination">
			                                        <li><a href="index.php"><i class="fas fa-angle-double-left"></i></a></li>
			                                        <li><a href="index.php">1</a></li>
			                                        <li class="active"><a href="noticias.php">2</a></li>
			                                        <!-- <li><a href="#">3</a></li> -->
			                                        <li><a href="#"><i class="fas fa-angle-double-right"></i></a></li>
			                                    </ul>
			                                </nav>
			                            </div>
			                        </div>								
                        </div>
                    </div>
                    <!-- Start Sidebar -->
                    <div id="ac1" class="sidebar col-md-4">
                        <aside>

                        <div class="sidebar-item social-sidebar widgets">
                                <div class="title">
                                    <h4>Redes Sociales </h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li class="facebook">
                                            <a href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/" target="_blank" title="Canal FaceBook CMC">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
											- Nuestro FaceBook
                                        </li>
                                        <div class="fb-page" data-href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/" data-tabs="timeline" data-width="" data-height="" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/">Círculo Medico Catamarca</a></blockquote></div>                                            
                                        <br>
                                        <hr>
                                        <br>
                                        <li class="g-plus">
                                            <a href="https://www.youtube.com/channel/UCwFdG2EdZ5nrsrf-MQtrTOA/" target="_blank" title="Canal Youtube CMC">
                                                <i class="fab fa-youtube"></i>
                                            </a>
											- Nuestro Canal en YouTube
                                        </li>
                                        <p><a href="https://www.youtube.com/channel/UCwFdG2EdZ5nrsrf-MQtrTOA/" target="_blank" > <img src="assets/img/CanalYoutubeCMCV1.jpg" style="max-width:100%;width:auto;height:auto;"></a></p>
                                    </ul>
                                </div>
                            </div>

                            <div class="sidebar-item recent-post widgets">
                                <div class="title">
                                    <h4>Noticias Varias</h4>
                                </div>
                                <ul>
                                    
                                    <!--<li>
                                        <div class="info">
                                            <div style="background-color: #ffff;opacity:0.9;">
                                                <div class="scrollWrapper" onMouseover="scrollspeed=0" onMouseout="scrollspeed=current" align="left" >
                                                    <div class="scrollTitle" style="color:white;" style="font-size:16px;"> Ultimos Pagos</div>
                                                    <div id="scroll" >


                                                    <div class="title"> - Pago/acreditación OSEP </div>
                                                        <div class="content">  Liquidado el día 23-05-2022  </div>
                                                        <hr>
                                                        <br>- AMBULATORIO – I Nivel - Febrero/2022
                                                        <br>- Sanatorio Junin – Amb. – Rx/Eco Enero/2022
                                                        <br>- Sanatorio Junin – Amb. – Tac Enero/2022
                                                        <br>- Obras Sociales Varias.
                                                        <br>
                                                        <hr>
                                                        <div class="title"> - Pago/acreditación PAMI/OSEP </div>
                                                        <div class="content">  Liquidado el día 24-05-2022  </div>
                                                        <hr>
                                                        <br>- PAMI  – Cápita – Abril/2022
                                                        <br>- PAMI – Prestaciones – Febrero/2022 
                                                        <br>- PAMI – Prestaciones – Marzo/2022 
                                                        <br>- Centro de Salud Fiambala Termal – II NIVEL – noviembre/2021
                                                        <br>
                                                        <hr>

                                                        <div class="title"> - PRESENTACION DE FACTURACION</div>
                                                        <div class="content">  Debido a la situación contractual con las obras sociales, les recordamos que deben presentar la facturación en los plazos establecidos:</div>
                                                        <br>
                                                        <div class="content">• Hasta 2do día hábil (Capital, Valle Viejo y Fray Mamerto Esquiú)</div>
                                                        <div class="content">• Hasta 3er día hábil (Interior Provincial)</div>
                                                    </div>
                                                </div>	 
                                            </div>	 
                                        </div>	                                     
                                    </li>-->
                                    
                                    <li>
                                        <div class="thumb">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true" target="_blank" title="Solicitud Posnet OSEP">
                                                <img src="assets/img/case/posnet.jpg" alt="Thumb">
                                            </a>
                                        </div>

                                        <div class="info">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true" target="_blank" title="Solicitud Posnet OSEP"><h3>Solicitud Posnet</h3>  </a>
                                            <div class="meta-title">
                                                <p>Se informa que todos los profesionales que est&eacuten fuera de las Instituciones, que tengan Consultorio Particular y deseen PosNet de OSEP, deber&aacuten completar el siguiente: Formulario de Solicitud de PosNet, para su tramite correspondiente.</p>
                                                <a data-animation="animated slideInUp"  href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true" target="_blank" title="Solicitud Posnet OSEP"><i class="fas fa-list-alt fa-3x"></i> - Abrir Formulario</a>
                                                
                                                <span class="post-date">26 Junio, 2020</span>
												<!--- By <a href="">Author</a>-->
                                            </div>
                                        </div>
                                    </li>
									
                                    <li>
                                        <div class="thumb">
                                            <a href="https://www.argentina.gob.ar/sssalud" target="_blank">
                                                <img src="assets/img/case/SuperInt.jpg" alt="Thumb">
                                            </a>
                                        </div>
                                        <div class="info">
                                            <a href="https://www.argentina.gob.ar/sssalud" target="_blank"><h3>Superintendencia de Salud de la Naci&oacuten</h3></a>
                                            <div class="meta-title">
												<a href="https://www.argentina.gob.ar/sssalud" target="_blank"><p>Se Informa a todos los Profesionales  citados en el siguiente documento, que ya se encuentra abierta la Superintendencia de Salud de la Naci&oacuten, debiendo pasar a retira los Certificados por la delegaci&oacuten, ya que es un tr&aacutemite personal.</p></a>
                                                <span class="post-date">26 Junio, 2020</span>
												<!--- By <a href="index.htm#">Author</a>-->
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>

                            <div class="sidebar-item category widgets">
                                <div class="title">
                                <a ><h4 class="text-uppercase text-strong"><span class="text-primary"> <i class="fa fa-check-circle"></i> Validación </span>online de afiliados</h4></a>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="http://www.osep.gob.ar/osep/?page_id=1083" target="_blank">OSEP <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://institucional.pami.org.ar/result.php?c=6-2&vm=2" target="_blank">Consulta Padrón Pami <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://gestiones.jerarquicos.com/ConsumosOnline/Socio/ElegibilidadSocioServiciosSaludpublico" target="_blank">Jerarquicos Salud <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://www.swissmedical.com.ar/prestadores/tramitesonline/view_interceptor.php?id_opt=to_validador_asociados" target="_blank">Swiss Medical <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://prestadores.sancorsalud.com.ar/prestadores.login.aspx" target="_blank">Sancor Salud <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://181.10.197.66/WebApps/Afiliados/Afiliados/Index.aspx" target="_blank">Unimed <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://validador.iosfa.gob.ar:5080/Login/Login.aspx" target="_blank">IOSFA <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://www.sssalud.gob.ar/?page=bus650" target="_blank">Consulta Afiliados en SSSalud (Super Intendencia de Servicios de Salud) <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="sidebar-item recent-post widgets">
                                <div class="title">
                                    <h4>Guia de Profesionales</h4>
                                </div>
                                <ul>
                                    <li>
                                        <div class="thumb">
                                            <a href="guiaprofesionales.php" title="Guia de Profesionales">
                                                <img src="assets/img/case/guia.jpg"  width="100%" height="100%" alt="thumb">
                                            </a>
                                        </div>
                                        <div class="info">
                                            <div class="meta-title">
                                            <a href="guiaprofesionales.php" title="Guia de Profesionales"><p>Aquí podrá realizar consultas sobre el padrón de nuestros Profesionales</p></a>																						                                                
												<!--- By <a href="">Author</a>-->
                                            </div>
                                        </div>
                                    </li>
									
                                </ul>
                            </div>



                            <div class="sidebar-item gallery widgets">
                                <div class="title">
                                    <h4>Sitios de Interes </h4>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="http://www.comra.org.ar/" target="_blank" title="Confederación Médica de la República Argentina">
                                                <img src="assets/img/logossitiosinteres/comra-logo.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.osmedica.com.ar/" target="_blank" title="Obra Social de los Médicos">
                                                <img src="assets/img/logossitiosinteres/cms.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.rascomra.com.ar/" target="_blank" title="Red Argentina de Salud" >
                                                <img src="assets/img/logossitiosinteres/ras.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.confemel.com/" target="_blank" title="Confederación Médica Latinoamrericana y del Caribe">
                                                <img src="assets/img/logossitiosinteres/Confemel.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://colegiomedicocat.com.ar/med/" target="_blank" title="Colegio Médico de Catamarca">
                                                <img src="assets/img/logossitiosinteres/colmedcat.jpg" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.osep.gob.ar/" target="_blank" title="Obras Social de los Empleados Públicos">
                                                <img src="assets/img/logossitiosinteres/oseplogo.jpg" alt="thumb">
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>							
							
                        </aside>
                    </div>
                    <!-- End Start Sidebar -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->
    <!-- End Blog Area -->
    <?php
	    include('piepagina.php');
	?>
</body>
</html>