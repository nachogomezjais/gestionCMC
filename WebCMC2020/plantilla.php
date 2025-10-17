<!DOCTYPE html>
<html lang="en">

<head>
    <?php
	    include('titulo.php');
	?>
<!-- Inicio Para Facebook -->
<div id="fb-root"></div>
<!--<script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_ES/sdk.js#xfbml=1&version=v7.0" nonce="UBGj8ikU"></script> -->
<!-- Fin Para Facebook -->
 <link rel="stylesheet" type = "text/css" href="css/style2.css">
 <script defer src="js/main.js"></script>
</head>

<body onLoad="scrollStart();">

    <div class="se-pre-con"></div>

    <header id="home">
		<?php
		  include('encabezado.php');
		?>
    </header>

<!--PARA MARQUESINA -->
 
<!--FIN  MARQUESINA -->

    <div class="banner-area">
        <div id="bootcarousel" class="carousel slide animate_text" data-ride="carousel">
            <div class="carousel-inner heading-uppercase text-dark">

                <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">

                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <!-- Titulo Principal -->
                                            <h1 data-animation="animated slideInLeft">Bienvenido a nuestro sitio web</h1>
						                                            <p data-animation="animated slideInUp">
						                                                Aqui encotrar&aacute todas las novedades sobre nuesta Instituci&oacuten, <br> como as&iacute tambi&eacuten todo lo relacionado a distintos temas y &aacutereas que administramos.
						                                            </p>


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
                                                Sistema para el control de liquidaciones y facturaciones online
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="http://autogestioncmcat.org.ar" target="_blank" title="Ingreso Autogestión">Ingrese aqu&iacute</a>
                                          
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- <div class="item bg-fixed" style="background-image: url(assets/img/banner/006.jpg);">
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
                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> 
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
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
                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> -->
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
   <!-- * * * * **  VERRRR    Inicio Modal de la Marquisina

    <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header bg-primary">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 style="color: white;">Noticias sobre Pagos/acreditaciones:</h4>
        </div>
        <div class="modal-body">
                        <?php
                            include('infoliq.php');
                        ?>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        </div>
        </div>
    </div>
    </div>

      * * * Fin Modal -->

  <!-- Start About
    ============================================= -->
    <hr>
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
                                <a href="https://www.osep.gob.ar/osep/?page_id=3312" title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck"><i class="fas fa-chevron-circle-down fa-3x"></i>Validación Online OSEP</a>
                            </li>

                            <li>
                                <a href="http://18.190.101.122" target="_blank" title="Ingreso Sistema Control Validaciones OSEP" target="_blanck"><i class="fas fa-user-plus fa-3x"></i>S. Control Validaciones OSEP</a>
                            </li>

                            <li>
                                <a href="contact.php" title="Contactos" ><i class="fas fa-user-circle fa-3x"></i>Contactos</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
	<br>

    <div class="blog-area single full-blog right-sidebar full-blog default-padding">
        <div class="container">
 
            <div class="row">
			    <br>
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <div class="item">
 					        

                             <link href="historico.html" rel="import" />
                             <script type="text/javascript">
                                      var getImport = document.quearySelector('link[rel=import]');
                                      // var getImport = document.querySelector(‘#tomar’);
                                      var getContent = getImport.import.querySelector(‘#tomar’);
                                      document.body.appendChild(document.importNode(getContent, true));
                             </script>


                                <!-- Start Post Tag s-->
			                        <!-- Pagination -->
                        </div>
									<br>
			                        <div class="row">
			                            <div class="col-md-12 pagi-area">
			                                <nav aria-label="navigation">
			                                    <ul class="pagination">
			                                        <li><a href="index.php"><i class="fas fa-angle-double-left"></i></a></li>
			                                        <li class="active"><a href="index.php">1</a></li>
			                                        <li><a href="noticias.php">2</a></li>
			                                        <li><a href="historico.php">3</a></li>
			                                        <li><a href="noticias.php"><i class="fas fa-angle-double-right"></i></a></li>
			                                    </ul>
			                                </nav>
			                            </div>
			                        </div>

                    </div>
                    <!-- Start Sidebar -->
                    <div id="ac1" class="sidebar col-md-4">
                        <aside>

<!--                         Redes Sociales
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
                            </div> -->
<!-- 
                            <div class="sidebar-item recent-post widgets">
                                <div class="title">
                                    <h4>Noticias Varias</h4>
                                </div>
                                <ul>

                                   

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

                                                <span class="post-date">26 Junio, 2020</span> -->
												<!--- By <a href="">Author</a>-->
                                            		<!---</div>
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
                                                <span class="post-date">26 Junio, 2020</span>		-->
												<!--- By <a href="index.htm#">Author</a>-->
                                         		<!---   </div>
                                        </div>
                                    </li>

                                </ul>
                            </div> -->
<!-- 
                            <div class="sidebar-item category widgets">
                                <div class="title">
                                <a ><h4 class="text-uppercase text-strong"><span class="text-primary"> <i class="fa fa-check-circle"></i> Validación </span>online de afiliados</h4></a>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="https://www.osep.gob.ar/osep/?page_id=3312" target="_blank">OSEP <span><i class="fa fa-check-circle"></i></span></a>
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
                                            <a href="https://autogestionprestadores.sancorsalud.com.ar/#/login" target="_blank">Sancor Salud <span><i class="fa fa-check-circle"></i></span></a>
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
                            </div> -->
<!-- Guia de Profecionales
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
                                            <a href="guiaprofesionales.php" title="Guia de Profesionales"><p>Aquí podrá realizar consultas sobre el padrón de nuestros Profesionales</p></a>>-->
												<!--- By <a href="">Author</a>-->
<!---                                             </div>
                                        </div>
                                    </li>

                                </ul>
                            </div> -->



                            <!-- <div class="sidebar-item gallery widgets">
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
                            </div> -->

                        </aside>
                    </div>
                    <!-- End Start Sidebar -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Blog -->
    <!-- End Blog Area -->
  
	<script>
       $(document).ready(function(){
	   //---recarga la pagina cada 1 minuto-----------
	   //setInterval("location.reload()",50000);
         });
	</script>

</body>


     <?php
	    include('piepagina.php');
        ?> 


</html>
