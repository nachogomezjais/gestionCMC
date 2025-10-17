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
                <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">
                <!-- <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005Navidad.jpg);"> -->
                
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


                                            <!-- <h1 data-animation="animated slideInLeft" style="color:white" text-shadow="2px 2px 2px blue" >FELIZ NAVIDAD Y <br> PROSPERO AÑO NUEVO</h1>
                                            <p data-animation="animated slideInUp" style="color:white">
                                                Les desea Círculo Médico de Catamarca... <br> Comisión Directiva.
                                            </p>  -->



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
    <div class="top-bar-area1 bg-dark one-line text-light">
	            <div class="alert alert-success alert-dismissible" role="alert">
                    Pagos/acreditaciones: 
                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#staticBackdrop">
                        toca aquí para ver mensajes
                    </button> 
                    <marquee  style="color:teal;" direction="up"  height="60px" scrollamount="4" scrolldelay="300" onMouseOver="stop()" onMouseOut="start()">
                    <?php
	                    include('infoliq.php');
	                ?>
                    </marquee>
                </div>
    </div>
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
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <div class="item">



                                <img src="assets/img/logoBase1.png">
                                <h3><p style="color:#1e3799">ASAMBLEA  ANUAL ORDINARIA DÍA 23-09-2022 - CIRCULO MÉDICO DE CATAMARCA</p></h3>
                               <blockquote>
                               <p style="color:#1e3799">Comisión Directiva del Círculo Médico de Catamarca, convoca a sus asociados a la Asamblea Anual Ordinaria a llevarse a cabo de manera presencial.  el día 23-09-2022 a las 20;:00 hrs. en su sede sita en Av. Hipólito Yrigoyen 1233 de la ciudad de San Fernando del Valle de Catamarca    a los fines de tratar el siguiente:</p>
                               <br>
                               <p><strong>Orden del día:</strong></p> 
                                1)- Lectura de la autorización de Personas Jurídicas <br>
                                2).- Lectura del Acta anterior <br>
                                3).-Elección de dos socios para que refrenden el acta con firma y aclaración <br>
                                4).-Lectura y aprobación de Memoria y Balance periodo 01-04-2021 al 31-03-2022 <br>
                                5).- Lectura de Inventario y Formulario A-4 <br>
                                6).- Renovación parcial de autoridades: <br>
                                PRESIDENTE (2 años)<br>
                                SECRETARIO GENERAL (2 años) <br>
                                SECRETARIO DE HACIENDA Y ADMINISTRACION (2 años) <br>
                                SECRETARIO DE SANIDAD Y SEGURIDAD SOCIAL (2 años) <br>
                                SECRETARIO SUPLENTE PRIMERO (1 año) <br>
                                SECRETARIO SUPLENTE SEGUNDO ( 2 años)  <br>
                                JUNTA FSCALIZADORA <br>
                                DOS MIEMBROS TITULARES (2 años) <br>
                                UN MIEMBRO SUPLENTE (2 años) 
                                <br>
                                7).- Lectura del Acta de la Junta Electoral  y proclamación de la lista ganadora   <br>
                                <p>Presentación de la lista de candidatos para cubrir los cargos electivos de Comisión Directiva hasta el día 03-09-22  de 08:00 hrs. a 12:00 hrs. en Secretaría de Comisión Directiva.</p>

                               </blockquote>


                               <img src="assets/img/logoBase1.png">
                               <p style="color:#1e3799">1º JORNADA SALUDABLES SOLIDARIAS CIRCULO MÉDICO DE CATAMARCA</p>
                                <P style="color:#1e3799">El día Domingo 31 de Julio se realizo la 1º JORNADA SALUDABLES SOLIDARIAS CIRCULO MÉDICO DE CATAMARCA  nuestro Club.</P>
                                <P style="color:#1e3799">Agradecemos a todos los asistentes, como así también a todos profesores que colaboraron en el desarrollo de las jornadas. </P>
                                <P style="color:#1e3799">También destacar la CONTRIBUCION SALIDARIA A LA ESCUELA 238 MARIA DE LAS NIEVES MEDINA DE ESQUIU – LA CARRERA - FRAY MAMERTO ESQUIU, APADRINADA POR NUESTRA INSTITUCION.</P>

                               <p style="color:#1e3799">AGRADECEMOS LA PARTICIPACIÓN DE:</p>
                               <p style="color:#1e3799"> BIKERS MANIAKOS</p>
                               <p style="color:#1e3799"> PROFESORES  MARCELA PENSA – MARTIN PACHECO –  ARI NIEVA - MATIAS RODRIGUEZ Y MARIA JOSE FRESCO</p>
                               <blockquote>
                               <p style="color:#1e3799">CONTRIBUCION SALIDARIA: ESCUELA 238 MARIA DE LAS NIEVES MEDINA DE ESQUIU – LA CARRERA - APADRINADA POR NUESTRA INSTITUCION</p>
                               <br>
                               <img src="assets/img/noticias/WhatsApp Image 2022-08-05 at 11.15.47 AM.jpeg" width="100%" height="100%" alt="Thumb">
                               </blockquote>


                               <img src="assets/img/logoBase1.png">
                               <p style="color:#1e3799">3ER. CONGRESO NACIONAL DE SALUD COMRA. Estamos cada vez más cerca</p>
                               <p style="color:#1e3799">Reserva tu lugar ➡18 de agosto, 9hs. en la sede de la Confederación Médica Inscripciones: +5411 4383-8467/ comra@confederacionmedica.com.ar</p>
                               <blockquote>
                               <br>
                               <img src="assets/img/noticias/WhatsApp Image 2022-07-27 at 12.00.51.jpeg" width="80%" height="80%" alt="Thumb">
                               </blockquote>


                               <img src="assets/img/logoBase1.png">
                               <p style="color:#1e3799">Invitamos a todos los equipos de salud, médicos, personal de enfermería, psicólogos, y a toda  la comunidad en general.
                                Este viernes,  a las 19:00 hs., el Dr. Carlos Pecas Soriano, médico especialista en Medicina de Emergencias y Magister en Bioética, presentará su libro: "MORIR CON DIGNIDAD LA ARGENTINA. VERDAD O UTOPÍA". Un libro que es el resultado de más de 25 años de investigación.</p>
                               <blockquote>
                               <br>
                               <img src="assets/img/noticias/WhatsApp Image 2022-07-20 at 10.23.02.jpeg" width="100%" height="100%" alt="Thumb">
                               </blockquote>


                                <div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 01 de Septiembre, 2021
                                </div>                                
                                <blockquote>
                                <!-- <img src="assets/img/logoBase.png" width="30%" height="30%" alt="Thumb">  -->
                                <a href="https://ossacra.org.ar/" title="Página web OSSACRA" target="_blanck"><img src="assets/img/NovedadesOS/Ossacra/logoossacra.png"></a>
                                <br>
                                <br>
                                <a href="https://ossacra.org.ar/" title="Página web OSSACRA" target="_blanck"><h3 style="color:#eb2f06">NUEVO CONVENIO CON OSSACRA</h3></a>
                                <br>
                                <p>Estimados socios:</p>
                                <br>

                                

                                    <p>Se informa que a partir del 1º de Septiembre de 2021 entra en vigencia nuevo convenio firmado con la Obra Social OSSACRA</p>
                                    <br>        
                                    <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="https://ossacra.org.ar/" target="_blank"><span><i class="fa fa-check-circle"></i></span> - Link Página Web OBRA SOCIAL OSSACRA </a>
                                        </li>
                                    </ul>    
                                    </div>    
                                <br>
                                <p>Atte. Comisión Directiva  </p>  
                                <br>
                                </blockquote>

                                <div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 01 de Agosto, 2021
                                </div>                                
                                <blockquote>
                                <!-- <img src="assets/img/logoBase.png" width="30%" height="30%" alt="Thumb">  -->
                                <a href="https://www.sancorsalud.com.ar/" title="Página web SANCOR SALUD" target="_blanck"><img src="assets/img/NovedadesOS/SancorSalud/logosancorsalud.png"></a>
                                <br>
                                <br>
                                <a href="https://www.sancorsalud.com.ar/" title="Página web SANCOR SALUD" target="_blanck"><h3 style="color:#eb2f06">RECORDATORIO VALIDACION ORDENES SANCOR SALUD</h3></a>
                                <br>
                                <img src="assets/img/NovedadesOS/SancorSalud/072019/SancorSalud06-09-2021.jpeg">
                                    <br>                                        
                                    <br>        
                                    <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="https://autogestionprestadores.sancorsalud.com.ar/login-genexus" target="_blank"><span><i class="fa fa-check-circle"></i></span> - Link Página Autogestión Prestadores OBRA SOCIAL SANCOR SALUD </a>
                                        </li>
                                    </ul>    
                                    </div>    
                                <br>
                                <p>Atte. Comisión Directiva  </p>  
                                <br>
                                </blockquote>
                                


                                <div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 13 de Agosto, 2021
                                </div>                                
                                <blockquote>
                                <!-- <img src="assets/img/logoBase.png" width="30%" height="30%" alt="Thumb">  -->
                                <img src="assets/img/banner/ValidaOrdenOsep.jpg">
                                <br>
                                <br>
                                <h3 style="color:#eb2f06">RECORDATORIO VALIDACION ORDENES OSEP</h3>
                                <br>
                                <p>Estimados socios:</p>
                                <br>
                                    <p>Recordar la vigencia del nuevo sistema de validación online de OSEP (obra social de empleados públicos).</p>
                                    <p>Durante el periodo de Septiembre-Octubre de 2020 fue a modo de prueba, siendo de carácter obligatorio a partir del 01 de Noviembre de 2020.</p>
                                    <p>Puntos a tener en cuenta:</p> 

                                    <p>- Las órdenes se validan on line en el momento de la atención del paciente.</p>
                                    <p>- Orden validada se presenta en el mes que se consumió.</p>
                                    <p>- Osep no pagará órdenes presentadas SIN VALIDAR NI CONSUMIR</p>
                                    <p>- OSEP no pagará órdenes presentadas fuera del mes que fueron validadas.</p>
                                    <p>- Normas vigentes desde que se puso en Vigencia la resolución anteriormente comunicada</p>
                                    <br>
                                    <h4><p>Estimado socio si necesita capacitación sobre el tema no dude en consultarnos</p></h4> 

                                    <!-- <p>Aquellas órdenes que no sean validadas durante el mes no podrán ser procesadas posteriormente en la facturación. </p> -->
                                    <!-- <p>Las órdenes validadas en el mes de atención del paciente se presentan ese mes. No se reciben de meses anteriores.</p> -->
                                    <br>        
                                <div>
                                  <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/OSEPRESOLUCIONVALIDACION.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>    	
                                </div>   
                                <p>Atte. Comisión Directiva  </p>  
                                <br>
                                </blockquote>

                                <div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 02 de Julio, 2021
                                </div>                                
                                <blockquote>
                                <img src="assets/img/logoBase.png" width="30%" height="30%" alt="Thumb"> 
                                <br>
                                <h3>Nuevo Seguro de Salud de Alto Costo</h3>   
                                <br>
                                <p>Estimados socios:</p>
                                <br>
                                <p>Nos dirigimos a Uds., con el fin de poner en vuestro conocimiento  que se rescindió el contrato  con Bco. Galicia por prestaciones de alta complejidad  por brindar una cobertura deficiente.
                                A  los fines de que nuestros asociados estén protegidos en caso de enfermedades y / o cirugías  de alta complejidad se contrató con la Empresa Río Uruguay Seguros ( RUS) el  “·Seguro de Salud de Alto Costo “  que cubre únicamente al Titular . La prima que se abona  mensualmente para gozar de este beneficio es de $ 122,85.-
                                En caso de que el Titular quiera incorporar a su familia primaria , deberá abonar dicha suma por cada miembro familiar que desee incrporar
                                Para mayor información podrá concurrir a nuestra Institución donde será asesorado adecuadamente.
                                Cordialmente</p>
                                <br>
                                <p>Comisión Directiva  </p>  
                                 </blockquote>


                                <!-- <blockquote>
                                <div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 10 de Abril, 2021
                                </div>
                                    <p>PEÑA TANGO/FOLC. - Club Médico de Catamarca </p> 
									<img src="assets/img/club/Actividad10-04-2021.png" width="100%" height="100%" alt="Thumb">
                                </blockquote> -->
                                <!-- <blockquote>
                                <h3 class="text-primary">DIA INTERNACIONAL DE LA MUJER MEDICA</h3>
                                <br>
                                <p>Hoy 11 de Febrero se conmemora el Día Internacional de la Mujer Médica, en honor a Elizabeth Blackwell (1821-1910) quien fue una médica británica, la primera mujer en recibir un título médico en los Estados Unidos y la primera mujer en el Registro Médico del Consejo Médico General.</p>
                                <br>
                                <p>Su interés por la medicina surgió después de que una amiga se enfermara y comentara que, si una doctora la hubiera atendido, tal vez no habría sufrido tanto. Lo que la motivo a postularse para las facultades de medicina e inmediatamente comenzó a soportar el prejuicio contra su sexo que persistiría durante toda su carrera. Fue rechazada en todas las facultades de medicina a las que postuló, excepto en Geneva Medical College, en el que los estudiantes varones votaron sobre su aceptación y se convirtió en la primera mujer en asistir a una escuela de medicina en los Estados Unidos.</p>
                                <br>
                                <p>En 1849 publicó su tesis sobre la fiebre tifoidea en el Buffalo Medical Journal, poco después de graduarse, fue el primer artículo médico publicado por una estudiante en los Estados Unidos.</p>
                                <br>
                                <p>
También fundó la Enfermería para Mujeres y Niños de Nueva York en 1857 y comenzó a dar conferencias al público femenino sobre la importancia de educar a las niñas. También desempeñó un papel importante durante la Guerra Civil estadounidense organizando enfermeras.
Tanto en Estados Unidos como en Inglaterra fue impulsora de la educación de la mujer en medicina. Sus contribuciones siguen siendo celebradas con la medalla Elizabeth Blackwell, que cada año se otorga a una mujer que haya contribuido significativamente en la promoción de la mujer en la medicina.</p>
                                <br>    
								<img src="assets/img/noticias/diam.jpg" width="100%" height="300px" alt="Thumb">
                                </blockquote> -->


                                <!-- <h3 class="text-primary"><i class="fas fa-medal fa-2x"></i>SOCIOS QUE RECIBEN LA MEDALLA RECORDATORIA POR SUS 25 AÑOS EN EL EJERCICIO DE LA PROFESION</h3>
                                <blockquote>
                                •	Dra. AGÚERO CARMEN EUGENIA <br>
                                •	Dra. BARROS EMILCE ADRIANA <br>
                                •	Dr. BRIZUELA BARROS GUILLEMO JOSE <br>
                                •	Dra. BENITEZ  CLAUDIA MARIELA <br>
                                •	Dra. CONTRERAS MARIA MARCELA DEL VALLE <br>
                                •	Dra. FERREYRA JULIA ISOLINA <br>
                                •	Dra. GISBERT CECILIA MARIA <br>
                                •	Dr. HALISKA WENCESLAO <br>
                                •	Dra. IBAÑEZ MAITE MARIA <br>
                                •	Dr. IANNA HERNAN ANIBAL <br>
                                •	Dr. MARTINEZ SALAS AUGUSTO MARCELO <br>
                                •	Dr. ORBE BARDALES ITALO MIGUEL <br>
                                •	Dr. PEREYRA CARLOS RAFAEL <br>
                                •	Dra. PIGNATA ANALIA BEATRIZ <br>
                                •	Dr. MAURICIO PORTO CARRERO LEYTER  <br>
                                •	Dra. ROJAS PATRICIA BEATRIZ <br>
                                •	Dra. SORIA ANALIA ALEJANDRA <br>
                                •	Dr. SALDAÑA PADILLA JUAN ANTONIO <br>
                                •	Dr. TEJERINA FERNANDO LUIS <br>
                                •	Dr. AVILA SERGIO ERNESTO <br>

                                </blockquote>

                                <h3 class="text-primary"><i class="fas fa-medal fa-2x"></i>SOCIOS QUE RECIBEN LA MEDALLA POR LOS 50 AÑOS EN EL EJERCICIO DE LA PROFESION</h3>
                                <blockquote>
                                •	Dr. AGAÑARAZ PONESA EDUARDO JORGE <br>
                                •	Dr. AVILA NICOLAS VICTOR <br>
                                •	Dr. CEBLLOS DECO RUBELINDO <br>
                                •	Dra. AMARFIL HILDA AZUCENA <br>
                                •	Dr. LEIVA MIGEL ALBERTO <br>
                                •	Dr. NIEVA LUIS RODOLFO <br>
                                •	Dr. SAMEDY JEAN  CLAUDE <br>
                                •	Dr VALDEZ NELSON  TOMAS <br>
                                •	Dr. ZURITA LUIS ANGEL <br>
                                </blockquote>     -->

 
                                <!-- <h3>Estimados Socios/as PRESENTACION DE FACTURACION</h3>
								<div class="date">
                                        <i class="fas fa-calendar-alt" style="color:tomato"> </i> Periodo Agosto 2020 
                                </div>
								<blockquote>
                                <p>
                                Por razones de público conocimiento y ante la situación de emergencia sanitaria creada por el COVID-19, les comunicamos que el proceso de RECEPCION de facturación para el periodo AGOSTO 2020 será exclusivamente en nuestra sede central del Círculo Medico de Catamarca, Hipólito Irigoyen 1233 según el siguiente detalle:
                                </p>
                                <br>
                                <p>
                                MEDICOS DEL VALLE CENTRAL (CAPITAL – VALLE VIEJO – FM ESQUIU)
                                <br>    
                                Martes 01/09/2020 hasta el Miércoles 02/09/2020 Horario: 06:30 a 17:00 horas
                                <br>
                                MEDICOS DEL INTERIOR
                                <br>
                                Martes 01/09/2020 
                                Miércoles 02/09/2020
                                Horario: 06:30 a 17:00 horas
                                <br>
                                Jueves 03/09/2020
                                HORARIO: 06:30 a 13:30 horas
                                </p>
                                <br>
                                <p>Le recordamos que ante necesidad de realizar cualquier otro trámite, lo podrá gestionar a través de los correos electrónicas de los distintos sectores ya informados. 
                                Esperamos contar con vuestra colaboración y comprensión por la situación que nos toca afrontar. </p>
                                <br>
                                    ¡Muchas gracias! - COMISION DIRECTIVA
                                </blockquote>		

								<h3>CIRCULO MÉDICO DE CATAMARCA - A LA OPINIÓN PÚBLICA</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 24 de Agosto, 2020
                                </div>		
                                <blockquote>
                                Si no visualiza el pdf haga clic en: 
                                <input type="button" value="Recargar PDF" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>
                                    <p>
                                    <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/nuevo/assets/img/noticias/solicitada.pdf&embedded=true" style="height:300px;" frameborder="0" width="100%" height="100%"> </iframe>    	
                                    </p> 
                                </blockquote>
                                <p> -->
                                <div class="sidebar-item gallery widgets" style="background-color:#30336b" id="sobratitulo">
                                    <img src="assets/img/banner/ValidaOrdenOsep.jpg">
                                </div>
                                <br>        
                                <h4 style="color:#eb2f06">Nuevo Sistema de Validación online OSEP</h4>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:#1e3799"></i> 03 de Septiembre, 2020
                                </div>
								<blockquote>
                                    <p>Informa a sus Socios/as la vigencia del nuevo sistema de validación online de OSEP (obra social de empleados públicos).</p>
                                    <p>Durante el periodo de Septiembre y Octubre 2020 será a modo de prueba, siendo de carácter obligatorio a partir del 01 de Noviembre de 2020.</p>
                                    <p>Aquellas órdenes que no sean validadas durante el mes no podrán ser procesadas posteriormente en la facturación. </p>
                                    <br>        
                                    <p style="color:green"> QUE TIPO DE ORDENES DEBEN VALIDARSE?</p>       
                                    <li>Las órdenes emitidas en farmacias y delegaciones de OSEP.</li>
                                    <br>
                                    <p style="color:#eb2f06"> ORDENES QUE NO DEBEN VALIDARSE</p>
                                    <li>Ordenes generadas en su Posnet</li>
                                    <li>Ordenes manuales y/o chequeras</li>
                                    <br>
                                    <p style="color:#eb2f06"> ¡¡ IMPORTANTE !!</p>
                                    <li>Enviar Foto legible de la orden</li>
                                    <li>Enviar nombre y matricula del médico solicitante</li>
                                    <br>
                                    <li>Las validaciones también  pueden ser realizadas por los Socios/as o por sus Secretarias,  entrando a la <a href="http://www.osep.gob.ar/osep/?page_id=1083" title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck">página Web del Osep</a></li>
                                    <li><a href="http://www.osep.gob.ar/osep/?page_id=1083" title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck"><i class="fas fa-user-plus fa-3x"></i>Validaci&oacuten Online OSEP</a></li>
                                    <br>
                                    <p>- RESOLUCION  O.S.E.P  Nº 8065 </p>    
                                <br>
                                <hr>        
                                <h4 style="color:#1e3799">Centros de Validación online Circulo Médico de Catamarca (CV C.M.C.)</h4>
                                <hr>    
                                <p>A partir del Lunes 07 de Septiembre, la Institución brinda a nuestros Socios/as el servicio de validación en tiempo real, para ello deben enviar una foto de la orden a los siguientes números, confirmándoles nuestros empleados que fue realizado correctamente.</p>
                                <br>
                                <img src="assets/img/banner/WhatsApp1.jpg">
                                <br>
                                  <p><h4 style="color:#1e3799">Escanea el código Qr y envía la orden a validar a nuestros centros de validación</h4></p>
                                <hr>        
                                <div class="row" id="fondodiv1">
                                    <div class="col-sm-3" style="text-align:center">
                                    <p><a href="https://api.whatsapp.com/send?&phone=543834905837&text=@Circulo CV1 - Centro Validación 1 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;">Centro de Validación 1</span></a></p>
                                    <img src='https://chart.googleapis.com/chart?cht=qr&chl=https%3A%2F%2Fapi.whatsapp.com%2Fsend%3F%26phone%3D543834905837%26text%3D%40Circulo%2520CV1%2520-%2520Centro%2520Validaci%25C3%25B3n%25201%2520Cirulo%2520M%25C3%25A9dico%3A&chs=180x180&choe=UTF-8&chld=L|2' rel='nofollow' alt='qr code'><a href='https://www.qr-code-generator.com' border='0' style='cursor:default'  rel='nofollow' target="_blanck"></a>
                                    .
                                    </div>
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905837&text=@Circulo CV1 - Centro Validación 1 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-laptop fa-3x"></i><br>Accede desde tu PC a <br> WhatsApp Web</span></a></div>
                                    
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905837&text=@Circulo CV1 - Centro Validación 1 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>Accede desde tu Celular a <br> WhatsApp <br> 3834 - 905837</span></a></div>

                                    <!-- <div class="col-sm-3" style="text-align:center" style="color:white;" ><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>3834 - 905837</span></div> -->
                                    <div class="col-sm-3" style="text-align:center"><span style="color: white;"><br><i class="fas fa-clock fa-3x"></i><br>De 7 a 13 hs.</span></div>
                                </div>
                                <br>
                                <hr>
                                <div class="row" id="fondodiv2">
                                    <div class="col-sm-3" style="text-align:center">
                                    <p><a href="https://api.whatsapp.com/send?&phone=543834905801&text=@Circulo CV2 - Centro Validación 2 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;">Centro de Validación 2</span></a></p>
                                    <img src='https://chart.googleapis.com/chart?cht=qr&chl=https%3A%2F%2Fapi.whatsapp.com%2Fsend%3F%26phone%3D543834905801%26text%3D%40Circulo%2520CV2%2520-%2520Centro%2520Validaci%25C3%25B3n%25202%2520Cirulo%2520M%25C3%25A9dico%3A&chs=180x180&choe=UTF-8&chld=L|2' alt='qr code'><a href='https://www.qr-code-generator.com' border='0' style='cursor:default'  rel='nofollow' target="_blanck"></a>                                    
                                    .
                                    </div>
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905801&text=@Circulo CV2 - Centro Validación 2 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-laptop fa-3x"></i><br>Accede desde tu PC a <br> WhatsApp Web</span></a></div>
                                    
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905801&text=@Circulo CV2 - Centro Validación 2 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>Accede desde tu Celular a <br> WhatsApp <br> 3834 - 905801</span></a></div>

                                    <!-- <div class="col-sm-3" style="text-align:center"><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>3834 - 905801</span></div> -->
                                    <div class="col-sm-3" style="text-align:center"><span style="color: white;"><br><i class="fas fa-clock fa-3x"></i><br>De 11 a 18 hs.</span></div>
                                </div>
                                <br>        
                                <br>

                                <div class="row" id="fondodiv3">
                                    <div class="col-sm-3" style="text-align:center">
                                    <p><a href="https://api.whatsapp.com/send?&phone=543834905909&text=@Circulo CV3 - Centro Validación 3 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;">Centro de Validación 3</span></a></p>
                                    <!-- <img src='https://chart.googleapis.com/chart?cht=qr&chl=https%3A%2F%2Fapi.whatsapp.com%2Fsend%3F%26phone%3D543834905909%26text%3D%40Circulo%2520CV3%2520-%2520Centro%2520Validaci%25C3%25B3n%25202%2520Cirulo%2520M%25C3%25A9dico%3A&chs=180x180&choe=UTF-8&chld=L|2' alt='qr code'><a href='https://www.qr-code-generator.com' border='0' style='cursor:default'  rel='nofollow' target="_blanck"></a>                                     -->

                                    <img src='https://chart.googleapis.com/chart?cht=qr&chl=https%3A%2F%2Fapi.whatsapp.com%2Fsend%3F%26phone%3D543834905909%26text%3D%40Circulo%2520CV3%2520-%2520Centro%2520Validaci%25C3%25B3n%25203%2520Cirulo%2520M%25C3%25A9dico%3A&chs=180x180&choe=UTF-8&chld=L|2' alt='qr code'><a href='https://es.qr-code-generator.com/' border='0' style='cursor:default'  rel='nofollow' target="_blanck"></a>                                    
                                    .
                                    </div>
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905909&text=@Circulo CV3 - Centro Validación 3 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-laptop fa-3x"></i><br>Accede desde tu PC a <br> WhatsApp Web</span></a></div>
                                    <div class="col-sm-3" style="text-align:center"><a href="https://api.whatsapp.com/send?&phone=543834905909&text=@Circulo CV3 - Centro Validación 3 Cirulo Médico:" class="text-primary-hover" target="_blanck"><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>Accede desde tu Celular a <br> WhatsApp <br> 3834 - 905909</span></a></div>
                                    <!-- <div class="col-sm-3" style="text-align:center"><span style="color: white;"><br><i class="fas fa-mobile-alt fa-3x"></i><br>3834 - 905909</span></div> -->
                                    <div class="col-sm-3" style="text-align:center"><span style="color: white;"><br><i class="fas fa-clock fa-3x"></i><br>De 14 a 21 hs.</span></div>
                                </div>
                                <br>        
                                <br>

                                <div class="item">
                                    <div class="thumb">
                                        <i class="fas fa-video fa-2x"></i>
                                        <a href="blog-single-right-sidebar.html"><h3> Ver video explicativo método validación orden OSEP</h3></a>
                                        
                                    </div>
                                </div>        

                                <div class="embed-responsive embed-responsive-16by9">
                                    <div style="align:center">
                                        <!-- <embed src="assets/img/banner/ValidoOrdenOsep.mp4"> -->
                                        <embed src="http://www.cirmedcat.org.ar/assets/img/banner/Videovalidaosep.mp4" autostart="1">
                                        <div>
                                            
                                        </div>
                                        
                                    </div>
                                </div>	

                                </blockquote>

                                <h3>REUNION INTER INSTITUCIONAL</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 30 de Septiembre, 2020
                                </div>
								<blockquote>
                                <div>
                                  <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/COMUNICADODEACTIVIDADES INTER INSTITUCIONALES30092020.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>    	
                                </div>   
                                
                                </blockquote>

                                <h3>REUNION INSTITUCIONAL</h3>
								<div class="date">
                                    <i class="fas fa-calendar-alt" style="color:tomato"></i> 06 de Agosto, 2020
                                </div>
								<blockquote>
                                <p>El día Jueves 06 de Agosto del corriente año, se reunieron Círculo Médico de Catamarca con PAMI delegación Catamarca, con la presencia de la Dra. Silvia Adriana Lopez, en la Coordinación Médica y su equipo; estando presente el Presidente de la Institución Dr. Varela, Edgardo, Dr. Correa, Gabriel Secretario General, Dra. Andrada, Marina, Secretaria de Sanidad, Dr. Tapia, Carlos, Secretario de Hacienda y el Dr. Barrionuevo, Carlos, Secretario de Extensión Cultural, Actas, Prensa y Difusión.</p>
                                <br>
                                <p>• Se analizaron temas Prestacionales y de Cobertura, en el marco de mejora del convenio de la Obra Social con el Círculo Médico.</p>
                                <p>• Renovando el compromiso de trabajo conjunto y en equipo.</p>
                                <br>    
                                <p>Comisión Directiva</p>
                                <br>
								<img src="assets/img/comision/reunion06-08-2020.jpg" width="100%" height="300px" alt="Thumb">
                                </blockquote>
								
                                <!-- Start Post Tag s-->
			                        <!-- Pagination -->
									<br>
			                        <div class="row">
			                            <div class="col-md-12 pagi-area">
			                                <nav aria-label="navigation">
			                                    <ul class="pagination">
			                                        <li><a href="index.php"><i class="fas fa-angle-double-left"></i></a></li>
			                                        <li class="active"><a href="index.php">1</a></li>
			                                        <li><a href="noticias.php">2</a></li>
			                                        <!-- <li><a href="#">3</a></li> -->
			                                        <li><a href="noticias.php"><i class="fas fa-angle-double-right"></i></a></li>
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