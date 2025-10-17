<?php
//header("Content-Type: text/html;charset=utf-8");
//include('BDconect.php');
include("config.php");
require('fpdf.php');
require_once('phpqrcode/qrlib.php');
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>	

    <title>Admin. | Circulo M&eacutedico Catamarca - Argentina</title>
  </head>
  <!--<body background="fondo.jpg">-->
  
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
</style> 
<body>
<br> 

<!--<button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-default">
     Ver Carnet
</button>-->

<!--<div class="modal fade" id="modal-default">-->
<div>
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="cerrar()">
                  <span aria-hidden="true">&times;</span></button>
                 <!--<h4 class="modal-title">Default Modal</h4>-->
              </div>
              <div class="modal-body">
					<div class="container-fluid">
							<div class="card">
							  <div class="card-header text-white bg-info mb-3">
								<img src='images/CMC1.png' class='rounded-lg'></i>
							    <strong>CARNET DE SOCIO</strong> <br> CIRCULO MEDICO DE CATAMARCA <br> Av. Hipolito Yrigoyen 1233 
								<br>
							  </div>
							  <p></p>	
							  <ul class="nav nav-tabs">
							    <li class="active"><a data-toggle="tab" href="#home"><span class="glyphicon glyphicon-user"></span> Titular</a></li>
							    <!--<li><a data-toggle="tab" href="#menu1"><span class="glyphicon glyphicon-user"></span><span class="glyphicon glyphicon-user"></span><span class="glyphicon glyphicon-user"></span> Grupo Fliar</a></li>-->
							  </ul>
									 <div class="tab-content">
									    <div id="home" class="tab-pane fade in active">
											<!--<h3>Titular</h3>-->
											<div class="card-body">
												<!--<h5 class="card-title">Av. Hipolito Yrigoyen 1233</h5>
												<p class="card-text">____________________________</p>-->
												<div class="row">
													<div class="col-12 col-md-12"> 
														<div class="table-responsive">
															<table id="table" class="table table-bordered table-hover" style="max-width: 400px;">
															<!--<thead class="thead-dark">
															   <th><img src="images/usuario.jpg"></i></th>
															</thead>-->
															<tbody>
															<?php
															$mp = $_GET['mp'];
															//$mp=1233;
															$busqueda =$mp;
															$sql="SELECT IDNroInscripcion, MatriculaProvincial, Nombre, Documento, DATE_FORMAT(FechaInscripcion, '%d/%m/%Y') AS FechaInscrip FROM LegajoMedico WHERE Documento='" .$busqueda. "'";						
																$query = $connect -> prepare($sql); 
																$query -> execute(); 
																while($result = $query->fetch(PDO::FETCH_OBJ)){
																		QRcode::png("Dr/a: " .$result -> Nombre. "  DNI: ". $result -> Documento. "  M.P. : ". $result -> MatriculaProvincial , 'test.png');
																		$zNroSocio=$result -> IDNroInscripcion;
																		$zFoto=$zNroSocio.".jpg";
																		$nombre_fichero = "images/fotosSocios/".$zFoto."";
																		if (file_exists($nombre_fichero)) {
																			//echo 'El fichero ".$nombre_fichero." existe';
																			$zFoto=$zNroSocio.".jpg";
																		} else {
																			//echo 'El fichero ".$nombre_fichero." no existe';
																			
																			$zFoto="usuario.jpg";
																			
																		}

																		echo "<strong>Dr/a: ".utf8_encode($result -> Nombre)."</strong>";
																		
																		echo "<tr>
																		<td>
																		<br>
																		<a href='http://www.cirmedcat.org.ar/admincmc/fotos/cambiarfoto.php?znrosoc=".$zNroSocio."' target='_blank' title='haga clic aqui para cambiar su foto'><img src='images/fotosSocios/".$zFoto."' class='rounded-lg' width='170' height='170'></a></td>
																		<td>Soc.: ".$result -> IDNroInscripcion.
																		"<br>M.P: ".$result -> MatriculaProvincial.

																		"<br>DNI: ".$result -> Documento.
																		"<br>Ingr.: ".$result -> FechaInscrip.
																		"<br><img src='test.png'></i>
																		</td>
																		</tr>";
																		
																		if (file_exists($nombre_fichero)) {
																			//echo 'El fichero ".$nombre_fichero." existe';
																			//$zFoto=$zNroSocio.".jpg";
																		} else {
																			//echo 'El fichero ".$nombre_fichero." no existe';
																			

																		/*echo "<br><form action='http://www.cirmedcat.org.ar/admincmc/fotos/index.php' method='Post'>
																			<input  name='nrosocio' id='nrosocio' type='hidden' value=".$zNroSocio." maxlength='6' size='4'>
																			<input type='submit' value='Subir Foto'>
																			</form>";*/
																			
																		}																		

																	};
															?>
															</tbody>
															</table>
														</div>
													</div>
												</div>	
											</div>	  
									    </div>
									    <div id="menu1" class="tab-pane fade">
											<!--<h3>Grupo Fliar</h3>-->
											<div class="card">
												  <!--<div class="card-header">
												    CIRCULO MEDICO DE CATAMARCA
												   </div>-->
												 <div class="card-body">
												    <!--<h5 class="card-title">Grupo Familiar:</h5>-->
												    <!--<p class="card-text">____________________________</p>-->
													<div class="row">
														<div class="col-12 col-md-12"> 
															<div class="table-responsive">
																<table id="table" class="table table-bordered table-hover">
																<thead class="thead-dark">
																<th>Miembro</th>
																<th>Nombre</th>
																<th>Fecha Nac</th>
																<th>Edad</th>
																<th>DNI</th>
																</thead>
																<tbody>
																<?php
																$sql="SELECT GrupoFliar.IDNroInscripcion, GrupoFliar.IdItemCuenta, GrupoFliar.Nombre, GrupoFliar.IDGrupoFlia, TipoGrupoFliar.Detalle, DATE_FORMAT(GrupoFliar.FechaNac, '%d/%m/%Y') AS FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad  , GrupoFliar.Documento, GrupoFliar.Vive, GrupoFliar.ACargo 
																	 FROM GrupoFliar INNER JOIN TipoGrupoFliar ON GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia 
																	 Where (GrupoFliar.IDGrupoFlia =0 or GrupoFliar.IDGrupoFlia =1 or GrupoFliar.IDGrupoFlia =2) and IDNroInscripcion='" .$zNroSocio. "'";						
																	 
																	$query = $connect -> prepare($sql); 
																	$query -> execute(); 
																	while($result = $query->fetch(PDO::FETCH_OBJ)){
																			echo "<tr>
																			<td>".utf8_encode($result -> Detalle)."</td>
																			<td>".utf8_encode($result -> Nombre)."</td>
																			<td>".$result -> FechaNac."</td>
																			<td>".$result -> Edad."</td>
																			<td>".$result -> Documento."</td>
																			</tr>";
																		};
																?>
																</tbody>
																</table>
															</div>
														</div>
													</div>  
												</div>
											</div>
									    </div>
									</div>
										  
									<div class="container">
									  <div class="row">
										<div class="col-sm">
										  <!--<img src='test.png'></i> --> 
										</div>
									  </div>
									</div>  
							</div>
					</div>
              </div>
              <div class="modal-footer">
                <!--<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Cerrar</button>-->
                <!--<button type="button" class="btn btn-primary">Save changes</button>-->
              </div>
            </div>
            <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
		
</body>
  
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
</html>