<!DOCTYPE html>
<html lang="en">

<head>
    <?php
	    include('titulo.php');
	?>
    <!-- Inicio Para Facebook -->
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_ES/sdk.js#xfbml=1&version=v7.0"
        nonce="UBGj8ikU"></script>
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
    .scrollWrapper {
        width: auto;
        height: 300px;
        overflow: hidden;
        border: 2px solid #2c3e50;
        font-family: Arial;
        font-size: 14px;
        color: tomato;
        -o-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        -moz-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        -webkit-box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.7);
    }

    .scrollTitle {
        background-color: #8e44ad;
        color: #fff;
        padding: 10px;
        font-weight: bold;
        text-align: center;
    }

    #scroll {
        position: relative;
        width: auto;
        margin: 1px;
        z-index: -1;
        padding: 5px;
    }

    #scroll .title {
        font-weight: bold;
        margin-top: 20px;
    }

    #fondodiv1 {
        background: rgba(58, 107, 207, 1);
        background: -moz-linear-gradient(left, rgba(58, 107, 207, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -webkit-gradient(left top, right top, color-stop(0%, rgba(58, 107, 207, 1)), color-stop(66%, rgba(117, 189, 209, 1)), color-stop(100%, rgba(147, 206, 222, 1)));
        background: -webkit-linear-gradient(left, rgba(58, 107, 207, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -o-linear-gradient(left, rgba(58, 107, 207, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -ms-linear-gradient(left, rgba(58, 107, 207, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: linear-gradient(to right, rgba(58, 107, 207, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#3a6bcf', endColorstr='#93cede', GradientType=1);


        border-radius: 10px 10px 10px 10px;
        -moz-border-radius: 10px 10px 10px 10px;
        -webkit-border-radius: 10px 10px 10px 10px;
        border: 0px solid #000000;

        -webkit-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
    }

    #fondodiv2 {
        background: rgba(27, 77, 179, 1);
        background: -moz-linear-gradient(left, rgba(27, 77, 179, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -webkit-gradient(left top, right top, color-stop(0%, rgba(27, 77, 179, 1)), color-stop(66%, rgba(117, 189, 209, 1)), color-stop(100%, rgba(147, 206, 222, 1)));
        background: -webkit-linear-gradient(left, rgba(27, 77, 179, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -o-linear-gradient(left, rgba(27, 77, 179, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -ms-linear-gradient(left, rgba(27, 77, 179, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: linear-gradient(to right, rgba(27, 77, 179, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#1b4db3', endColorstr='#93cede', GradientType=1);


        border-radius: 10px 10px 10px 10px;
        -moz-border-radius: 10px 10px 10px 10px;
        -webkit-border-radius: 10px 10px 10px 10px;
        border: 0px solid #000000;

        -webkit-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
    }

    #fondodiv3 {
        background: rgba(8, 50, 135, 1);
        background: -moz-linear-gradient(left, rgba(8, 50, 135, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -webkit-gradient(left top, right top, color-stop(0%, rgba(8, 50, 135, 1)), color-stop(66%, rgba(117, 189, 209, 1)), color-stop(100%, rgba(147, 206, 222, 1)));
        background: -webkit-linear-gradient(left, rgba(8, 50, 135, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -o-linear-gradient(left, rgba(8, 50, 135, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: -ms-linear-gradient(left, rgba(8, 50, 135, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        background: linear-gradient(to right, rgba(8, 50, 135, 1) 0%, rgba(117, 189, 209, 1) 66%, rgba(147, 206, 222, 1) 100%);
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#083287', endColorstr='#93cede', GradientType=1);

        border-radius: 10px 10px 10px 10px;
        -moz-border-radius: 10px 10px 10px 10px;
        -webkit-border-radius: 10px 10px 10px 10px;
        border: 0px solid #000000;

        -webkit-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
        box-shadow: 7px 7px 5px 0px rgba(0, 0, 0, 0.75);
    }

    #sobratitulo {
        -webkit-box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
        -moz-box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
        box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
    }

    table.dataTable thead {
        /*background-color:#ff851b;
    color:#fff;*/
        background-color: #455a64;
        color: azure;

        font-size: 12px;
    }

    table.dataTable tbody {
        /*background-color:#d2d6de;
    color:#111111;*/
        font-size: 12px;
    }

    table.dataTable tfoot {
        /*background-color:#ff851b;
    color:#fff;*/
        background-color: #455a64;
        color: azure;
        font-size: 12px;
    }

    table1.dataTable thead {
        background-color: #f56954;
        color: #fff;
        font-size: 12px;
    }

    table1.dataTable tbody {
        background-color: #d2d6de;
        color: #111111;
        font-size: 12px;
    }

    table1.dataTable tfoot {
        background-color: #f56954;
        color: #fff;
        font-size: 12px;

    }

    .table1 thead,
    .table tfoot {
        background-color: #455a64;
        color: azure;
    }



    #tablesorteos thead {
        /*background-color:#ff851b;
    color:#fff;*/
        background-color: #455a64;
        color: azure;

        font-size: 12px;
    }



    .boton1 {
        display: block;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin: 5px;
        border: 1px solid #ffff;
        padding: 10px;
        text-align: center;
        background-color: #00ac00;
        color: #fff;

    }

    .boton2 {
        display: block;
        width: 50px;
        height: 50px;
        border-radius: 10%;
        margin: 5px;
        padding: 5px;
        border: 1px solid #ffff;
        text-align: center;
        background-color: #ff5B00;
        /*#ffc107;*/
        color: #fff;
    }

    .botonganador {
        border: 1px solid #ffff;
        -moz-border-radius: 7px;
        -webkit-border-radius: 7px;
        padding: 10px;
        background-color: #7c69ef;

    }

    .botonpremio {
        border: 1px solid #ffff;
        -moz-border-radius: 7px;
        -webkit-border-radius: 7px;
        padding: 10px;
        background-color: #7c69ef;

    }

    .jumbotron {
        background-color: #f0fcfb;
        padding: 5px;
    }

    .jumbotron:hover .imagedir {
        -webkit-transform: scale(1.3);
        transform: scale(1.3);
    }

    .jumbotron {
        overflow: hidden;
    }

    .letras {
        font-size: 12px;
    }

    p {
    color: #282828;
    line-height: 26px;
    margin: 0 0 1px;
    text-transform: none;
    font-weight: 400;
    }

    .bg-info {
    background-color: #8e9fa7;
    } 

    .cajarifa{
        -webkit-box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);
        -moz-box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);
        box-shadow: 10px 10px 5px 0px rgba(0,0,0,0.75);
    }

    .coloricono:hover{
        color: #5dade2;
    }

    </style>

    <script type="text/javascript">
    var scrollspeed = 1;
    var speedjump = 30;
    var startdelay = 2;
    var topspace = -10;
    var frameheight = 100;
    current = scrollspeed;

    /**
     * Inicio del scroll
     * Esta función es llamada en el body de la pagina.
     * Tiene que recibir el id del scroll
     */
    function scrollStart() {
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
        if (parseInt(dataobj.style.top) < alturaNoticias * (-1)) {
            dataobj.style.top = frameheight + 'px';
            setTimeout("scrolling()", 0);
        } else {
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

                <!--<div class="item active bg-fixed" style="background-image: url(assets/img/diadelmedico/2024/005diamedico.jpg);">-->
                <div class="item active bg-fixed" style="background-image: url(assets/img/banner/005.jpg);">
                <!--<div class="item active bg-fixed" style="background-image: url(assets/img/banner/005Navidad.jpg);">-->
                    <div class="box-table">
                        <div class="box-cell">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="content">
                                            <!-- Titulo Principal -->
                                           <h1 data-animation="animated slideInLeft">Bienvenido a nuestro sitio web
                                            </h1>
                                            <p data-animation="animated slideInUp">
                                                Aqui encotrar&aacute todas las novedades sobre nuesta Instituci&oacuten,
                                                <br> como as&iacute tambi&eacuten todo lo relacionado a distintos temas
                                                y &aacutereas que administramos.
                                            </p>


                                            <!--<h1 data-animation="animated slideInLeft" style="color:white" text-shadow="2px 2px 2px blue" >
											FELIZ NAVIDAD Y <br> PROSPERO AÑO NUEVO</h1>
											<p data-animation="animated slideInUp" style="color:white">
											Les desea Círculo Médico de Catamarca... <br> Comisión Directiva.
											</p>-->



                                            <!--<h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2>-->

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
                <!--<div class="item bg-fixed" style="background-image: url(assets/img/banner/006Navidad.jpg);">-->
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
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md"
                                                href="http://autogestioncmcat.org.ar" target="_blank"
                                                title="Ingreso Autogestión">Ingrese aqu&iacute</a>

                                            <!--<h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2>--> 

                                            <!--<h1 data-animation="animated slideInLeft" style="color:white" text-shadow="2px 2px 2px blue" >
                                            FELIZ NAVIDAD Y <br> PROSPERO AÑO NUEVO</h1>
											<p data-animation="animated slideInUp" style="color:white">
											Les desea Círculo Médico de Catamarca... <br> Comisión Directiva.
											</p>-->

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
                                            <h1 data-animation="animated slideInDown">Estados Obras Sociales</h1>
                                            <p data-animation="animated slideInUp">
                                                Convenios y estado de pagos Obras Sociales
                                            </p>
                                            <a data-animation="animated slideInUp" class="btn btn-theme effect btn-md"
                                                href="pagososcmc.php"
                                                title="Accesos Directos Estados Obras Sociales">Ingrese aqu&iacute</a>
                                            <!--<h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2>--> 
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
                                            <h1 data-animation="animated slideInDown">Beneficios para nuestros Socios
                                            </h1>
                                            <p data-animation="animated slideInUp">
                                                <!-- Beneficios con que cuentan nuestros Socios -->
                                                <br>
                                                <a data-animation="animated slideInUp"
                                                    class="btn btn-theme effect btn-md"
                                                    href="beneficiossocioscmc.php">Ver Beneficios</a>
                                            <!--<h1 data-animation="animated slideInDown">3 DE DICIEMBRE DÍA DEL MÉDICO</h1>
                                            <h2 data-animation="animated slideInLeft">Comisión Directiva saluda a todos sus socios en su día</h2>--> 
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
    <div class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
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
                                    <div style="margin-left: 10px">
                                        <h4>Ir a:</h4>
                                    </div>
                                </div>

                            </li>

                            <li>
                                <a href="http://autogestioncmcat.org.ar" target="_blank" title="Ingreso Autogestión"><i
                                        class="fas fa-user-circle fa-3x"></i>Autogestión</a>
                            </li>

                            <li>
                                <a href="socios.php" title="Accesos Directos Atención al Socio"><i
                                        class="fas fa-user-circle fa-3x"></i>Socios</a>
                            </li>

                            <li>
                                <a href="https://www.osep.gob.ar/osep/?page_id=3312"
                                    title="Accesos Directos Validaci&oacuten Online OSEP" target="_blanck"><i
                                        class="fas fa-chevron-circle-down fa-3x"></i>Validación Online OSEP</a>
                            </li>

                            <li>
                                <a href="http://18.190.101.122" target="_blank"
                                    title="Ingreso Sistema Control Validaciones OSEP" target="_blanck"><i
                                        class="fas fa-user-plus fa-3x"></i>S. Control Validaciones OSEP</a>
                            </li>

                            <!--<li>
                                <a href="#ac1" title="Accesos Directos Ultimas Noticias"><i class="fas fa-user-circle fa-3x"></i>Noticias</a>
                            </li>-->

                            <!-- <li>
                                <a href="https://cmconline.myddoc.com/login/main" title="Accesos Directos Consultorio M&eacutedico Online" target="_blank"><i class="fas fa-users fa-3x"></i>Consultorio M&eacutedico Online</a>
                            </li> -->
                            <li>
                                <a href="contact.php" title="Contactos"><i
                                        class="fas fa-user-circle fa-3x"></i>Contactos</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Start Blog
    ============================================= -->
    <br>
    <!--------------------INICIO  SORTEO-------------------------------->
    <!--<div class="container">
                    <div class="blog-content col-md-12">
                        <div class="item">

                     <blockquote style="border-left: 5px solid #66BB6A">
					 <h3 style="color:#1e3799">SORTEO CENA DIA DEL MEDICO 2024 - FELICITACIONES GANADORES</h3>
					    <?php
							// $servidor = "66.97.34.80";
							// $usuario = "siscmc18";
							// $password = "CNcirculo2018";
							// $basedato="cmc";
							// try {
							// $connect = new PDO("mysql:host=$servidor;dbname=$basedato", $usuario, $password);
							// $connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
							// echo "Conexión realizada Satisfactoriamente";
							// }

							// catch(PDOException $e)
							// {
							// echo "La conexión ha fallado: " . $e->getMessage();
							// }
						?>

                        <div class="table-responsive">
							<table id="tablesorteos" class="table table-bordered  display nowrap" cellspacing="0" width="100%">
								<thead>
					              <tr>
									<th>Premio</th>
									<th>Nro</th>
									<th>Ganador</th>
									<th>Premio</th>

					              </tr>

								</thead>
									 <tbody>
										<?php
	                                    // $sql="SELECT Sorteos.PremioNro, Sorteos.NroPremio, Sorteos.NombreGanador, PremiosRifa.DetallePremio
										// 		FROM Sorteos LEFT JOIN PremiosRifa ON Sorteos.PremioNro = PremiosRifa.PremioNro";
	                                    // $query = $connect -> prepare($sql);
	                                    // $query -> execute();
	                                    // while($result = $query->fetch(PDO::FETCH_OBJ)){
	                                    //          echo "<tr>
	                                    //          <td><button class='boton1'><h4 style='color: white'>".$result -> PremioNro."</h4></button></td>
										// 		 <td><button class='boton2'><h4 style='color: white'>".$result -> NroPremio."</h4></button></td>
	                                    //          <td><button class='botonganador'><h4 style='color: white'>".utf8_encode($result -> NombreGanador)."</h4></button></td>
										// 		 <td><button class='botonpremio'><h4 style='color: white'>".utf8_encode($result -> DetallePremio)."</h4></button></td>
	                                    //         </tr>";
	                                    //     };


										?>
									</tbody>

					        </table>
                        </div>
                    </blockquote>
                    <br>
                    <br>
                    <hr>
    </div>                                        
    </div>
    </div>-->
    <!-- Start Blog
					    ============================================= -->

    <!-- <div class="blog-area full-blog blog-standard full-blog default-padding">
					                <div class="blog-items">
					                    <div class="blog-content col-md-10 col-md-offset-1">
										                                <h3>
					                                    <a href="https://m.facebook.com/story.php?story_fbid=752499276913396&id=100064599915071&mibextid=Nif5oz" target="_blank" title="Galería Imagenes 2023">Galería Imagenes Fiesta Día del Médico 2023</a>
					                                </h3>
					                        <Single Item -->
    <!-- <div class="single-item item">
					                            <div class="thumb">
					                                <a href="https://m.facebook.com/story.php?story_fbid=752499276913396&id=100064599915071&mibextid=Nif5oz" target="_blank" title="Galería Imagenes 2023"><img src="assets/img/blog/v11.jpg" alt="Thumb"></a>
					                                <span class="post-formats"><i class="fas fa-image"></i></span>
					                            </div>
					                            <div class="info">
					                                <div class="cats">
					                                    <a href="https://m.facebook.com/story.php?story_fbid=752499276913396&id=100064599915071&mibextid=Nif5oz" target="_blank" title="Galería Imagenes 2023">Galeria</a>
					                                    <a href="https://m.facebook.com/story.php?story_fbid=752499276913396&id=100064599915071&mibextid=Nif5oz" target="_blank" title="Galería Imagenes 2023">Imagenes</a>
					                                </div>
					                                <p>
					                                    Postales del cierre de los festejos de la semana y Día del Médico, en la Gran Cena 2023 del pasado sábado 02 de Diciembre en el Club Médico La Carrera, con baile, animación y reconocimientos!
					                                </p>
					                                <div class="meta">
					                                    <ul>
					                                        <li><i class="fas fa-calendar-alt"></i> 02 Diciembre, 2023</li>
					                                    </ul>
					                                    <a href="https://m.facebook.com/story.php?story_fbid=752499276913396&id=100064599915071&mibextid=Nif5oz" target="_blank" title="Galería Imagenes 2023">Ver..</a>
					                                </div>
					                            </div>
					                        </div>
					                        < End Single Item -->
    <!-- </div>
					                </div> -->
    <!-- </div> -->
    <!-- End Blog -->

    <!--       <blockquote style="border-left: 5px solid #66BB6A">
                         <img src="assets/img/FLYER CENA FINAL.png" width="100%" height="100%" alt="Thumb">
                      </blockquote>
			                Start Faq -->
    <!--<br>
                        <h3><p style="color:#C42300">FE DE ERRATA</h3>
                        <br>-->
    <!--     <blockquote style="border-left: 5px solid #C42300">

                      <img src="assets/img/noticias/sorteo2023.jpeg" width="100%" height="100%" alt="Thumb">
                       <br>
                       <p>Atte.  Comisión Directiva CMC.</p>
                     </blockquote> -->
    <!--
				</div>
			</div>
		</div>
        <hr> -->

    <!---------------------------------------------------->
    <!-- <div class="blog-area single full-blog right-sidebar full-blog default-padding">
        <div class="container">
			<div class="row"> 
            <div class="col-md-6">
				<img src="assets/img/noticias/WhatsApp Image 2024-03-22 at 12.04.51.jpeg" width="70%" height="70%" alt="Thumb">
            </div>
            <div class="col-md-6">
                <img src="assets/img/noticias/WhatsApp Image 2024-03-22 at 12.04.50.jpeg" width="70%" height="70%" alt="Thumb">
			</div>				
			</div>
		</div>
	</div>	 -->
    <!--------------------FIN SORTEO-------------------------------->

    <!-- Start Services 
    ============================================= -->
    <!-- <div class="services-area bg-gray default-padding bottom-less"> -->

            <!-- <div class="container cajarifa bg-info">
                    <a href="http://autogestioncmcat.org.ar" target="_blank" title="Ingreso Autogestión">
                    


                    <div class="row text-center">  
                        <div class="col-md-12 p-5">
                        <br>    
                        <img src="assets/img/WhatsApp Image 2024-11-26 at 10.04.37.jpeg" width="500px" high="700px" alt="Actividades día del Médico">                             
                        <br>
                        <br>    
                        <h3 style="color:#ffff">- Estimado socio ud puede reservar su tarjeta para asado y cena, directamente desde su autogestión</h3>                     
                        </div>
                    </div>    
                    <div class="row">    
                        <div class="col-md-6">
                            <img src="assets/img/AsadoCMC2024.jpg" alt="Asado día del Médico"> 
                        </div>
                        <div class="col-md-6">
                            <img src="assets/img/INVITACION CENA DIA DEL MEDICO CMC_20241106_201335_0000.png" alt="Cena día del Médico">
                        </div>
                    </div> 
                    </a>
                    <div class="col-md-6">
                        <br>
                        <a href="#"> <img src="assets/img/WhatsApp Image 2024-10-01 at 13.16.11.jpeg" width="100%" high="100%" alt="Rifa 2024"> </a>
                    </div>

                    <div class="col-md-6">
                    <br>                        
                    <p><h4>Bases y Condiciones:</h4></p>
                    <p> 1. Bonos: Se emiten setecientos (700) bonos con dos números de cuatro (4) cifras cada uno, totalizando mil cuatrocientos números, desde el 0001 al 1400.</p>
                    <p> 2. Participación: Podrán participar de la presente médicos socios del Círculo Médico de Catamarca que a la fecha de adquisición de la rifa no posean saldo deudor.</p>
                    <p> 3. Valor: El costo del boleto es de $50.000, pudiendo ser abonado en un pago, o hasta en 3 cuotas (de $20.000, $15.000 y $15.000), las que serán descontadas por planilla de liquidación de honorarios. </p>
                    <p> 4. Plazo de participación:</p>
                    <p> La venta de rifas comenzará el 02 Octubre de 2024 y finalizará el 07 de diciembre de 2024.</p>
                    <p> 5. Sorteo: El sorteo se realizará el 07 de diciembre de 2024 en la cena de gala por el Día del Médico.
                            Los números de la rifa se sortearán de manera aleatoria, mediante supervisión y firma de
                            Escribano Público, iniciando a partir del 10mo. premio por orden decreciente hasta llegar al
                            1er premio. Los premios serán retirados de la sede del Círculo Médico de Catamarca dentro
                            del plazo de 30 días posteriores a la realización del sorteo. En caso de no ser retirados
                            los premios dentro del plazo antes mencionado, los mismos quedarán en propiedad del Círculo
                            Médico de Catamarca, sin derecho a reclamo alguno posterior. El resultado del sorteo es
                            inapelable.</p>
                    <p> 6. Premios:</p>
                    <div class="col-md-8">
                    <p> 1) Un (1) automóvil Toyota Yaris “0 km”.</p>
                    <p> 2) $2.000.000</p>
                    <p> 3) $1.000.000</p>
                    <p> 4) $700.000</p>
                    <p> 5) $600.000</p>
                    </div> 
                    <div class="col-md-4">
                    <p> 6) $500.000</p>
                    <p> 7) $500.000</p>
                    <p> 8) $500.000</p>
                    <p> 9) $500.000</p>
                    <p> 10) 500.000</p>
                    </div>     
                    <p> El primer premio no es canjeable por dinero u otro bien.</p>
                    <p> 7. Notificación al ganador: El ganador/a será notificado/a vía nota personal, correo electrónico y página web de la
                            Institución, debiendo responder dentro de los cinco (5) días hábiles para confirmar su
                            aceptación del premio.</p>
                    <p> 8. Condiciones adicionales: El premio se entrega a nombre del socio comprador de la rifa, quien deberá correr con los
                            gastos de inscripción del automotor a su nombre, debiendo iniciar los trámites dentro del
                            plazo de 5 días hábiles de la fecha del sorteo. Cualquier otro trámite posterior (cesión,
                            venta, donación) corre por cuenta de éste, con todos los gastos que represente. Los
                            ganadores autorizan la publicación en los medios de publicidad de la Institución.</p>
                    <p> 9. Jurisdicción: Las partes expresamente se someten a los tribunales ordinarios de la primera
                            circunscripción Judicial de la Provincia de Catamarca, renunciando expresamente al fuero
                            federal.</p>
                    <p> 10. Aceptación:</p>
                    <p> Al participar, los socios aceptan las presentes bases y condiciones.</p>
                    <br>
                    </div>
            </div>
            
            <br>
            <hr>  -->

    <!-- <hr>
    <div class="container">
    <div class="col-md-12">
        <img src="assets/img/club/WhatsApp Image 2025-02-11 at 14.20.08.jpeg" alt="Campamento de varano 2025">
    </div>
    </div> -->

    <div class="container">
    <a href="autoridades.php">   
    <div class="col-md-12">
        
        <img src="assets/img/autoridades/545922823_1231387352357917_2557357395056165731_n.jpg" alt="Autoridades">

    </div>
    <br>
    <div class="col-md-12">

        <img src="assets/img/autoridades/545714929_1231782718985047_4210499723241290050_n.jpg" alt="Autoridades">
    </div>    
    </a> 
    </div> 
    

    <hr>     
    <br>                                            
    <div class="services-area default-padding text-light  bottom-less shadow dark bg-fixed"
        style="background-image: url(assets/img/banner/16.jpg);">
        <div class="container">
            <div class="col-md-8 col-md-offset-2">
                <div class="site-heading text-center">
                    <h2>Accesos directos:</h2>
                    <!-- <p>
                            While mirth large of on front. Ye he greater related adapted proceed entered an. Through it examine express promise no. Past add size game cold girl off how old
                        </p> -->
                </div>
            </div>
            <div class="row">
                <div class="services-items item-cell">

                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="apps.php" title="Aplicación Moviles Android - iOS">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-report"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-phone" viewBox="0 0 16 16">
                                    <path d="M11 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1zM5 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2z"/>
                                    <path d="M8 14a1 1 0 1 0 0-2 1 1 0 0 0 0 2"/>
                                    </svg>
                                    <span>01</span>
                                </div>
                                <div class="info">
                                    <h4>Aplicación Moviles Android - iOS</h4>
                                    <p>
                                    <!-- <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-file-earmark-arrow-down" viewBox="0 0 16 16">
                                    <path d="M8.5 6.5a.5.5 0 0 0-1 0v3.793L6.354 9.146a.5.5 0 1 0-.708.708l2 2a.5.5 0 0 0 .708 0l2-2a.5.5 0 0 0-.708-.708L8.5 10.293z"/>
                                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                                    </svg> -->
                                    <!-- <p>Descarga la aplicación móvil para acceder a nuestros servicios de manera más rápida y segura</p> -->
                                    <img src="assets\img\App\AppCMC1.png" alt="">
                                    </p>
                                    Ver instrutivo instalación aquí...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->


                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="assets/img/NovedadesOS/LOTECMCV2.pdf" title="Haga clic para ver PDF" target="_blanck">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-report"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-file-earmark-check" viewBox="0 0 16 16">
                                    <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
                                    <path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2M9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"/>
                                    </svg>
                                    <span>02</span>
                                </div>
                                <div class="info">
                                    <h4>Ficha entrega Ordenes</h4>
                                    <p>
                                        <img src="assets/img/descargapdf.png">
                                    </p>
                                    Descargar aquí...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->

                    <!-- Single Item -->
                     <div class="col-md-4 col-sm-6 equal-height">
                        <a href="osvalidaciononline.php">
                        <div class="item coloricono">
                            <div class="icon">
                                <!-- <i class="flaticon-research"></i> -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-person-fill-check" viewBox="0 0 16 16">
                                <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m1.679-4.493-1.335 2.226a.75.75 0 0 1-1.174.144l-.774-.773a.5.5 0 0 1 .708-.708l.547.548 1.17-1.951a.5.5 0 1 1 .858.514M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
                                </svg>                                
                                <span>03</span>
                            </div>
                            <div class="info">
                                <h4>Validación online afiliados</h4>
                                <p>
                                    Obras sociales que requieren validación de afilaidos 
                                </p>
                                ver más...
                            </div>
                        </div>
                        </a>
                    </div> 
                    <!-- End Single Item -->                    

                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="pagososcmc.php">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-plan"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-calendar2-check" viewBox="0 0 16 16">
                                    <path d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                                    <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M2 2a1 1 0 0 0-1 1v11a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1z"/>
                                    <path d="M2.5 4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5H3a.5.5 0 0 1-.5-.5z"/>
                                    </svg>                                    
                                    <span>04</span>
                                </div>

                                <div class="info">
                                    <h4>Pagos - Estados Obras Sociales</h4>
                                    <p>
                                        Ver estado de los convenios con nuestra institución
                                    </p>
                                    leer más...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->


                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="novedadesobrassocialescmc.php">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-plan"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-chat-right-text" viewBox="0 0 16 16">
                                    <path d="M2 1a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1h9.586a2 2 0 0 1 1.414.586l2 2V2a1 1 0 0 0-1-1zm12-1a2 2 0 0 1 2 2v12.793a.5.5 0 0 1-.854.353l-2.853-2.853a1 1 0 0 0-.707-.293H2a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2z"/>
                                    <path d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5M3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6m0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
                                    </svg>                                    
                                    <span>05</span>
                                </div>

                                <div class="info">
                                    <h4>Novedades Obras Sociales</h4>
                                    <p>
                                        Ver información sobre el estado de convenios de obras sociales con nuestra institución
                                    </p>
                                    leer más...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->                    

                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="beneficiossocioscmc.php">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-research"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-person-lines-fill" viewBox="0 0 16 16">
                                    <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z"/>
                                    </svg>
                                    <span>06</span>
                                </div>

                                <div class="info">
                                    <h4>Beneficios Socios</h4>
                                    <p>
                                        A continuación se detalla los BENEFICIOS QUE BRINDA LA INSTITUCIÓN a sus asociados 
                                    </p>
                                    leer más...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->

                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="bolsatrabajo.php">
                            <div class="item coloricono">
                                <div class="icon">
                                    <i class="flaticon-plan"></i>
                                    <span>07</span>
                                </div>

                                <div class="info">
                                    <h4>Bolsa de Trabajo</h4>
                                    <p>
                                        Ver Ofertas laborales <br>
                                        ...
                                    </p>
                                    leer más...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->

                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="reglamentoscmc.php">
                            <div class="item coloricono">
                                <div class="icon">
                                    <!-- <i class="flaticon-research"></i> -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-journal-check" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M10.854 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 8.793l2.646-2.647a.5.5 0 0 1 .708 0"/>
                                    <path d="M3 0h10a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2v-1h1v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v1H1V2a2 2 0 0 1 2-2"/>
                                    <path d="M1 5v-.5a.5.5 0 0 1 1 0V5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0V8h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1zm0 3v-.5a.5.5 0 0 1 1 0v.5h.5a.5.5 0 0 1 0 1h-2a.5.5 0 0 1 0-1z"/>
                                    </svg>                                    
                                    <span>08</span>
                                </div>
                                <div class="info">
                                    <h4>Reglamentos</h4>
                                    <p>
                                        Ver Reglamenteos Institucionales
                                    </p>
                                    leer más...
                                </div>
                            </div>
                        </a>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="cursos.php">
                        <div class="item coloricono">
                            <div class="icon">
                                <!-- <i class="flaticon-research"></i> -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="46" height="46" fill="currentColor" class="bi bi-clipboard2-check" viewBox="0 0 16 16">
                                <path d="M9.5 0a.5.5 0 0 1 .5.5.5.5 0 0 0 .5.5.5.5 0 0 1 .5.5V2a.5.5 0 0 1-.5.5h-5A.5.5 0 0 1 5 2v-.5a.5.5 0 0 1 .5-.5.5.5 0 0 0 .5-.5.5.5 0 0 1 .5-.5z"/>
                                <path d="M3 2.5a.5.5 0 0 1 .5-.5H4a.5.5 0 0 0 0-1h-.5A1.5 1.5 0 0 0 2 2.5v12A1.5 1.5 0 0 0 3.5 16h9a1.5 1.5 0 0 0 1.5-1.5v-12A1.5 1.5 0 0 0 12.5 1H12a.5.5 0 0 0 0 1h.5a.5.5 0 0 1 .5.5v12a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5z"/>
                                <path d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
                                </svg>                                
                                <span>09</span>
                            </div>
                            <div class="info">
                                <h4>Cursos</h4>
                                <p>
                                    Consulte sobre los ultimos cursos 
                                </p>
                                    leer más...
                            </div>
                        </div>
                        </a>
                    </div>
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="guiaprofesionales.php">
                        <div class="item coloricono">
                            <div class="icon">
                                <!-- <i class="flaticon-graph"></i> -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-people" viewBox="0 0 16 16">
                                <path d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4"/>
                                </svg>
                                <span>10</span>
                            </div>
                            <div class="info">
                                <h4>Guía Profesionales Médicos</h4>
                                <p>
                                    Conocé nuestra guía de Profesionales 
                                </p>
                                ver guía...
                            </div>
                        </div>
                        </a>
                    </div> 
                    <!-- End Single Item -->                    
                    <!-- Single Item -->
                    <div class="col-md-4 col-sm-6 equal-height">
                        <a href="clinicaciudad.php">
                        <div class="item coloricono">
                            <div class="icon">
                                <!-- <i class="flaticon-graph"></i> -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="currentColor" class="bi bi-telephone" viewBox="0 0 16 16">
                                    <path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.6 17.6 0 0 0 4.168 6.608 17.6 17.6 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.68.68 0 0 0-.58-.122l-2.19.547a1.75 1.75 0 0 1-1.657-.459L5.482 8.062a1.75 1.75 0 0 1-.46-1.657l.548-2.19a.68.68 0 0 0-.122-.58zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
                                </svg>
                                <span>11</span>
                            </div>
                            <div class="info">
                                <h4>Clínica de la Ciudad</h4>
                                <p>
                                    Nueva línea telefónica 
                                </p>
                                leer más...
                            </div>
                        </div>
                        </a>
                    </div> 
                    <!-- End Single Item -->
                    <!-- Single Item -->
                    <!-- <div class="col-md-4 col-sm-6 equal-height">
                        <div class="item">
                            <div class="icon">
                                <i class="flaticon-research"></i>
                                <span>06</span>
                            </div>
                            <div class="info">
                                <h4>Report Analysis</h4>
                                <p>
                                    Guest tiled he quick by so these trees am. It announcing alteration at surrounded 
                                </p>
                                <a href="index.htm#">read more</a>
                            </div>
                        </div>
                    </div> -->
                    <!-- End Single Item -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Services -->
    <hr>
    <div class="blog-area single full-blog right-sidebar full-blog">
        <div class="container">
            <!-- <br>
            <div class="container cajarifa bg-info">
            <img src="assets/img/INVITACION CENA DIA DEL MEDICO CMC_20241106_201335_0000.png" alt="Curso">
                    <div class="col-md-6">
                        <br>
                        <a href="#"> <img src="assets/img/WhatsApp Image 2024-10-01 at 13.16.11.jpeg" width="100%" high="100%" alt="Rifa 2024"> </a>
                    </div>

                    <div class="col-md-6">
                    <br>                        
                    <p><h4>Bases y Condiciones:</h4></p>
                    <p> 1. Bonos: Se emiten setecientos (700) bonos con dos números de cuatro (4) cifras cada uno, totalizando mil cuatrocientos números, desde el 0001 al 1400.</p>
                    <p> 2. Participación: Podrán participar de la presente médicos socios del Círculo Médico de Catamarca que a la fecha de adquisición de la rifa no posean saldo deudor.</p>
                    <p> 3. Valor: El costo del boleto es de $50.000, pudiendo ser abonado en un pago, o hasta en 3 cuotas (de $20.000, $15.000 y $15.000), las que serán descontadas por planilla de liquidación de honorarios. </p>
                    <p> 4. Plazo de participación:</p>
                    <p> La venta de rifas comenzará el 02 Octubre de 2024 y finalizará el 07 de diciembre de 2024.</p>
                    <p> 5. Sorteo: El sorteo se realizará el 07 de diciembre de 2024 en la cena de gala por el Día del Médico.
                            Los números de la rifa se sortearán de manera aleatoria, mediante supervisión y firma de
                            Escribano Público, iniciando a partir del 10mo. premio por orden decreciente hasta llegar al
                            1er premio. Los premios serán retirados de la sede del Círculo Médico de Catamarca dentro
                            del plazo de 30 días posteriores a la realización del sorteo. En caso de no ser retirados
                            los premios dentro del plazo antes mencionado, los mismos quedarán en propiedad del Círculo
                            Médico de Catamarca, sin derecho a reclamo alguno posterior. El resultado del sorteo es
                            inapelable.</p>
                    <p> 6. Premios:</p>
                    <div class="col-md-8">
                    <p> 1) Un (1) automóvil Toyota Yaris “0 km”.</p>
                    <p> 2) $2.000.000</p>
                    <p> 3) $1.000.000</p>
                    <p> 4) $700.000</p>
                    <p> 5) $600.000</p>
                    </div> 
                    <div class="col-md-4">
                    <p> 6) $500.000</p>
                    <p> 7) $500.000</p>
                    <p> 8) $500.000</p>
                    <p> 9) $500.000</p>
                    <p> 10) 500.000</p>
                    </div>     
                    <p> El primer premio no es canjeable por dinero u otro bien.</p>
                    <p> 7. Notificación al ganador: El ganador/a será notificado/a vía nota personal, correo electrónico y página web de la
                            Institución, debiendo responder dentro de los cinco (5) días hábiles para confirmar su
                            aceptación del premio.</p>
                    <p> 8. Condiciones adicionales: El premio se entrega a nombre del socio comprador de la rifa, quien deberá correr con los
                            gastos de inscripción del automotor a su nombre, debiendo iniciar los trámites dentro del
                            plazo de 5 días hábiles de la fecha del sorteo. Cualquier otro trámite posterior (cesión,
                            venta, donación) corre por cuenta de éste, con todos los gastos que represente. Los
                            ganadores autorizan la publicación en los medios de publicidad de la Institución.</p>
                    <p> 9. Jurisdicción: Las partes expresamente se someten a los tribunales ordinarios de la primera
                            circunscripción Judicial de la Provincia de Catamarca, renunciando expresamente al fuero
                            federal.</p>
                    <p> 10. Aceptación:</p>
                    <p> Al participar, los socios aceptan las presentes bases y condiciones.</p>
                    <br>
                    </div>
            </div>
            
            <br> -->
            <!-- <div class="col-md-12 text-center p-4">
                <a href="http://https://mailchi.mp/nobleseguros/boletn-octubre-2024-envios-varios?e=dd160927ec" target="_blanck">                                            
                    <img src="assets/img/Noble.png" alt="Curso">
                </a>
                    <br>
                    <hr>                         
            </div> -->

            <br>
            <!-- End Faq -->
            <div class="row">
                <div class="blog-items">
                    <div class="blog-content col-md-8">
                        <div class="item">
                            <div class="row">


                                <div class="col-md-12 faq-area">

                                    <div class="heading">
                                        <h2>
                                            <p style="color:#1e3799">Sistema Validación Ordenes Osep
                                        </h2>
                                    </div>
                                    <div class="acd-items acd-arrow">
                                    <div class="panel-group symb" id="accordion">

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" style="background-color: #38761d">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac001" style="color: white">
                                                            <i class='fas fa-chevron-circle-right' style='font-size:24px;color: #xf138'></i>                                                            
                                                            - Video - Resolucuión OSEP instructivo OSEP RECETA DIGITAL 
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac001" class="panel-collapse collapse in">
                                                    <div class="panel-body">

                                                        <!-- <embed src="https://www.cirmedcat.org.ar/assets/img/NovedadesOS/Osep/OSEP NUEVA MODALIDAD DE COBRO ATRAVES DE MERCADO PAGO.mp4"
                                                        autostart="1" width="600px" height="400px"> -->
                                                            <a href="assets/img/NovedadesOS/Osep/RESOLUCION OSEP N° 414.pdf" target="_blank" rel="noopener noreferrer">
                                                                <img src="assets/img/descargapdf.png" alt="">        
                                                                <h4>(PDF) - Resolucuión OSEP Nro: RESOLUCION OSEP N° 414</h4>
                                                            </a>
                                                            <video width="100%" height="50%" controls>
                                                                <source src="assets/img/NovedadesOS/Osep/WhatsApp Video 2025-09-04 at 09.41.08.mp4" width="600px" height="400px">
                                                            </video>
                                                            <video width="100%" height="50%" controls>
                                                                <source src="assets/img/NovedadesOS/Osep/WhatsAppVideo 2025-09-0409418V1.mp4" width="600px" height="400px">
                                                            </video>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" style="background-color: #7f15ac">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac001" style="color: white">
                                                            <i class='fas fa-chevron-circle-right' style='font-size:24px;color: #xf138'></i>                                                            
                                                            - Video instructivo OSEP NUEVA MODALIDAD DE COBRO DE PRESTACIONES A TRAVÉS DE MERCADOPAGO
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac001" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <!-- <embed src="https://www.cirmedcat.org.ar/assets/img/NovedadesOS/Osep/OSEP NUEVA MODALIDAD DE COBRO ATRAVES DE MERCADO PAGO.mp4"
                                                        autostart="1" width="600px" height="400px"> -->

                                                            <video width="100%" height="50%" controls>
                                                                <source src="https://www.cirmedcat.org.ar/assets/img/NovedadesOS/Osep/OSEP NUEVA MODALIDAD DE COBRO ATRAVES DE MERCADO PAGO.mp4" width="600px" height="400px">
                                                            </video>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" style="background-color: #00B9FF">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac01" style="color: white">
                                                            <i class='fas fa-chevron-circle-right' style='font-size:24px;color: #xf138'></i>                                                            
                                                            - Resolucuión OSEP Nro: RS-2025-00157098-CAT-OSEP Fecha 30/01/2025 - Leer Importante
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac01" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                            <p>Normativa vigente referida a consumosy las aperturas y cierres de órdenes de 
                                                            internación efectuadas por los prestadores médicos de esta Obras Social...</p>
                                                            <a href="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/NovedadesOS/Osep/ResolucionOsepRS-2025-00157098.pdf" target="_blank" rel="noopener noreferrer">
                                                                <img src="assets/img/descargapdf.png" alt="">        
                                                                <h4>(PDF) - Resolucuión OSEP Nro: RS-2025-00157098-CAT-OSEP</h4>
                                                            </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title" style="background-color: #DC143C">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac22" style="color: white">
                                                            <i class='fas fa-chevron-circle-right' style='font-size:24px;color: #xf138'></i>
                                                            - Video instructivo de validación actualizado con la modalidad Token (nuevo)
                                                             
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac22" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <div class="embed-responsive embed-responsive-16by9">
                                                            <video width="100%" height="50%" controls>
                                                                    <source src="https://www.cirmedcat.org.ar/assets/img/banner/INSTRUCTIVO OSEP TOKEN.mp4">
                                                            </video>                                                        
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->                                            

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading" style="background-color: orangered">
                                                    <h4 class="panel-title">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac1" style="color: white">
                                                            - Link de acceso Sistema validación ordenes online OSEP
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac1" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <p>Desde este link puede acceder al Sistema validación órdenes
                                                            de Osep. Allí podrá validar y consumir las ordenes de los
                                                            pacientes atendidos.</p>
                                                        <a href="https://www.osep.gob.ar/osep/?page_id=3312"
                                                            title="Accesos Directos Validaci&oacuten Online OSEP"
                                                            target="_blanck"><i
                                                                class="fas fa-chevron-circle-down fa-2x"></i> -
                                                            Validación Online OSEP</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->

                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title" style="background-color: Teal">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac2" style="color: white">
                                                            - Video explicativo método validación orden OSEP
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac2" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <div class="embed-responsive embed-responsive-16by9">
                                                            <video width="100%" height="50%" controls>
                                                                    <source src="https://www.cirmedcat.org.ar/assets/img/banner/Videovalidaosep.mp4">
                                                            </video>                                                              
                                                            <br>    
                                                        </div>
                                                        <br>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- End Single Item -->


                                            <!-- Single Item -->
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title" style="background-color: SteelBlue">
                                                        <a data-toggle="collapse" data-parent="#accordion"
                                                            href="index.htm#ac3" style="color: white">
                                                            - Instructivo Sistema control validaciones OSEP
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="ac3" class="panel-collapse collapse">
                                                    <div class="panel-body">
                                                        <p>Desde este link puede hacer el control de las órdenes
                                                            validadas diariamente, como así también las validaciones de
                                                            meses anteriores.</p>
                                                        <p>
                                                            <a href="http://18.190.101.122" target="_blank"
                                                                title="Ingreso Sistema Control Validaciones OSEP"
                                                                target="_blanck"><i class="fas fa-user-plus fa-2x"></i>
                                                                - Sistema Control Validaciones OSEP</a>
                                                        </p>
                                                        <p>
                                                            Si no visualiza el pdf haga clic en:
                                                            <!-- <a href="javascript:location.reload()">Recargar página</a> -->
                                                            <input type="button" value="Recargar página"
                                                                onClick="location.reload();"
                                                                style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;" />
                                                            <hr>
                                                            <br>
                                                        </p>
                                                        <p>
                                                            <iframe
                                                                src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/INSTRUCTIVO2.pdf&embedded=true"
                                                                style="height:700px;" frameborder="0" width="100%"
                                                                height="100%"> </iframe>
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


                            </div>
                            <br>

                            <h3 class="display-4">CONFORMACIÓN ACTUAL DE LA COMISIÓN DIRECTIVA </h3>
                                <blockquote style="border-left: 5px solid #1F73E5">    
                                    <a href="http://www.cirmedcat.org.ar/autoridades.php"> 
                                        <img src="assets/img/autoridades/COMISIONDIRECTIVA.jpg" alt="Responsive image">
                                    <br>
                                    <p>CONFORMACIÓN ACTUAL DE LA COMISIÓN DIRECTIVA </p>
                                    <p>A partir de la renovación parcial de autoridades realizada el viernes 6 de septiembre último,
                                        compartimos la nómina completa de la Comisión Directiva, que
                                        quedó conformada de la siguiente manera:</p>
                                    <p>PRESIDENTE</p>
                                    <p>Dr. Edgardo René Varela</p>
                                    <p>VICEPRESIDENTE</p>
                                    <p>Dr. Fernando Daniel Fedullo</p>
                                    <p>SECRETARIA GENERAL</p>
                                    <p>Dra. María Andrea Piaggio</p>
                                    <p>SECRETARIO DE HACIENDA Y ADMINISTRACIÓN</p>
                                    <p>Dr. Nestor David Andrada</p>
                                    <p>SECRETARIA DE SANIDAD Y SEGURIDAD SOCIAL</p>
                                    <p>Dra. Isabel Cristina Maidana</p>
                                    <p>SECRETARIO DE ASUNTOS PROFESIONALES E INTERIOR</p>
                                    <p>Dr. Carlos Rubén Barrionuevo</p>
                                    <p>SECRETARIA DE ACCIÓN SOCIAL, PREVISIÓN Y DEPORTES</p>
                                    <p>Dra. María Alejandra Vozza</p>
                                    <p>SECRETARIA DE EXT. CULTURAL, CIENTÍFICA, ACTAS Y PRENSA</p>
                                    <p>Dra. Analia C. Tomassi</p>
                                    <p>SECRETARIA SUPLENTE PRIMERA</p>
                                    <p>Dra. Evangelina Melnik</p>
                                    <p>SECRETARIO SUPLENTE SEGUNDO</p>
                                    <p>Dr. Eduardo Gabriel Correa</p>
                                    <p>JUNTA FISCALIZADORA</p>
                                    <p>Dra. Patricia I. Carrizo Herrera</p>
                                    <p>Dr. Carlos A. Tapia</p>
                                    <p>Dr. Erick Acosta Barros</p>
                                    <p>Saludamos a las nuevas autoridades, deseándoles éxitos en la gestión que inician.</p>
                                    <p>CÍRCULO MÉDICO DE CATAMARCA</p></a>                                    
                                </blockquote>

                            <div class="bg-info text-center">
                                    <br>
                                    <img src="assets/img/logobmd.png" alt="" srcset="">
                                    <h2>bMD BioMedical Developments</h2>
                                    <p>Estimadas Autoridades del Círculo Médico de Catamarca</p>
                                    <p>Como verán en el cuadro siguiente existen 2 formas de trabajo posibles:</p>
                                    <p>en la Nube y Localmente</p>
                                    <p>Las ventajas de la nube es que los médicos y sus secretarías podrán acceder desde cualquier
                                        dispositivo siempre que cuenten con acceso a Internet</p>
                                    <p>La ventajas de la forma de trabajo local es que la base de datos y los programas radican en la PC de
                                        cada usuario y no requiere de Internet.</p>

                                    <span>
                                        <a href="pdf/BioMedical.pdf" target="_blanck">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor"
                                                class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd"
                                                    d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z" />
                                            </svg>
                                            <h4>Leer propuesta completa aquí...</h4>
                                        </a>
                                        <br>
                                    </span>
                                </div>
                            <br>
                            
                            <!-- <h3>
                            <p style="color:#1F73E5">Diagnóstico, tratamiento y prevención</p>
                            </h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                                <a
                                    href="https://www.sadi.org.ar/novedades/item/1805-webinar-sifilis-18-9-diagnostico-tratamiento-y-prevencion">
                                    <img src="assets/img/sadi.jpg" width="100%" height="80%" alt="Thumb"> </a>
                                <br>
                            </blockquote>
                            <br>

                            <h3>
                                <p style="color:#1F73E5">Curso de protección y seguridad radiológica- Radiofísica
                                    Sanitaria</p>
                            </h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                                <a
                                    href="https://docs.google.com/forms/d/e/1FAIpQLScg43hqmHhpIThITZDwQlstYD_JGFEq46CL2NkIQBdmugaZ-g/viewform">
                                    <img src="assets/img/advisory.jpg" width="100%" height="80%" alt="Thumb"> </a>
                                <br>
                            </blockquote>
                            <br> 

                            <h3>
                                <p style="color:#C42300">Ficha de entrega de Ordenes
                            </h3>
                            <br>
                            <input type="button" value="Recargar Ficha" onClick="location.reload();"
                                style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;" />
                            <br>
                            <blockquote style="border-left: 5px solid #C42300">
                                <li> <a href="assets/img/NovedadesOS/LOTECMCV2.pdf" title="Haga clic para ver PDF"
                                        target="_blanck"><img src="assets/img/descargapdf.png"> Ficha de entrega de
                                        Ordenes</a> </li>
                                <iframe
                                    src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/NovedadesOS/LOTECMCV2.pdf&embedded=true"
                                    style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>
                                <br>
                                <p>Atte. Comisión Directiva CMC.</p>
                            </blockquote>
                            <br>


                            <h3>
                                <p style="color:#1F73E5">Curso de Seguridad y Protección Radiológica</p>
                            </h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                                
                                <iframe
                                    src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/noticias/proteccionradiologica.pdf&embedded=true"
                                    style="height:800px;" frameborder="0" width="100%" height="90%"> </iframe>
                                <br>
                                <h4> Incripciones <p style="color:#1F73E5"> <a href="https://advisoryorg.tiendup.com/"
                                            target="_blank">AQUÍ</a></p>
                                </h4>
                            </blockquote>
                            <br>-->

                            <blockquote>
                                <img src="assets/img/fallecidos17042024.jpeg" width="100%" height="100%" alt="Thumb">
                                </a>
                            </blockquote>
                            <blockquote>
                                <img src="assets/img/comra2.jpg" width="100%" height="100%" alt="Thumb">
                                </a>
                            </blockquote>

                            <blockquote>
                                <img src="assets/img/WhatsApp Image 2024-03-26 at 10.39.34.jpeg" width="100%"
                                    height="100%" alt="Thumb">
                                </a>
                            </blockquote>

                            <!-- <h3>
                                <p style="color:#66BB6A">Resolucion OSEP
                            </h3>
                            <blockquote style="border-left: 5px solid #66BB6A">
                                <br>
                                <iframe
                                    src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/NovedadesOS/rs333594.pdf&embedded=true"
                                    style="height:800px;" frameborder="0" width="90%" height="90%"> Detalle</iframe>
                            </blockquote> -->

                            <!-- <h3>
                                <p style="color:#1F73E5">IMPORTANTE
                            </h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                                <img src="assets/img/comra1.jpg" width="100%" height="100%" alt="Thumb">
                                <br>
                                <iframe
                                    src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/Noticias/CursoOS.pdf&embedded=true"
                                    style="height:700px;" frameborder="0" width="70%" height="70%"> Detalle</iframe>
                            </blockquote>

                            <br>
                            <h3>
                                <p style="color:#1F73E5">IMPORTANTE
                            </h3>
                            <blockquote style="border-left: 5px solid #1F73E5">
                                <img src="assets/img/comra.jpg" width="100%" height="100%" alt="Thumb">
                                <br>
                                <iframe
                                    src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/Noticias/CursoAuditoria.pdf&embedded=true"
                                    style="height:700px;" frameborder="0" width="70%" height="70%"> Detalle</iframe>
                            </blockquote> -->


                            <!-- <h3>
                                <p style="color:#66BB6A">Inicio de colonia de verano
                            </h3>
                            <blockquote style="border-left: 5px solid #66BB6A">
                                <img src="assets/img/noticias/coloniaverano2024.jpeg" width="100%" height="100%"
                                    alt="Thumb">
                                <br>
                            </blockquote> -->

                            <!-- <br>
                     <h3><p style="color:#1F73E5">FELICIDADES A NUESTROS BICAMPEÓNES</h3>
                     <h4><p style="color:#1F73E5">Liga interprofesional de futbol. Categoría super maxi. Copa de oro</h4>
                     <br>
                     <blockquote style="border-left: 5px solid #1F73E5">
                         <img src="assets/img/noticias/bicampeon.jpeg" width="100%" height="100%" alt="Thumb">
                        <br>
                        <p>Atte.  Comisión Directiva CMC.</p>
                      </blockquote> -->

                            <!-- <br>
                            <h3>
                                <p style="color:#66BB6A">Clinica de la Ciudad, numero para solicitud de turnos por
                                    whatsapp
                            </h3>
                            <br>
                            <blockquote style="border-left: 5px solid #66BB6A">
                                <img src="assets/img/noticias/clicicaciudadwhatsapp.png" width="100%" height="100%"
                                    alt="Thumb">
                                <br>
                                <p>Atte. Comisión Directiva CMC.</p>
                            </blockquote> -->


                            <!-- <br>
                        <h3><p style="color:#C42300">Ficha de entrega de Ordenes</h3>
                        <br>

                          <input type="button" value="Recargar Ficha" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>
                          <br>
                     <blockquote style="border-left: 5px solid #C42300">
                            <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/assets/img/NovedadesOS/LOTECMCV2.pdf&embedded=true" style="height:700px;" frameborder="0" width="70%" height="70%"> </iframe>
                       <br>
                       <p>Atte.  Comisión Directiva CMC.</p>
                     </blockquote> -->
                     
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
                                        <li><a href="#">2</a></li>
                                        <li><a href="#">3</a></li>
                                        <li><a href="#"><i class="fas fa-angle-double-right"></i></a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <br>        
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
                                            <a href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/"
                                                target="_blank" title="Canal FaceBook CMC">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                            - Nuestro FaceBook
                                        </li>
                                        <div class="fb-page"
                                            data-href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/"
                                            data-tabs="timeline" data-width="" data-height="" data-small-header="false"
                                            data-adapt-container-width="true" data-hide-cover="false"
                                            data-show-facepile="true">
                                            <blockquote
                                                cite="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/"
                                                class="fb-xfbml-parse-ignore"><a
                                                    href="https://www.facebook.com/C%C3%ADrculo-Medico-Catamarca-1040227985997701/">Círculo
                                                    Medico Catamarca</a></blockquote>
                                        </div>
                                        <br>
                                        <hr>
                                        <br>
                                        <li class="g-plus">
                                            <a href="https://www.youtube.com/channel/UCwFdG2EdZ5nrsrf-MQtrTOA/"
                                                target="_blank" title="Canal Youtube CMC">
                                                <i class="fab fa-youtube"></i>
                                            </a>
                                            - Nuestro Canal en YouTube
                                        </li>
                                        <p><a href="https://www.youtube.com/channel/UCwFdG2EdZ5nrsrf-MQtrTOA/"
                                                target="_blank"> <img src="assets/img/CanalYoutubeCMCV1.jpg"
                                                    style="max-width:100%;width:auto;height:auto;"></a></p>
                                    </ul>
                                </div>
                            </div>

                            <div class="sidebar-item category widgets">
                                <div class="title">
                                    <a>
                                        <h4 class="text-uppercase text-strong"><span class="text-primary"> <i
                                                    class="fa fa-check-circle"></i> Validación </span>online de
                                            afiliados</h4>
                                    </a>
                                </div>
                                <div class="sidebar-info">
                                    <ul>
                                        <li>
                                            <a href="https://www.osep.gob.ar/osep/?page_id=3312" target="_blank">OSEP
                                                <span><i class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://institucional.pami.org.ar/result.php?c=6-2&vm=2"
                                                target="_blank">Consulta Padrón Pami <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://portal.relu.app/login"
                                                target="_blank">OSDEPYM <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>                                        
                                        <li>
                                            <a href="https://autorizador.nobissalud.com.ar/Account/Login?ReturnUrl=%2f"
                                                target="_blank">NOBIS <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://gestiones.jerarquicos.com/ConsumosOnline/Socio/ElegibilidadSocioServiciosSaludpublico"
                                                target="_blank">Jerarquicos Salud <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://www.swissmedical.com.ar/prestadores/tramitesonline/view_interceptor.php?id_opt=to_validador_asociados"
                                                target="_blank">Swiss Medical <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://autogestionprestadores.sancorsalud.com.ar/#/login"
                                                target="_blank">Sancor Salud <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://181.10.197.66/WebApps/Afiliados/Afiliados/Index.aspx"
                                                target="_blank">Unimed <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://www.unionpersonal.com.ar/"
                                                target="_blank">Unión Personal<span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="http://validador.iosfa.gob.ar:5080/Login/Login.aspx"
                                                target="_blank">IOSFA <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
                                        <li>
                                            <a href="https://www.sssalud.gob.ar/?page=bus650" target="_blank">Consulta
                                                Afiliados en SSSalud (Super Intendencia de Servicios de Salud) <span><i
                                                        class="fa fa-check-circle"></i></span></a>
                                        </li>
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
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true"
                                                target="_blank" title="Solicitud Posnet OSEP">
                                                <img src="assets/img/case/posnet.jpg" alt="Thumb">
                                            </a>
                                        </div>

                                        <div class="info">
                                            <a href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true"
                                                target="_blank" title="Solicitud Posnet OSEP">
                                                <h3>Solicitud Posnet</h3>
                                            </a>
                                            <div class="meta-title">
                                                <p>Se informa que todos los profesionales que est&eacuten fuera de las
                                                    Instituciones, que tengan Consultorio Particular y deseen PosNet de
                                                    OSEP, deber&aacuten completar el siguiente: Formulario de Solicitud
                                                    de PosNet, para su tramite correspondiente.</p>
                                                <a data-animation="animated slideInUp"
                                                    href="https://docs.google.com/forms/d/e/1FAIpQLSdS7iyMgrNu9-ZzMqBVvtjqpMJVEk-HarqRUhH5yg8YH7fEew/viewform?embedded=true"
                                                    target="_blank" title="Solicitud Posnet OSEP"><i
                                                        class="fas fa-list-alt fa-3x"></i> - Abrir Formulario</a>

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
                                            <a href="https://www.argentina.gob.ar/sssalud" target="_blank">
                                                <h3>Superintendencia de Salud de la Naci&oacuten</h3>
                                            </a>
                                            <div class="meta-title">
                                                <a href="https://www.argentina.gob.ar/sssalud" target="_blank">
                                                    <p>Se Informa a todos los Profesionales citados en el siguiente
                                                        documento, que ya se encuentra abierta la Superintendencia de
                                                        Salud de la Naci&oacuten, debiendo pasar a retira los
                                                        Certificados por la delegaci&oacuten, ya que es un tr&aacutemite
                                                        personal.</p>
                                                </a>
                                                <span class="post-date">26 Junio, 2020</span>
                                                <!--- By <a href="index.htm#">Author</a>-->
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>



                            <div class="sidebar-item recent-post widgets">
                                <div class="title">
                                    <h4>Guia de Profesionales</h4>
                                </div>
                                <ul>
                                    <li>
                                        <div class="thumb">
                                            <a href="guiaprofesionales.php" title="Guia de Profesionales">
                                                <img src="assets/img/case/guia.jpg" width="100%" height="100%"
                                                    alt="thumb">
                                            </a>
                                        </div>
                                        <div class="info">
                                            <div class="meta-title">
                                                <a href="guiaprofesionales.php" title="Guia de Profesionales">
                                                    <p>Aquí podrá realizar consultas sobre el padrón de nuestros
                                                        Profesionales</p>
                                                </a>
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
                                            <a href="http://www.comra.org.ar/" target="_blank"
                                                title="Confederación Médica de la República Argentina">
                                                <img src="assets/img/logossitiosinteres/comra-logo.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.osmedica.com.ar/" target="_blank"
                                                title="Obra Social de los Médicos">
                                                <img src="assets/img/logossitiosinteres/cms.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.rascomra.com.ar/" target="_blank"
                                                title="Red Argentina de Salud">
                                                <img src="assets/img/logossitiosinteres/ras.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.confemel.com/" target="_blank"
                                                title="Confederación Médica Latinoamrericana y del Caribe">
                                                <img src="assets/img/logossitiosinteres/Confemel.png" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://colegiomedicocat.com.ar" target="_blank"
                                                title="Colegio Médico de Catamarca">
                                                <img src="assets/img/logossitiosinteres/colmedcat.jpg" alt="thumb">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="http://www.osep.gob.ar/" target="_blank"
                                                title="Obras Social de los Empleados Públicos">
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
    <script>
    $(document).ready(function() {
        //---recarga la pagina cada 1 minuto-----------
        //setInterval("location.reload()",50000);
        //---recarga la pagina cada 25  segundos-----------
        //setInterval("location.reload()",25000);
        //---recarga la pagina cada 15  segundos-----------
        //setInterval("location.reload()",15000);
        //---recarga la pagina cada 7  segundos-----------
        //setInterval("location.reload()",7500);        
    });
    </script>

</body>

</html>