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
                    <h1>Reglamentos</h1>
                    <ul class="breadcrumb">
                            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                            <li class="active">Reglamentos CMC</li>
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
                            <h4>Reglamentos Circulo Médico de Catamarca</h4>
                            <p>
                                <!--Si no visualiza el pdf haga clic en: -->
                                <!-- <a href="javascript:location.reload()">Recargar página</a> -->
                                <!--<input type="button" value="Recargar página" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>-->
                                <hr>
                            <br>
                            <ul>
                                 <!--<li> <a href="ReglamentosCMC/REGLAMENTO ADHERENTES.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO ADHERENTES</a> </li>-->
                                 <li> <a href="ReglamentosCMC/REGLAMENTO APORTE SOLIDARIO POR FALLECIMIENTO.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO APORTE SOLIDARIO POR FALLECIMIENTO</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DE ANTICIPO DE HONORARIOS.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DE ANTICIPO DE HONORARIOS</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DE ANTICIPO DE HONORARIOS-Anexo I.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DE ANTICIPO DE HONORARIOS-Anexo I</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DE INCENTIVO A LA CAPACITACIÓN.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DE INCENTIVO A LA CAPACITACIÓN</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DE SUBSIDIOS.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DE SUBSIDIOS</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DEL CLUB MÉDICO.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DEL CLUB MÉDICO</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DEL CLUB MEDICO-ANEXO I.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DEL CLUB MEDICO-ANEXO I</a> </li>
                                 <!-- <li> <a href="ReglamentosCMC/REGLAMENTO DEL FONDO COMPLEMENTARIO DE SALUD Y ANEXO.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DEL FONDO COMPLEMENTARIO DE SALUD Y ANEXO</a> </li> -->
                                 <li> <a href="ReglamentosCMC/REGLAMENTO DEPARTAMENTOS.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DEPARTAMENTOS</a> </li>
                                 <li> <a href="ReglamentosCMC/REGLAMENTO USO DEL SALÓN Y JARDÍN.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO USO DEL SALÓN Y JARDÍN</a> </li>
                                 <!-- <li> <a href="ReglamentosCMC/REGLAMENTO SUBSIDIO POR RETIRO VOLUNTARIO.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO SUBSIDIO POR RESTIRO VOLUNTARIO</a> </li> -->
                                 <li> <a href="ReglamentosCMC/REGAMENTO MEDICOS RESIDENTES.pdf"  title="Haga clic para ver PDF" target="_blanck"><img src="assets/img/descargapdf.png"> REGLAMENTO DE M&EacuteDICOS RESIDENTES</a> </li>

							  </ul>
                            </p>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
                <!-- End Work Process -->
            <!--<div>
                <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/nuevo/assets/pdf/fondocomplecmc.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>
            </div> -->
        </div>
    </div>
    <br>
    <!-- End Cuerpo -->
    <?php
	    include('piepagina.php');
	?>
</body>
</html>
