<?php

require_once("conexion.php");
$data1 = array();
	
//$consulta = "SELECT IDNroInscripcion, Nombre, MatriculaProvincial, Documento, CelularParticular FROM LegajoMedico";
//                      LegajoMedico.CelularParticular, LegajoMedico.TelefonoParticular, LegajoMedico.Sexo, YEAR(Now()) - YEAR(LegajoMedico.FechaNac) AS Edad, 

$consulta = "SELECT LegajoMedico.IDNroInscripcion, LegajoMedico.Nombre, LegajoMedico.MatriculaProvincial, TipodeMedicos.Descripcion, LegajoMedico.FechaInscripcion, 
                      LegajoMedico.CelularParticular, LegajoMedico.TelefonoParticular, LegajoMedico.Sexo, YEAR(Now()) - YEAR(LegajoMedico.FechaNac) AS Edad, 
                      Departamentos.Departamento, LegajoMedico.PrestadorPami, LegajoMedico.TipoDoc, LegajoMedico.Documento, LegajoMedico.EMail, LegajoMedico.TipoSocio
FROM         LegajoMedico INNER JOIN
                      TipodeMedicos ON LegajoMedico.TipoSocio = TipodeMedicos.TipoMedicos INNER JOIN
                      Departamentos ON LegajoMedico.IDDepartamento = Departamentos.IDDepartamento
WHERE     (LegajoMedico.TipoSocio = 1) OR
					  (LegajoMedico.TipoSocio = 2) OR
                      (LegajoMedico.TipoSocio = 3) OR
                      (LegajoMedico.TipoSocio = 4) OR
					  (LegajoMedico.TipoSocio = 5) OR
					  (LegajoMedico.TipoSocio = 6) OR
					  (LegajoMedico.TipoSocio = 7) OR
					  (LegajoMedico.TipoSocio = 8) OR
					  (LegajoMedico.TipoSocio = 9) OR
					  (LegajoMedico.TipoSocio = 11) OR
                      (LegajoMedico.TipoSocio = 15)";

        $resultado = $conexion ->prepare($consulta);
        $resultado->execute();
        $data=$resultado->fetchAll();

	    //var_dump($data);
	foreach($data as $row){
		
		/*if($row['TipoSocio']==NULL or $row['TipoSocio']==11){
			$Descripcion = '<div class="badge badge-warning badge-pill">Vitalicio Pasivo sin/CC</div>';
			}elseif($row['TipoSocio']==4){
			$Descripcion = '<div class="badge badge-secondary badge-pill">Vitalicio Pasivo con/CC</div>';				
			}elseif($row['TipoSocio']==3){
			$Descripcion = '<div class="badge badge-primary badge-pill">Vitalicio Activo</div>';	
			}elseif($row['TipoSocio']==1){
			$Descripcion = '<div class="badge badge-success badge-pill">Activo</div>';	
		}*/
		
		/*if($row['TipoSocio']==NULL or $row['TipoSocio']==11){
			$Descripcion = 'Vitalicio Pasivo sin/CC';
			}elseif($row['TipoSocio']==4){
			$Descripcion = 'Vitalicio Pasivo con/CC';				
			}elseif($row['TipoSocio']==3){
			$Descripcion = 'Vitalicio Activo';	
			}elseif($row['TipoSocio']==1){
			$Descripcion = 'Activo';	
		}*/		
		
		//$originalDate = $row['fecha'];
		//$fecha = date("d-m-Y", strtotime($originalDate));
		
		$originalDate = $row['FechaInscripcion'];
		$fecha = date("d/m/Y", strtotime($originalDate));
		
		
		// $op =' <button class="btn btn-datatable btn-icon btn-transparent-dark mr-2" IDNroInscripcion="dropdownMenuButton" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-vertical"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg></button>
		// <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
		
        // <a class="dropdown-item view" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg> Ver detalles</a>
		
        // <a class="dropdown-item update" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg> Editar</a>
		
        // <a class="dropdown-item btnBorrar" href="#!" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg class="feather" viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg> Eliminar</a>
		// </div>';

		//<!--<button class="btn btn-datatable btn-icon btn-transparent-dark btnBorrar" IDNroInscripcion="'.$row['IDNroInscripcion'].'"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></button>';-->

		$notif =' <a class="btn btn-success btnVerNotas" href="#" '.$row['MatriculaProvincial'].'"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-envelope-check-fill" viewBox="0 0 16 16">
		<path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.026A2 2 0 0 0 2 14h6.256A4.5 4.5 0 0 1 8 12.5a4.49 4.49 0 0 1 1.606-3.446l-.367-.225L8 9.586zM16 4.697v4.974A4.5 4.5 0 0 0 12.5 8a4.5 4.5 0 0 0-1.965.45l-.338-.207z"/>
		<path d="M16 12.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0m-1.993-1.679a.5.5 0 0 0-.686.172l-1.17 1.95-.547-.547a.5.5 0 0 0-.708.708l.774.773a.75.75 0 0 0 1.174-.144l1.335-2.226a.5.5 0 0 0-.172-.686"/>
		</svg>';
		
		
		$op ='<a class="btn btn-info"
		href="http://cirmedcat.org.ar/legajos/?mp='.$row['MatriculaProvincial'].'" target="_blank">
		<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
			fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
			<path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
			<path d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
		</svg>
		</a>';

		$data1[] = array(
		"IDNroInscripcion"=>$row['IDNroInscripcion'],
		"Nombre"=>$row['Nombre'],
		"MatriculaProvincial"=>$row['MatriculaProvincial'],
		"Descripcion"=>$row['Descripcion'],
		"Departamento"=>$row['Departamento'],
		"CelularParticular"=>$row['CelularParticular'],
		"EMail"=>$row['EMail'],					
		"fecha"=>$fecha,
		"notif"=>$notif,		
		"accion"=>$op,
		);
	}
	echo json_encode($data1);
?>	