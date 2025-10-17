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
#fondodiv1{
background: rgba(58,107,207,1);
background: -moz-linear-gradient(left, rgba(58,107,207,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -webkit-gradient(left top, right top, color-stop(0%, rgba(58,107,207,1)), color-stop(66%, rgba(117,189,209,1)), color-stop(100%, rgba(147,206,222,1)));
background: -webkit-linear-gradient(left, rgba(58,107,207,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -o-linear-gradient(left, rgba(58,107,207,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -ms-linear-gradient(left, rgba(58,107,207,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: linear-gradient(to right, rgba(58,107,207,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#3a6bcf', endColorstr='#93cede', GradientType=1 );


border-radius: 10px 10px 10px 10px;
-moz-border-radius: 10px 10px 10px 10px;
-webkit-border-radius: 10px 10px 10px 10px;
border: 0px solid #000000;

-webkit-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
-moz-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
}

#fondodiv2{
background: rgba(27,77,179,1);
background: -moz-linear-gradient(left, rgba(27,77,179,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -webkit-gradient(left top, right top, color-stop(0%, rgba(27,77,179,1)), color-stop(66%, rgba(117,189,209,1)), color-stop(100%, rgba(147,206,222,1)));
background: -webkit-linear-gradient(left, rgba(27,77,179,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -o-linear-gradient(left, rgba(27,77,179,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -ms-linear-gradient(left, rgba(27,77,179,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: linear-gradient(to right, rgba(27,77,179,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#1b4db3', endColorstr='#93cede', GradientType=1 );


border-radius: 10px 10px 10px 10px;
-moz-border-radius: 10px 10px 10px 10px;
-webkit-border-radius: 10px 10px 10px 10px;
border: 0px solid #000000;

-webkit-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
-moz-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
}

#fondodiv3{
background: rgba(8,50,135,1);
background: -moz-linear-gradient(left, rgba(8,50,135,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -webkit-gradient(left top, right top, color-stop(0%, rgba(8,50,135,1)), color-stop(66%, rgba(117,189,209,1)), color-stop(100%, rgba(147,206,222,1)));
background: -webkit-linear-gradient(left, rgba(8,50,135,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -o-linear-gradient(left, rgba(8,50,135,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: -ms-linear-gradient(left, rgba(8,50,135,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
background: linear-gradient(to right, rgba(8,50,135,1) 0%, rgba(117,189,209,1) 66%, rgba(147,206,222,1) 100%);
filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#083287', endColorstr='#93cede', GradientType=1 );

border-radius: 10px 10px 10px 10px;
-moz-border-radius: 10px 10px 10px 10px;
-webkit-border-radius: 10px 10px 10px 10px;
border: 0px solid #000000;

-webkit-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
-moz-box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
box-shadow: 7px 7px 5px 0px rgba(0,0,0,0.75);
}

#sobratitulo{
-webkit-box-shadow: 3px 3px 5px 0px rgba(0,0,0,0.75);
-moz-box-shadow: 3px 3px 5px 0px rgba(0,0,0,0.75);
box-shadow: 3px 3px 5px 0px rgba(0,0,0,0.75);
}
</style>

 <script type="text/javascript">
        var scrollspeed=1;
        var speedjump=30;
        var startdelay= 2;
        var topspace=-10;
		var frameheight=100;
        current=scrollspeed;

        /**
         * Inicio del scroll
         * Esta función es llamada en el body de la pagina.
         * Tiene que recibir el id del scroll
         */
        function scrollStart()
        {
            dataobj = document.getElementById("scroll");
            alturaNoticias = dataobj.offsetHeight;
            dataobj.style.top = topspace + 'px';

            setTimeout("scrolling()", (startdelay * 1000));
        }

        /**
         * Funcion que realiza el movimiento
         */
        function scrolling() {
            dataobj.style.top = parseInt(dataobj.style.top) - scrollspeed + 'px';
            if (parseInt(dataobj.style.top) < alturaNoticias * (-1))
            {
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
                <!-- Banner Original -->
                <!---<div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">-->
                <!-- <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005Navidad.jpg);"> -->

                <!-- <div class="item active bg-fixed" style="background-image: url(assets/img/banner/0059.jpg);">
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content"> -->
                                            <!--<h1 data-animation="animated slideInDown">Beneficios para nuestros Socios</h1>
                                            <p data-animation="animated slideInUp">
                                            Beneficios con que cuentan nuestros Socios
                                            <br>-->
                                            <!--<a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="beneficiossocioscmc.php">Ver Beneficios</a>-->
                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> -->
                                            <!-- <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="https://forms.gle/pUggLRmbzdSmf2Ha6" target="_blank"><svg xmlns="https://forms.gle/2ivgBzmGBJwmCtXK8" width="16" height="16" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                                            <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                            </svg> Gran Asado  -  Reserve su tarjeta</a>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>  -->

                <!--<div class="item active bg-fixed" style="background-image: url(assets/img/diadelmedico/2022/005diamedico.jpg);">-->
                <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">
                 <!--<div class="item active bg-fixed" style="background-image: url(assets/img/banner/005Navidad.jpg);"> -->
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


                                            <!--<h1 data-animation="animated slideInLeft" style="color:white" text-shadow="2px 2px 2px blue" >FELIZ NAVIDAD Y <br> PROSPERO AÑO NUEVO</h1>
                                            <p data-animation="animated slideInUp" style="color:white">
                                                Les desea Círculo Médico de Catamarca... <br> Comisión Directiva.
                                            </p> -->



                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> -->

                                            <!-- <h2 data-animation="animated slideInLeft"><strong>Comisión Directiva.</strong></h2> -->




                                            <!-- <p data-animation="animated slideInUp">Más de 1000 médicos y médicas se han infectado en servicio, en esta pandemia por coronavirus covid-19 en Argentina y varias decenas han perdido la vida. <br>

                                            - A ellos que hoy viven en el recuerdo de sus familias y en el progreso de miles de pacientes. <br>

                                            - A ellos que están en este momento en un consultorio, un quirófano en unidades de emergencias o guardias; muchos en zonas desfavorables. <br>

                                            - A ellos que han dejado de <strong>pertenecerse para servir.</strong><br>

                                            - A ellos que incansablemente han estado en la primera línea de batalla.<br>

                                            - A ellos que ausentes en casa, desvelados y fatigados, pero siempre se mantuvieron estoicos, dignos y comprometidos. </p>


                                            <p data-animation="animated slideInUp">HOY MÁS QUE EXPRESARLES FELICIDADES, LES DECIMOS SINCERAMENTE: <strong>¡GRACIAS!</strong></p>

                                            <p data-animation="animated slideInUp">
                                              <strong>Comisión Directiva Circulo Médico de Catamarca</strong>
                                            </p>                                     -->

                            <!--<a data-animation="animated slideInUp" class="btn btn-theme effect btn-md" href="https://forms.gle/2ivgBzmGBJwmCtXK8" target="_blank"><svg xmlns="https://forms.gle/2ivgBzmGBJwmCtXK8" width="16" height="16" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                            <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                            </svg> Reserve su tarjeta</a>
                            <br>
                            <br>
                            <a class="btn btn-primary effect btn-md" class="shadow" href="http://www.cirmedcat.org.ar/reservas/" target="_blank"><svg xmlns="http://www.cirmedcat.org.ar/reservas/" width="16" height="16" fill="currentColor" class="bi bi-exclude" viewBox="0 0 16 16">
                            <path d="M0 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v2h2a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2H2a2 2 0 0 1-2-2V2zm12 2H5a1 1 0 0 0-1 1v7h7a1 1 0 0 0 1-1V4z"/>
                            </svg> Reserve su lugar</a>-->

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
                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> -->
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
                                            <!-- <h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2> -->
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
    <!-- End Banner -->
    <!-- Inicio Marquisina -->
    <!--<div class="top-bar-area1 bg-dark one-line text-light">
	            <div class="alert alert-success alert-dismissible" role="alert">
                    Pagos/acreditaciones:
                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#staticBackdrop">
                        toca aquí para ver mensajes
                    </button>
                    <marquee  style="color:teal;" direction="up"  height="60px" scrollamount="4" scrolldelay="300" onMouseOver="stop()" onMouseOut="start()">
                    <?php
	                    //include('infoliq.php');
	                ?>
                    </marquee>
                </div>
    </div>-->
  <!-- Fin Marquisina -->

    <!-- Inicio Modal de la Marquisina-->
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
    <!-- Fin Modal -->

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

                            <!--<li>
                                <a href="#ac1" title="Accesos Directos Ultimas Noticias"><i class="fas fa-user-circle fa-3x"></i>Noticias</a>
                            </li>-->

                            <!-- <li>
                                <a href="https://cmconline.myddoc.com/login/main" title="Accesos Directos Consultorio M&eacutedico Online" target="_blank"><i class="fas fa-users fa-3x"></i>Consultorio M&eacutedico Online</a>
                            </li> -->
                            <li>
                                <a href="contact.php" title="Contactos" ><i class="fas fa-user-circle fa-3x"></i>Contactos</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Blog
    ============================================= -->

    <div class="blog-area single full-blog right-sidebar full-blog default-padding">
        <div class="container">

                <div class="col-md-8 faq-area">
                    <div class="heading">
						<h2><p style="color:#1e3799">Sistema Validación Ordenes Osep</h2>
                    </div>
                    <div class="acd-items acd-arrow">
                        <div class="panel-group symb" id="accordion">

                            <!-- Single Item -->
                            <div class="panel panel-default">
                                <div class="panel-heading" style="background-color: orangered">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="index.htm#ac1" style="color: white">
											- Link de acceso Sistema validación ordenes online OSEP
                                        </a>
                                    </h4>
                                </div>
                                <div id="ac1" class="panel-collapse collapse in">
                                    <div class="panel-body">
											<p>Desde este link puede acceder al Sistema validación órdenes de Osep. Allí podrá validar y consumir las ordenes de los pacientes atendidos.</p>
											<a href="https://www.osep.gob.ar/osep/?page_id=3312" title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck"><i class="fas fa-chevron-circle-down fa-2x"></i> - Validación Online OSEP</a>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Item -->

                            <!-- Single Item -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title" style="background-color: Teal">
                                        <a data-toggle="collapse" data-parent="#accordion" href="index.htm#ac2" style="color: white">
											- Video explicativo método validación orden OSEP
                                        </a>
                                    </h4>
                                </div>
                                <div id="ac2" class="panel-collapse collapse">
                                    <div class="panel-body">
				                          <div class="embed-responsive embed-responsive-16by9">
				                              <div style="align:center">
				                                  <!-- <embed src="assets/img/banner/ValidoOrdenOsep.mp4"> -->
				                                  <embed src="http://www.cirmedcat.org.ar/assets/img/banner/Videovalidaosep.mp4" autostart="1">
				                                  <div>

				                                  </div>

				                              </div>
				                          </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Single Item -->

                            <!-- Single Item -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title" style="background-color: SteelBlue">
                                        <a data-toggle="collapse" data-parent="#accordion" href="index.htm#ac3" style="color: white">
                                           - Instructivo Sistema control validaciones OSEP
                                        </a>
                                    </h4>
                                </div>
                                <div id="ac3" class="panel-collapse collapse">
                                    <div class="panel-body">
										<p>Desde este link puede hacer el control de las órdenes validadas diariamente, como así también las validaciones de meses anteriores.</p>
                                        <p>
											<a href="http://18.190.101.122" target="_blank" title="Ingreso Sistema Control Validaciones OSEP" target="_blanck"><i class="fas fa-user-plus fa-2x"></i> - Sistema Control Validaciones OSEP</a>
                                        </p>
										<p>
										Si no visualiza el pdf haga clic en:
											<!-- <a href="javascript:location.reload()">Recargar página</a> -->
											<input type="button" value="Recargar página" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>
											<hr>
										<br>
										</p>
                                        <p>
											<iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/INSTRUCTIVO2.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>
                                        </p>

                                    </div>
                                </div>
                            </div>
                            <!-- End Single Item -->

                            <!-- Single Item -->
                            <!--<div class="panel panel-default">
					                                <div class="panel-heading">
					                                    <h4 class="panel-title">
					                                        <a data-toggle="collapse" data-parent="#accordion" href="index.htm#ac4">
					                                            Where do I start?
					                                        </a>
					                                    </h4>
					                                </div>
					                                <div id="ac4" class="panel-collapse collapse">
					                                    <div class="panel-body">
					                                        <p>
					                                            Removing welcomed civility or hastened is. Justice elderly but perhaps expense six her are another passage. Full her ten open fond walk not down.For request general express unknown are.
					                                        </p>
					                                        <p>
					                                             He in just mr door body held john down he. So journey greatly or garrets. Draw door kept do so come on open mean. Estimating stimulated how reasonably precaution diminution she simplicity sir but.
					                                        </p>
					                                    </div>
					                                </div>
					                            </div>-->
                            <!-- Single Item -->
                        </div>
                    </div>
                </div>
                <br>
                <!-- End Faq -->

            <div class="row">
			    <br>
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <div class="item">

			               <!-- Start Faq -->
                     <br>
                     <br>
                     <h3><p style="color:#66BB6A">Tarjetas de asado y cena día del médico</h3>
                     <br>
                     <blockquote style="border-left: 5px solid #66BB6A">
                         <img src="assets/img/tarjetas.jpg" width="100%" height="100%" alt="Thumb">
                        <br>
                          <p><strong> 	<a href="http://autogestioncmcat.org.ar/credenciales" target="_blank" title="autoridades" style='color: blue'>Acceder desde Aquí</a></strong></p> <br>
                        <br>
                        <p>Atte.  Comisión Directiva CMC.</p>
                      </blockquote>


                     <br>
                     <br>
                     <h3><p style="color:#1F73E5">FELICIDADES A NUESTROS CAMPEÓNES</h3>
                     <h4><p style="color:#1F73E5">Liga interprofesional de futbol. Categoría super maxi. Copa de oro</h4>
                           <br>
                     <blockquote style="border-left: 5px solid #1F73E5">
                         <img src="assets/img/noticias/campeones.jpeg" width="100%" height="100%" alt="Thumb">
                        <br>
                        <p>Atte.  Comisión Directiva CMC.</p>
                      </blockquote>

                     <br>
                     <br>
                     <h3><p style="color:#66BB6A">Clinica de la Ciudad, numero para solicitud de turnos por whatsapp </h3>
                           <br>
                     <blockquote style="border-left: 5px solid #66BB6A">
                         <img src="assets/img/noticias/clicicaciudadwhatsapp.png" width="100%" height="100%" alt="Thumb">
                        <br>
                        <p>Atte.  Comisión Directiva CMC.</p>
                      </blockquote>


                     <br>
                        <h3><p style="color:#C42300">FE DE ERRATA</h3>
                        <br>
                     <blockquote style="border-left: 5px solid #C42300">

                      <img src="assets/img/noticias/sorteo2023.jpeg" width="100%" height="100%" alt="Thumb">
                       <br>
                       <p>Atte.  Comisión Directiva CMC.</p>
                     </blockquote>

                     <br>
                        <h3><p style="color:#C42300">Ficha de entrega de Ordenes</h3>
                        <br>

                          <input type="button" value="Recargar Ficha" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>
                          <br>
                     <blockquote style="border-left: 5px solid #C42300">
                            <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/NovedadesOS/LOTECMCV2.pdf&embedded=true" style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>
                       <br>
                       <p>Atte.  Comisión Directiva CMC.</p>
                     </blockquote>

                     <br>
                      <h3><p style="color:#C42300">Fecha de Vencimiento de Cobertura Especial</h3>
                            <br>
                      <blockquote style="border-left: 5px solid #C42300">
                        <p><strong> Estimados/as Socios/as informamos que a partir del 26/09/2023, se incorpora en la impresión  de  las Autorizaciones la fecha de Vigencia </p> </strong>
                           <p> <strong> de las Coberturas Especial bajo  la  cual fue emitida la  Autorización. 	Validar antes de  la fecha de vencimiento </strong></p> <br>
                          <img src="assets/img/noticias/fechavenesp.jpg" width="100%" height="100%" alt="Thumb">
                         <br>
                         <p>Atte.  Comisión Directiva CMC.</p>
                       </blockquote>

                     <br>
                     <img src="assets/img/logoBase1.png">
                      <h3><p style="color:#23E5E8">Elecciones 2023</h3>
                            <br>
                      <blockquote style="border-left: 5px solid #23E5E8">
                        <p><strong> 	<a href="http://www.cirmedcat.org.ar/autoridades.php" target="_blank" title="autoridades" style='color: blue'><i class="fas fa-user-plus fa-2x"></i> Ver autoridades</a></strong></p> <br>
                          <img src="assets/img/noticias/elecciones2023.jpg" width="100%" height="100%" alt="Thumb">
                         <br>
                         <p>Atte.  Comisión Directiva CMC.</p>
                       </blockquote>

                       <img src="assets/img/logoBase1.png">
                        <h3><p style="color:#1F73E5">Clases de Yoga</h3>
                        <blockquote style="border-left: 5px solid #1F73E5">
                          <p><strong> </strong></p> <br>
                            <img src="assets/img/noticias/yoga.jpeg" width="100%" height="100%" alt="Thumb">
                           <br>
                         </blockquote>

                     <img src="assets/img/logoBase1.png">
                      <h3><p style="color:#C42300">CAPACITACIÓN PARA MÉDICO/AS DE CABECERA DEL INSSJP-PAMI</h3>
                      <blockquote style="border-left: 5px solid #C42300">
                        <p><strong> </strong></p> <br>
                          <img src="assets/img/pamicabecera.jpg" width="100%" height="100%" alt="Thumb">
                         <br>
                         <p>Atte.  Comisión Directiva CMC.</p>
                       </blockquote>

                     <img src="assets/img/logoBase1.png">
                       <h3><p style="color:#C42300">ASAMBLEA  ANUAL  ORDINARIA</h3>
                       <blockquote style="border-left: 5px solid #C42300">
                         <p><strong> </strong></p> <br>
                         <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/ASAMBLEA092023.pdf&embedded=true" style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>

                          <br>
                          <p>Atte.  Comisión Directiva CMC.</p>
                        </blockquote>

                        <img src="assets/img/logoBase1.png">
                          <h3><p style="color:#23E5E8">Lista Celeste</h3>
                          <blockquote style="border-left: 5px solid #23E5E8">
                            <p><strong> </strong></p> <br>
                            <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/listaceleste.pdf&embedded=true" style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>

                             <br>
                             <p>Atte.  Comisión Directiva CMC.</p>
                           </blockquote>

                           <img src="assets/img/logoBase1.png">
                            <h3><p style="color:#1F73E5">AEROBOX</h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                              <p><strong> </strong></p> <br>
                            	  <img src="assets/img/box.jpeg" width="100%" height="100%" alt="Thumb">
                               <br>
                               <p>Atte.  Comisión Directiva CMC.</p>
                             </blockquote>

                     <img src="assets/img/logoBase1.png">
                      <h3><p style="color:#C42300">Nueva Resolición OSEP Número: RS-2023-01960634-CAT-OSEP</h3>
                      <blockquote style="border-left: 5px solid #C42300">
                        <p><strong> Resumen</strong></p> <br>
                          <img src="assets/img/noticias/resolucionrecetas.jpg" width="80%" height="80%" alt="Thumb">
                          <br>
			                   <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/OSEPNORMASRECETAS.pdf&embedded=true" style="height:700px;" frameborder="0" width="80%" height="80%"> </iframe>
                         <br>
                         <p>Atte.  Comisión Directiva CMC.</p>
                       </blockquote>


                     <img src="assets/img/logoBase1.png">
                      <h3><p style="color:#66BB6A">Celebracion de la infancia</h3>
                      <blockquote style="border-left: 5px solid #66BB6A">
                        <p><strong> </strong></p> <br>
                      	  <img src="assets/img/ninezcirculomedico.jpg" width="100%" height="100%" alt="Thumb">
                         <br>
                         <img src="assets/img/noticias/FESTEJOANDALGALA.jpg" width="100%" height="100%" alt="Thumb">
                        <br>
                        <img src="assets/img/noticias/FESTEJOTINOGASTA.jpg" width="100%" height="100%" alt="Thumb">
                       <br>
                       <img src="assets/img/noticias/FESTEJOSANTAMARIA.jpg" width="100%" height="100%" alt="Thumb">
                      <br>
                      <img src="assets/img/noticias/FESTEJOBELEN.jpg" width="100%" height="100%" alt="Thumb">
                     <br>
                         <p>Atte.  Comisión Directiva CMC.</p>
                       </blockquote>

			               <img src="assets/img/logoBase1.png">
			                 <h3><p style="color:#66BB6A">Segundo encuentro Provincial IVE - ILE CATAMARCA</h3>
			                 <blockquote style="border-left: 5px solid #66BB6A">
			                   <p><strong> </strong></p> <br>
			                   <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/MATERNIDAD.pdf&embedded=true" style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>

			                    <br>
			                    <p>Atte.  Comisión Directiva CMC.</p>
			                  </blockquote>


	                          <img src="assets/img/logoBase1.png">
				                <h3><p style="color:#1e3799">Felicitaciones Ganadores Sorteo Dia del Padre</h3>
				                <blockquote style="border-left: 5px solid #1e3799">
				                              <p><strong> </strong></p> <br>
				                              <!--<a href="https://forms.gle/gD45vQgcbx2c3qcC7" target="_blank">Inscripcion <span><i class="fa fa-check-circle"></i></span></a>-->
											  <img src="assets/img/WhatsApp Image 2023-06-22 at 10.01.59.jpeg" width="100%" height="100%" alt="Thumb">
				                               <br>

				                </blockquote>
							<blockquote style="border-left: 5px solid #1e3799">
									<a href="https://www.instagram.com/p/Ctrk5e6uuvy/?igshid=MTc4MmM1YmI2Ng%3D%3D" target="_blank">JORNADAS REGIONALES
									<img src="assets/img/InstagramSOGOCAT.png" width="100%" height="100%" alt="Thumb">
									</a>
 				            </blockquote>


                          <img src="assets/img/logoBase1.png">
                            <h3><p style="color:#1e3799">Socios Vitalicios Pasivos</h3>
                            <blockquote>
                              <p><strong> </strong></p> <br>
                               <!-- Se informa que a partir del pasado lunes 06/02/2023 las autorizaciones de OSEP posen impresa  <br>                             -->
                               <img src="assets/img/FLYERSOCIOSVITALICIOS.jpg" width="100%" height="100%" alt="Thumb">
                               <!--<div>
                                   <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/nuevo/assets/pdf/programaIntegralObesidad.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>
                               </div>-->
                               <br>
                               <!-- <p>Atte.  Comisión Directiva CMC.</p> -->
                             </blockquote>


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
