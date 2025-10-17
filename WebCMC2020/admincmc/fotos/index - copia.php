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
 
<body>

 
<div class="jumbotron text-center">
  <h1>Subir Foto</h1>
  <p>Seleccione una foto y luego haga clic en el bot&oacuten Subir Foto</p>
  <p>Tama&ntildeo foto sugerido es: 177 x 144 P&iacutexeles (Formato jpg)</p>
</div>

<?php
$znrosocio1 = $_POST["nrosocio"];
$znrosocio = $_POST["nrosocio"]; 
//echo $znrosocio.".jpg";
$znrosocio =$znrosocio.".jpg";
?>

<div class="container">
  <div class="row">
    <div class="col-sm-4">
    </div>
    <div class="col-sm-4">
	    <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="post" enctype="multipart/form-data" name="inscripcion">
	        <label>Haga clic para buscar foto: (Formato jpg)</label>
			<input type="file" name="archivo[]" multiple="multiple">
			<br>
			<input name="nrosocio" id="nrosocio" value="<?php echo $znrosocio1; ?>" type="hidden" readonly>
			<br>
			<label>Haga clic para subir foto</label>
			<br>
	        <input type="submit" value="Subir Foto" class="btn btn-primary">
			<br>

		    <?php
		    # definimos la carpeta destino
		    $carpetaDestino="../images/fotossocios/";
		 
		    # si hay algun archivo que subir
		    if(isset($_FILES["archivo"]) && $_FILES["archivo"]["name"][0])
			
		    {
		 
		        # recorremos todos los arhivos que se han subido
		        for($i=0;$i<count($_FILES["archivo"]["name"]);$i++)
		        {

					#para pdf y XML
		            #if($_FILES["archivo"]["type"][$i]=="text/xml" || $_FILES["archivo"]["type"][$i]=="application/pdf")
				
		            # si es un formato de imagen
		            if($_FILES["archivo"]["type"][$i]=="image/jpeg" || $_FILES["archivo"]["type"][$i]=="image/pjpeg" || $_FILES["archivo"]["type"][$i]=="image/gif" || $_FILES["archivo"]["type"][$i]=="image/png")
		            {
		 
		                # si exsite la carpeta o se ha creado
		                if(file_exists($carpetaDestino) || @mkdir($carpetaDestino))
		                {
		                    $origen=$_FILES["archivo"]["tmp_name"][$i];
		                    //$destino=$carpetaDestino.$_FILES["archivo"]["name"][$i];
							
							$destino=$carpetaDestino.$znrosocio;

							
		                    # movemos el archivo
		                    if(@move_uploaded_file($origen, $destino))
		                    {
		                        
								$dir = '../images/fotossocios/';
								
								if(!file_exists($dir))
									mkdir($dir);
								
								echo $filename = $dir.$_FILES["archivo"]["name"][$i];					
								
								echo '<img src="'.$destino.'" />';
								
								
								echo "<br>".$znrosocio." subido correctamente";
								
		                    }else{
		                        echo "<br>No se ha podido mover el archivo: ".$_FILES["archivo"]["name"][$i];
		                    }
		                }else{
		                    echo "<br>No se ha podido crear la carpeta: ".$carpetaDestino;
		                }
		            }else{
		                echo "<br>".$_FILES["archivo"]["name"][$i]." - NO es imagen jpg, png o gif";
		            }
		        }
		    }else{
		        //echo "<br>No se ha subido ninguna imagen";
		    }
		    ?>
			<br>
			<hr>
			<input type="submit" value="Salir" class="btn btn-success" onclick="cerrar()">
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