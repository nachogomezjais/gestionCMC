
<!DOCTYPE html>
<head>
		<!-- META DATA -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">	
	<title>Circulo M&eacutedico de Catamarca - Subir Foto</title>
	
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>		
	
</head>
 
<style>
html, body{
  height:100%;
 }
body {
  background-image: linear-gradient(#006699, white);
  
background-image: images/fondo.jpg;
backgroun-repeat: no-repeat;
width: 100% ;
height: 100% ;
margin: 0 ;
border: 0 ;
padding: ' ;
  
 }
 
.jumbotron{
    background-color:#22a6b3;
    /*text-align:center;*/
	-webkit-box-shadow: 2px 2px 5px #999;
    -moz-box-shadow: 2px 2px 5px #999;
}
 
.jumbotron h1{
    color: #fff;
}

.jumbotron p{
    color: #fff;
}
 
</style>
 
<body>

 
<div class="jumbotron text-center">
  <h1>Cambiar Foto</h1>
  <p>Seleccione una foto y luego haga clic en el bot&oacuten Subir Foto</p>
  <!--<p>Tama&ntildeo foto sugerido es: 200 x 200 P&iacutexeles (Formato jpg)</p>-->
</div>

<?php
//$znrosocio1 = $_GET["znrosoc"];
//echo $znrosocio1;
$znrosocio = $_GET["znrosoc"]; 
//echo $znrosocio.".jpg";
$znrosocio =$znrosocio.".jpg";
?>

<div class="container">
  <div class="row">
    <div class="col-sm-4">
		<h3>Foto a cambiar</h3>
		<hr>
		<?php

			$nombre_fichero = "../images/fotosSocios/".$znrosocio."";		
			
			
			if (file_exists($nombre_fichero)) {
				$destino="../images/fotossocios/".$znrosocio;
			} else {
			
				$zFoto="usuario.jpg";
				$destino="../images/fotossocios/".$zFoto;
				
			}
			
			echo '<img src="'.$destino.'" />';
			?>
	
    </div>
    <div class="col-sm-4">
	     <form action="" method="post" enctype="multipart/form-data">
	        <label>Haga clic para buscar foto: (Formato jpg, png, gif.)</label>
				<input type="file" name="imagen1">
			<br>
			<input name="nrosocio" id="nrosocio" value="<?php echo $znrosocio1; ?>" type="hidden" readonly>
			<br>
			<label>Haga clic para subir foto</label>
			<br>
	        <input type="submit" value="Subir Foto" class="btn btn-primary" style="height:35px; width:150px">
			<br>
			<br>
			<?php 

			//BASADO EN JPEG, PARA USAR EN PNG, GIF ETC CAMBIAR EL NOMBRE DE LAS FUNCIONES

			if (isset($_FILES['imagen1']) && $_FILES['imagen1']['tmp_name']!=''){

			//Imagen original
			$rtOriginal=$_FILES['imagen1']['tmp_name'];

			//Crear variable
			$original = imagecreatefromjpeg($rtOriginal);

			//Ancho y alto máximo
			$max_ancho = 175; $max_alto = 170;
			 
			//Medir la imagen
			list($ancho,$alto)=getimagesize($rtOriginal);

			//Ratio
			$x_ratio = $max_ancho / $ancho;
			$y_ratio = $max_alto / $alto;

			//Proporciones
			if(($ancho <= $max_ancho) && ($alto <= $max_alto) ){
			    $ancho_final = $ancho;
			    $alto_final = $alto;
			}
			else if(($x_ratio * $alto) < $max_alto){
			    $alto_final = ceil($x_ratio * $alto);
			    $ancho_final = $max_ancho;
			}
			else {
			    $ancho_final = ceil($y_ratio * $ancho);
			    $alto_final = $max_alto;
			}

			//Crear un lienzo
			$lienzo=imagecreatetruecolor($ancho_final,$alto_final); 

			//Copiar original en lienzo
			imagecopyresampled($lienzo,$original,0,0,0,0,$ancho_final, $alto_final,$ancho,$alto);
			 
			//Destruir la original
			imagedestroy($original);

			//Crear la imagen y guardar en directorio  ../images/fotossocios/
			imagejpeg($lienzo,"../images/fotossocios/".$znrosocio);

			$destino="../images/fotossocios/".$znrosocio;

			echo '<img src="'.$destino.'" />';
			
			echo "<br>".$znrosocio." subido correctamente";
			
			}
			?>
			<br>
			<hr>
			<input type="submit" value="Salir" class="btn btn-success" style="height:35px; width:150px" onclick="cerrar()">
			<br>
			
			
	    </form>
    </div>
    <div class="col-sm-4">
    </div>
  </div>
</div>


<!-- Optional JavaScript -->
<!-- jQuery first, then Popper.js, then Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>	
<script>
    function cerrar() {
        window.close();
    }
</script>
</body>
</html>



