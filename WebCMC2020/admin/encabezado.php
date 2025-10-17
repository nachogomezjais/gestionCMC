<?php 
session_start(); 
//$_SESSION["var_zcodigo"]= $_SESSION["var_sesion"];
?> 

<?php
//header("Content-Type: text/html;charset=utf-8");
include('BDconect.php');
?>

<?php 

$_SESSION["zpasoanio"]=date("Y"); 
$_SESSION["zpasomes"]=date("m");

	
//echo $valor_sesion; 

//$valor_sesion = $_SESSION["var_sesion"]; 

//$destinos1 = mysqli_query($conexion, "SELECT CODFARMACIA, FARMACIA, password FROM PadronFarmacias WHERE CODFARMACIA ='$valor_sesion'");
//while ($dest = mysqli_fetch_array($destinos1)) {
//	$codigoFarma=$dest["CODFARMACIA"];
//	$znombre=$dest["FARMACIA"];

//}	
		
//$valor_sesion1 = $_SESSION["var_sesion1"]; 
//echo $valor_sesion1; 		
header("Content-Type: text/html;charset=utf-8");	
?> 	


<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html>
<head>

  <meta charset="utf-8">
  <!--<meta http-equiv="X-UA-Compatible" content="IE=edge">-->
  
  <title>Admin. | Circulo M&eacutedico Catamarca - Argentina</title>
  <link rel="icon" href="images/favicon.ico" type="image/x-icon">  
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- AdminLTE Skins. We have chosen the skin-blue for this starter
        page. However, you can choose any other skin. Make sure you
        apply the skin class to the body tag so the changes take effect. -->
  <link rel="stylesheet" href="dist/css/skins/skin-blue.min.css">

  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

 <!-- DataTables -->		
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.0/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">  
  <link rel="stylesheet" href="css/style.css" type="text/css">	

<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/searchpanes/1.1.1/css/searchPanes.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/select/1.3.1/css/select.dataTables.min.css">
  
 
</head>
<!--
BODY TAG OPTIONS:
=================
Apply one or more of the following classes to get the
desired effect
|---------------------------------------------------------|
| SKINS         | skin-blue                               |
|               | skin-black                              |
|               | skin-purple                             |
|               | skin-yellow                             |
|               | skin-red                                |
|               | skin-green                              |
|---------------------------------------------------------|
|LAYOUT OPTIONS | fixed                                   |
|               | layout-boxed                            |
|               | layout-top-nav                          |
|               | sidebar-collapse                        |
|               | sidebar-mini                            |
|---------------------------------------------------------|
-->
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <!-- Main Header -->
  <header class="main-header">

    <!-- Logo -->
    <a href="index.php" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>A.</b>C.M.C.</span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>Admin</b> - C.M.CAT.</span>
    </a>

    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>
	  
<?php


$sqlfm="SELECT LegajoMedico.Sexo, Count(LegajoMedico.Sexo) AS CuentaDeSexo
  FROM LegajoMedico
  GROUP BY LegajoMedico.Sexo, LegajoMedico.TipoSocio
  HAVING (LegajoMedico.TipoSocio=1 Or LegajoMedico.TipoSocio=3)  
  ORDER BY LegajoMedico.Sexo";

				$query = $connect -> prepare($sqlfm); 
				$query -> execute(); 
				//echo "Cantidad de M&eacutedicos:" ;
				$resultado =0;

				while($resultfm = $query->fetch(PDO::FETCH_OBJ)){
				        $resultado = $resultado + $resultfm -> CuentaDeSexo;
						echo "<tr>
						<td> Medicos: ".$resultfm -> Sexo."</td>
						<td>".$resultfm -> CuentaDeSexo."</td>
						</tr>";
						
						
					}
					echo "Total Medicos Activos: " .$resultado;

					
			?>	  
      <!-- Navbar Right Menu -->
      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">

          <!-- User Account Menu -->
          <li class="dropdown user user-menu">
            <!-- Menu Toggle Button -->
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <!-- The user image in the navbar-->
              <img src="dist/img/user3-160x160.jpg" class="user-image" alt="User Image">
              <!-- hidden-xs hides the username on small devices so only the image appears. -->
              <span class="hidden-xs">Usuario</span>
			     <small>
					<?php 
					 echo $_SESSION['matricula'] ." - ".$_SESSION['nombre']; 	
					?> 
				 </small>
            </a>
            <ul class="dropdown-menu">
              <!-- The user image in the menu -->
              <li class="user-header">
                <img src="dist/img/user3-160x160.jpg" class="img-circle" alt="User Image">

                <p>
                  Usuario 
                  <small>
					<?php 
					 echo $_SESSION['matricula'] ." - ".$_SESSION['nombre']; 	
					?> 
				 </small>	
                </p>
              </li>
              <!-- Menu Body -->
              <!--  <li class="user-body">
                <div class="row">
                  <div class="col-xs-4 text-center">
                    <a href="#">Seguidores</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="#">Ventas</a>
                  </div>
                  <div class="col-xs-4 text-center">
                    <a href="#">Amigos</a>
                  </div>
                </div>
                
              </li>/.row -->
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Perfil</a>
                </div>
                <div class="pull-right">
                  <a href="http://www.cirmedcat.org.ar/colmed/LoginUsuario/" class="btn btn-default btn-flat">Cerrar sesi&oacuten</a>
                </div>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->
          <li>
            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
          </li>
        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">

    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">

      <!-- Sidebar user panel (optional) -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="dist/img/user3-160x160.jpg" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p>Usuario</p>
			<?php 
			 echo $_SESSION['matricula'] ." - ".$_SESSION['nombre']; 
			?> 
		  <br> 	
          <!-- Status -->
          <a href="#"><i class="fa fa-circle text-success"></i> Online</a>
        </div>
      </div>

      <!-- search form (Optional) -->
      <form action="#" method="get" class="sidebar-form">
        <div class="input-group">
          <input type="text" name="q" class="form-control" placeholder="Search...">
          <span class="input-group-btn">
              <button type="submit" name="search" id="search-btn" class="btn btn-flat"><i class="fa fa-search"></i>
              </button>
            </span>
        </div>
      </form>
      <!-- /.search form -->

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu" data-widget="tree">
        <li class="header">MENU NAVEGACION</li>
        <!-- Optionally, you can add icons to the links -->
		<li class="active"><a href="index.php"><i class="fa ion-android-home"></i> <span>Inicio</span></a></li>
 
		
        <li class="treeview">
          <a href="#">
            <i class="fa fa-laptop"></i>
            <span>Menejo Legajo M&eacutedicos</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="http://www.cirmedcat.org.ar/colmed/"><i class="fa fa-chevron-circle-right "></i>Consulta Legajo M&eacutedico</a></li>
            <li><a href="listadosvarios.php"><i class="fa fa-chevron-circle-right"></i> Listados M&eacutedicos Varios</a></li>
            <li><a href="#"><i class="fa fa-chevron-circle-right"></i> Recertificados</a></li>
            <!--<li><a href="#"><i class="fa fa-chevron-circle-right"></i> Lista Deudas</a></li>
		            <li><a href="#"><i class="fa fa-chevron-circle-right"></i> Certificados</a></li>
		            <li><a href="http://www.cirmedcat.org.ar/buscadormedico/pdf/index.php?mp=2022" target="_blank""><i class="fa fa-chevron-circle-right"></i> Constancia Acreditaci&oacuten</a></li>-->
	
          </ul>
        </li>
		<li><a href="informes.php"><i class="fa ion-android-list"></i> <span>Informes Estad&iacutesticos</span></a></li>
        <li><a href="archivos.php"><i class="fa ion-android-list"></i> <span>Archivos Varios</span></a></li>
		<li><a href="http://www.cirmedcat.org.ar/admincmc/carnet.php"><i class="fa ion-android-list"></i> <span>Carnet Socio</span></a></li>
        <li><a href="#"><i class="fa ion-android-folder-open"></i> <span>Cambio de Contrase&ntildea</span></a></li>		
		<li><a href="http://www.cirmedcat.org.ar/colmed/LoginUsuario/"><i class="fa ion-android-exit"></i> <span>Cerrar sesi&oacuten</span></a></li>

        <!--<li class="treeview">
          <a href="#"><i class="fa fa-link"></i> <span>Multilevel</span>
            <span class="pull-right-container">
                <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="#">Link in level 2</a></li>
            <li><a href="#">Link in level 2</a></li>
          </ul>
        </li>-->
      </ul>
      <!-- /.sidebar-menu -->
    </section> 
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!--<section class="content-header">
      <h1>
        Usuario:
			<?php 
			//echo $_SESSION['matricula'] ." - ".$_SESSION['nombre'];
			?>			
      </h1>
    </section>-->

