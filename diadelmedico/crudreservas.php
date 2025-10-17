<?php
	//include_once '../../bd/config.php';
	include('config.php');
	//$objeto = new Conexion();
	//$conexion = $objeto->Conectar();
	// Recepción de los datos enviados mediante POST desde el JS   
	
		
	$nromesa = (isset($_POST['nromesa'])) ? $_POST['nromesa'] : '';
	$dni = (isset($_POST['dni'])) ? $_POST['dni'] : '';
	$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : '';
	$tipo = (isset($_POST['tipo'])) ? $_POST['tipo'] : '';
	$nrocelular = (isset($_POST['nrocelular'])) ? $_POST['nrocelular'] : '';
	$mail = (isset($_POST['mail'])) ? $_POST['mail'] : '';
	//$dnititular = (isset($_POST['dni'])) ? $_POST['dnititular'] : '';
	
	//$action = (isset($_POST['action'])) ? $_POST['action'] : '';
	//$id = (isset($_POST['id'])) ? $_POST['id'] : '';

	
	for ($i=0; $i<6; $i++) {
    $d=rand(1,30)%2;
	 $z= $d ? chr(rand(65,90)) : chr(rand(48,57));
	 //echo $z;
    }
	//$codigoreserva=$z;
	
	
	$codigoreserva =rand(1, 999999);
	
	$nrosilla=1;
	$estado ="Reserva";
	date_default_timezone_set("America/Argentina/Buenos_Aires");	
	$fechaRegistro= date("Y-m-d H:i:s");
 
	$nombre =strtoupper($nombre);
	
	
	//$horaRegistro=time();
	$action="create";
	switch($action){
		case "create": //alta
        $consulta = $connect->prepare("INSERT INTO Reservas (nromesa, nrosilla, dni, nombre, tipo, nrocelular, mail, estado, codigoreserva, fechaRegistro) 
		VALUES(:nromesa, :nrosilla,  :dni, :nombre, :tipo, :nrocelular, :mail, :estado, :codigoreserva, :fechaRegistro)");		

		$consulta->execute(
		array(
		':nromesa'	=>	$nromesa,
		':nrosilla'	=>	$nrosilla,
		':dni'	=>	$dni,
		':nombre'	=>	$nombre,
		':tipo'	=>	$tipo,
		':nrocelular' => $nrocelular,
		':mail'	=>	$mail,
		':estado' => $estado,
		':codigoreserva' =>	$codigoreserva,
		':fechaRegistro' =>	$fechaRegistro,
		)
		);
		if ($consulta->rowCount() > 0){
			$data = 1;
			}else{
			$data = 0;
		}

		$Sql="INSERT INTO Reservas ( nombre, dni, tipo, nromesa, estado, codigoreserva )
		SELECT ventastarjetasdetalle.NombreAcomp, ventastarjetasdetalle.DNIAcomp, '4', '$nromesa' AS Expr1, '$estado' AS Expr2 , '$codigoreserva' AS Expr3
		FROM ventastarjetasdetalle
		WHERE ventastarjetasdetalle.DNI='$dni'";
		$resultado = $connect -> prepare($Sql); 
		$resultado -> execute(); 

        break;
		case "editar": //modificación
        /*$consulta = $connect->prepare("UPDATE usuarios SET codigo=:codigo, fecha=:fecha, apellidos=:apellidos, nombres=:nombres, genero=:genero, imagen=:imagen, estado=:estado WHERE id=:id");	
		
		$consulta->execute(
		array(
		':codigo'	=>	$codigo,
		':fecha'	=>	$fecha,
		':apellidos'	=>	$apellidos,
		':nombres'	=>	$nombres,
		':genero'	=>	$genero,
		':imagen'	=>	$imagen,
		':estado'		=>	$estado,
		':id'		=>	$id
		)
		);
		if ($consulta->rowCount()){
			$data = 1;
			}else{
			$data = 0;
		}  */     
		
		break;        
		
	}
	
	print json_encode($data, JSON_UNESCAPED_UNICODE);
	$conexion = NULL;
?>	