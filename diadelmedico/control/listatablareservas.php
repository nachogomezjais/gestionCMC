<?php 
include("config.php");

		$data = array(); // Array donde vamos a guardar los datos

		/*$sql1 = "SELECT id, nromesa, capacidad, ocupadas, libres FROM TablaMesas 
		ORDER BY nromesa";*/
		$sql1 = "SELECT nromesa, nrosilla, dni,nombre, tipo, nrocelular, mail, estado, nrosocio, mp ,fechaRegistro 
				FROM Reservas 
				ORDER BY fechaRegistro desc";
		$query = $connect -> prepare($sql1); 
		$query -> execute(); 
		$result=$query->fetchAll(PDO::FETCH_ASSOC);
		
		/*while($result = $query->fetch(PDO::FETCH_OBJ)){
			$data[]=$result;
			};*/
		
		
		foreach($result as $row){
		
		
		/*$C1="<button class='btn btn-success btn-circle btn-xl'>".$row['Columna1']."</button>";
		$C2="<button class='btn btn-success btn-circle btn-xl'>".$row['Columna2']."</button>";
		$C3="<button class='btn btn-success btn-circle btn-xl'>".$row['Columna3']."</button>";
		$C4="<button class='btn btn-success btn-circle btn-xl'>".$row['Columna4']."</button>";
		$C5="<button class='btn btn-success btn-circle btn-xl'>".$row['Columna5']."</button>";*/
		
		//$C1=$row['Columna1'];
		//$C2=$row['Columna2'];
		//$C3=$row['Columna3'];
		//$C4=$row['Columna4'];
		//$C5=$row['Columna5'];
		
		//$C1=$C1;
		
		//$op1="<button type='button' class='btn btn-success btn-circle btn-xl'>".$row['nromesa']."</button>";

		if($row['tipo']==NULL or $row['tipo']==1){
			//$ztipo = '<div class="badge badge-primary badge-pill"> Titular </div>';
			$ztipo = 'Titular';
			}elseif($row['tipo']==2){
			$ztipo = '<div class="badge badge-success badge-pill"> Conyugue </div>';				
			}elseif($row['tipo']==3){
			$ztipo = '<div class="badge badge-success badge-pill"> Hijo </div>';	
			}elseif($row['tipo']==4){
			//$ztipo = '<div class="badge badge-success badge-pill"> Acompa&ntildeante </div>';
			$ztipo = 'Acompa&ntildeante';				
		}
		
		//$op='<div class="text-center"><div class="btn-group"><button class="btn btn-danger btn-sm btnBorrar" title="Cancelar Reserva" zdoc="'.$row['dni'].'"><i class="material-icons">delete</i></button></div></div>';	
		//$op='<a class="dropdown-item btnBorrar" title="Cancelar Reserva" zdoc="'.$row['dni'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>Cancelar</a>';

		$op='<a class="dropdown-item btnBorrar"  zdoc="'.$row['dni'].'"><svg class="feather" viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></a>';
		$originalDate = $row['fechaRegistro'];
		$fecha = date("d/m/Y H:i:s", strtotime($originalDate));
		
		 $data[] = array(
			"nromesa"=>$row['nromesa'],
			"nrosilla"=>$row['nrosilla'],
			"dni"=>$row['dni'],
			"nombre"=>$row['nombre'],
			"ztipo"=>$ztipo,
			"nrocelular"=>$row['nrocelular'],
			"fecha"=>$fecha,
			"op"=>$op
			);
		}
		echo json_encode($data);

		
//print_r($data);
		//var_damp($data);		
?>