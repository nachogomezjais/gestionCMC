    <!-- Modal -->
    <div class="modal fade" id="modalfoto" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="staticBackdropLabel">Foto de Perfil</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <?php

                $znrosocio=$_POST["id"];
                $zfoto =$znrosocio.".jpg";
                $destino='images/'.$zfoto;
                echo '<img src= "'.$destino.'" />';
			?>
            <br>
            <hr>
            <form class="form-horizontal" action="#" method="POST" enctype="multipart/form-data">
            <input name="archivo" class="btn btn-dark" id="archivo" type="file" required/>
            <br>
            <br>
            <hr>

            <div class="d-grid gap-2 col-4 mx-auto">
            <input type="submit" class="btn btn-info btn-lg" name="subir" value="Guardar"/>
                </div>        
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-info" data-dismiss="modal">Cerrar</button>
            <!--<button type="button" class="btn btn-primary">Guardar</button>-->
        </div>
        </div>
    </div>


<?php
//Si se quiere subir una imagen
if (isset($_POST['subir'])) {
    
   $znrosocio=$_POST["id"];

   //Recogemos el archivo enviado por el formulario
   $archivo = $_FILES['archivo']['name'];
   
   //$archivo="usuario.jpg";
    
   $archivo =$znrosocio.".jpg";

   echo $archivo;

   //Si el archivo contiene algo y es diferente de vacio
   if (isset($archivo) && $archivo != "") {
      //Obtenemos algunos datos necesarios sobre el archivo
      $tipo = $_FILES['archivo']['type'];
      $tamano = $_FILES['archivo']['size'];
      $temp = $_FILES['archivo']['tmp_name'];
      //Se comprueba si el archivo a cargar es correcto observando su extensión y tamaño
     if (!((strpos($tipo, "gif") || strpos($tipo, "jpeg") || strpos($tipo, "jpg") || strpos($tipo, "png")) && ($tamano < 2000000))) {
        echo '<div><b>Error. La extensión o el tamaño de los archivos no es correcta.<br/>
        - Se permiten archivos .gif, .jpg, .png. y de 200 kb como máximo.</b></div>';
     }
     else {
        $znrosocio=$_POST["id"];
        $archivo =$znrosocio.".jpg";

        //Si la imagen es correcta en tamaño y tipo
        //Se intenta subir al servidor
        if (move_uploaded_file($temp, 'images/'.$archivo)) {
            //Cambiamos los permisos del archivo a 777 para poder modificarlo posteriormente
            chmod('images/'.$archivo, 0777);
            //Mostramos el mensaje de que se ha subido co éxito
            //echo '<div><b>Se ha subido correctamente la imagen.</b></div>';
            //Mostramos la imagen subida
            //echo '<p><img src="images/'.$archivo.'"></p>';
        }
        else {
           //Si no se ha podido subir la imagen, mostramos un mensaje de error
           echo '<div><b>Ocurrió algún error al subir el fichero. No pudo guardarse.</b></div>';
        }
      }
   }
}
?>    