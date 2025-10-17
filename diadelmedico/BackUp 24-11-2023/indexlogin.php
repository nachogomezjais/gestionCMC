<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Iniciar Sesión - Sistema C.B.C.</title>
		<!-- favicon -->
		<link rel="icon" href="images/favicon.png">        
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>

<style>
body{
  background: url(images/0.jpg) no-repeat center center fixed; 
  -webkit-background-size: cover;
  -moz-background-size: cover;
  -o-background-size: cover;
  background-size: cover;
}

</style>

    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4"><img src="images\LogoCBC.png" alt="" width="50px" height="50px"> INICIO SESIÓN SISTEMA C.B.C.</h3></div>
                                    
                                    <div class="card-body">
                                        <form>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputdni" type="text" placeholder="DNI Usuario" />
                                                <label for="inputdni">DNI Usuario</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" type="password" placeholder="Password" />
                                                <label for="inputPassword">Contraseña</label>
                                            </div>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                                <label class="form-check-label" for="inputRememberPassword">Recordar contraseña</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="password.html">Has olvidado tu contraseña?</a>
                                                <a class="btn btn-primary" id="botoningreso">Iniciar Sesión</a>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <!-- <div class="small"><a href="register.html">¿Necesito una cuenta? ¡Inscribirse!</a></div> -->
                                        <div class="small"><a href="http://www.cbcat.org.ar/">Volver Página Inicio</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>

        <?php
            include("pie.php");   
        ?>

        <script>
            
            $(document).on('click', '#botoningreso', function(){

                var zinputdni = $.trim($("#inputdni").val());
                var zinputPassword= $("#inputPassword").val();

                        if(zinputdni != '' && zinputPassword !='')            
                        {
                            //alert(zlugarorigen);    
                                    $.ajax({
                                        url: "validarLogin.php",
                                        method: "POST",
                                        data: {zinputdni:zinputdni, zinputPassword:zinputPassword},
                                        dataSrc:""
                                        })
                                        .done(function(resultado) {
                                            //alert(resultado);
                                            if (resultado==1){ 
                                                window.location.href = 'inicio.php';
                                            }                                
                                            else{
                                                //alert("Clave incorrecta");
                                                Swal.fire("Atención", "Contraseña incorrecta. Por favor verifique", "error");
                                                $("#inputPassword").focus();
                                                return false;

                                                 window.location.href = 'index.html';   
                                                //Swal.fire("Ingresando!", "Ingreso con exito!", "success");     
                                            }
                                        });
	                    
                        }else{
                            if (zinputdni === '') {
                                //alert("Por favor, ingrese su usuario!");
                                Swal.fire("Atención", "Por favor, ingrese su usuario!", "error");
                                $("#inputEmail").focus();
                                return false;
                            }
                            if (zinputPassword === '') {
                                    //alert("Por favor, ingrese su contraseña!");
                                    Swal.fire("Atención", "Por favor, ingrese su contraseña!", "error");
                                    $("#inputPassword").focus();
                                    return false;
                                }
                    }                       
            });   
        </script>
    </body>
</html>
