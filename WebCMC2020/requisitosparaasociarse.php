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
                    <h1>REQUISITOS PARA INSCRIPCION REGISTRO DE PRESTADORES</h1>
                    <ul class="breadcrumb">
                            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                            <li class="active">Requisitos Inscripción como Socio</li>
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
                            <h4>Requisitos Inscripción Como Socio en Formato PDF</h4>
                            <p>
                            Si no visualiza el pdf haga clic en: 
                                <!-- <a href="javascript:location.reload()">Recargar página</a> -->
                                <input type="button" value="Recargar página" onClick="location.reload();" style="width: 150px; height: 20px; background: #6699FF; color: #ffffff; cursor: pointer; border: 0px;"/>
                                <hr>
                                <br>    
                            </p>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
                <!-- End Work Process -->            
            <div>
                <iframe src="http://docs.google.com/gview?url=http://www.cirmedcat.org.ar/nuevo/assets/pdf/ORIGINAL REQUISITOS PARA INCRIPCION NUEVOS SOSCIOS.pdf&embedded=true" style="height:700px;" frameborder="0" width="100%" height="100%"> </iframe>    	
            </div>                            
        </div>
    </div>
    <br>
    <!-- End Cuerpo -->
    <?php
	    include('piepagina.php');
	?>
</body>
</html>