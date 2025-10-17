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
    <div class="breadcrumb-area shadow dark bg-fixed text-center text-light" style="background-image: url(assets/img/banner/23.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1>Nuestros Contactos</h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                        <li><a href="socios.php">Atención al Socio</a></li>
                        <li class="active">Contactos</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <!-- Start Contact Area
    ============================================= -->
    <div class="contact-area default-padding">
        <div class="container">
            <div class="row">
                <div class="contact-items bg-contain" style="background-image: url(assets/img/map.svg);">
                    <div class="col-md-4 address">
                        <div class="address-items">
                            <ul class="info">
                                <li>
                                    <h4>Localización de nuestras oficinas</h4>
                                    <div class="icon"><i class="fas fa-map-marked-alt"></i></div>
                                    <span>Hipolito Yrigoyen 1233,<br> Catamarca, Argentina</span>
                                </li>
                                <li>
                                    <h4>Nuestros Horarios</h4>
                                    <div class="icon"><i class="fas fa-clock"></i> </div>
                                    <span>Lunes a Viernes de 7:00 a 14:00</span>
                                </li>
                                <li>
                                    <h4>Tel&eacutefonos</h4>
                                    <!-- <div class="icon"><i class="fas fa-phone"></i></div> -->
                                    <!--<span>(0383)-4431747-4434907 <br>Tel. Fax (0383)-4430481</span>-->
									 <!-- <span>(0383)-4434907 <br>Tel. Fax (0383)-4430481</span> -->
                                     <div class="icon"><span><i class="fab fa-whatsapp fa-4x"></i>  383 4925656 / 4922141</span></div>
                                </li>
                                <li>
                                    <h4>Email</h4>
                                    <div class="icon"><i class="fas fa-envelope-open"></i> </div>
                                    <!-- <span>Info@cirmedcat.org.ar<br>scomision@cirmedcat.org.ar<br>secretariacmc@cirmedcat.org.ar</span> -->
                                    <span>secretariacmc@cirmedcat.org.ar</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <br>
                    <div class="col-md-8">
                            <div class="row">
                                <!--<h3>mail por sector:</h3>-->
                                <table class="table table-striped" width="678" border="1" cellpadding="1" cellspacing="1">
                                <tr>
                                <td width="240" height="35" bgcolor="#414141"><div align="center"><font color="white">Mesa de Entrada</font></div></td>
                                <td width="106" bgcolor="#414141"><div align="center" ><font color="white">Tel. Interno </font></div></td>
                                <td width="314" bgcolor="#414141"><div align="center" ><font color="white">E-Mail</font></div></td>
                                </tr>
                                <!--<tr>
                                <td>Secretar&iacute;a General Comisi&oacute;n Directiva </td>
                                <td><div align="center">105</div></td>
                                <td>scomision@cirmedcat.org.ar </td>
                                </tr>-->
                                <tr>
                                <td> Secretar&iacute;a General &nbsp; </td>
                                <td><div align="center">383 4925656 / 4922141</div></td>
                                <td>secretariacmc@cirmedcat.org.ar </td>
                                </tr>
                                <!--<tr>
                                <td> Facturaci&oacute;n </td>
                                <td><div align="center">116</div></td>
                                <td>sectorfactcmc@gmail.com</td>
                                </tr>
                                <tr>
                                <td> Contable </td>
                                <td><div align="center">113/109</div></td>
                                <td>administracion@cirmedcat.org.ar</td>
                                </tr>
                                <tr>
                                <td> Tesorer&iacute;a </td>
                                <td><div align="center">108</div></td>
                                <td>tesoreriacmc@gmail.com</td>
                                </tr>
                                <tr>
                                <td> Auditoria M&eacute;dica </td>
                                <td><div align="center">111</div></td>
                                <td>auditoriamedicacmc@gmail.com</td>
                                </tr>
                                <tr>
                                <td> Liquidaci&oacute;n </td>
                                <td><div align="center">114</div></td>
                                <td>liquidaciones@cirmedcat.org.ar</td>
                                </tr>
                                <tr>
                                <td>Prestaciones M&eacute;dicas (nueva direcci&oacute;n)</td>
                                <td><div align="center">118</div></td>
                                <td>prestamedcmc@gmail.com</td>
                                </tr>
                                <tr>
                                <td> C&oacute;mputos</td>
                                <td><div align="center">108</div></td>
                                <td>computoscmc@cirmedcat.org.ar</td>
                                </tr>-->
                                </table>
                            </div>
                    </div>
                    <br>
                    <hr>
					<br>
                    <div class="col-md-8 contact-form">
                        <h2>FORMULARIO DE CONTACTO</h2>
                        <p>
                           Enviar mensaje
                        </p>
                        <form action="assets/mail/contact.php.htm" method="POST" class="contact-form">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group">
                                        <input class="form-control" id="name" name="name" placeholder="Nombre" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" id="email" name="email" placeholder="Email*" type="email">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <input class="form-control" id="phone" name="phone" placeholder="Telefono" type="text">
                                        <span class="alert-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="form-group comments">
                                        <textarea class="form-control" id="comments" name="comments" placeholder="Tu mensaje *"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <button type="submit" name="submit" id="submit">
                                        Enviar mensaje <i class="fa fa-paper-plane"></i>
                                    </button>
                                </div>
                            </div>
                            <!-- Alert Message -->
                            <div class="col-md-12 alert-notification">
                                <div id="message" class="alert-msg"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Contact Area -->

     <!-- Start Google Maps
    ============================================= -->
    <div class="maps-area">
        <div class="container-full">
            <div class="row">
                <div class="google-maps">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7014.205374472249!2d-65.778282!3d-28.476454000000004!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x2631730dec3cf124!2sCirculo+Medico+de+Catamarca!5e0!3m2!1ses-419!2sar!4v1470932027857" width="100%" height="300" frameborder="0" style="border:1" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- End Google Maps -->

    <?php
	    include('piepagina.php');
	?>
</body>
</html>