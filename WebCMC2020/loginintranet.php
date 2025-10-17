<?php  include "Connections\Conn.php";?>
<?php
// *** Validate request to login to this site.
//$_SESSION["alfa"]=100;

session_start();
session_register("variable"); // registrar $variable en session.
$variable=$_GET['usuario']; // El valor de la $variable se puede dar
// en cuanquier momento.

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($accesscheck)) {
  $GLOBALS['PrevUrl'] = $accesscheck;
	
  session_register('PrevUrl');
}

if (isset($_GET['usuario'])) {
  $loginUsername=$_GET['usuario'];
  $password=$_GET['password'];
  $MM_fldUserAuthorization = "";
  $MM_redirectLoginSuccess = "abmos.php";
  
  $MM_redirectLoginFailed = "loginintranet.php";
  
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_Conn, $Conn);
  
//  $LoginRS__query=sprintf("SELECT usuario, usuario FROM usuarios WHERE usuario='%s' AND password='%s'",
//    get_magic_quotes_gpc() ? $loginUsername : addslashes($loginUsername), get_magic_quotes_gpc() ? $password : addslashes($password)); 

//  $LoginRS__query=sprintf("SELECT Documento, password FROM legajomedico WHERE Documento='%s' AND password='%s'",


//SELECT  dni, contrasena, Nombre FROM usuarios WHERE dni='25511249'

  $LoginRS__query=sprintf("SELECT  dni, password, Nombre FROM usuarios WHERE dni='".$_GET['usuario']."' AND password='".$_GET['password']."'",
    get_magic_quotes_gpc() ? $loginUsername : addslashes($loginUsername), get_magic_quotes_gpc() ? $password : addslashes($password)); 

   
  $LoginRS = mysql_query($LoginRS__query, $Conn) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
     $loginStrGroup = "";
    
    //declare two session variables and assign them
    $GLOBALS['MM_Username'] = $loginUsername;
    $GLOBALS['MM_UserGroup'] = $loginStrGroup;	      

    //register the session variables
    session_register("MM_Username");
    session_register("MM_UserGroup");

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
}
?>
<? 

if($_POST) 
{ 
    $keys_post = array_keys($_POST); 
    foreach ($keys_post as $key_post) 
     { 
      $$key_post = $_POST[$key_post]; 
      error_log("variable $key_post viene desde $ _POST"); 
     } 
} 

if($_GET) 
{ 
    $keys_get = array_keys($_GET); 
    foreach ($keys_get as $key_get) 
     { 
        $$key_get = $_GET[$key_get]; 
        error_log("variable $key_get viene desde $ _GET"); 
     } 
} 

if($_SESSION) 
{ 
    $keys_sesion = array_keys($_SESSION); 
    foreach ($keys_sesion as $key_sesion) 
     { 
       $$key_sesion = $_SESSION[$key_sesion]; 
       error_log("variable $key_sesion viene desde $ _SESSION"); 
     } 
} 

?> 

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
                    <h1>INTRANET C.M.C.</h1>
                    <ul class="breadcrumb">
                            <li><a href="index.php"><i class="fas fa-home"></i> Inicio</a></li>
                            <li class="active">INTRANET CMC</li>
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
                            <i class="fas fa-server"></i>
                        </div>
                        <div class="info">
                            <span>-.</span>
                            <!-- <i class="fas fa-server"></i><h4> INTRANET - CMC</h4> -->
 			
                                    <h2 class="text-thin text-strong text-white">  Iniciar Sesión</h2>	
                                    <form  name="form1" class="form-group" ACTION="" method="get">
                                            <input name="usuario" type="number" class="form-control input-sm" required placeholder="Ingrese DNI" title="Ingrese DNI" id="usuario" autocomplete="off">
                                            <br>
                                            <br>                                                
                                            <input name="password" type="password" class="form-control input-sm" required placeholder="Ingrese Contraseña" title="Ingrese Contraseña" id="password">
                                            <br>
                                            <br>
                                            <button class="btn btn-primary" >Ingresar</button>	
                                    </form>
                        </div>
                    </div>
                    <!-- End Single Item -->
                </div>
            </div>
                <!-- End Work Process -->            
        </div>
    </div>
    <br>
    <!-- End Cuerpo -->
    <?php
	    include('piepagina.php');
	?>
</body>
</html>