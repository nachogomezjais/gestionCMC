<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Facturaciones extends MY_Controller {
	protected $mes ;
	protected $anio;	
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		 
		$this->load->model('Usuariomasinfo_model');		


		$this->load->model('Factu_resu_model');					
		$this->load->model('Factu_deta_model');							
		$this->load->model('Mensajes_model');				
		if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
		
	}

	

	
    public function index()
    {
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  if (!isset($this->anio)) {
		$this->anio=date("Y");
	  }	
	  if (!isset($this->mes)) {	  
		$this->mes=date("m");
	  }
	  $this->fverfacpdo($this->mes,$this->anio);				
	}

	public function premenu()
	{
	  $user = $this->ion_auth->user()->row();
  	  $this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	
		

  	  $this->data['cer_vencida']=$this->Certificaciones_model->get_certi_vencidas($user->IDNroInscripcionEfector);	 
	  $this->data['alerta_menu']=$this->Usuariomasinfo_model->get_alertas($user->IDNroInscripcionEfector);	 
		
		
	  $this->data['qcertificaciones']=$this->Certificaciones_model->get_certificaciones($user->IDNroInscripcionEfector);	 		 
	  $this->data['qmasinfo']=$this->Usuariomasinfo_model->get_masinfo($user->IDNroInscripcionEfector);	 		 		
	  $this->data['qmensajes']=$this->Mensajes_model->get_titulocorto($user->IDNroInscripcionEfector);	 		 		
	
	}

	public function fverunafactu($fmes=0,$fanio=0,$idos=0,$presenta=0,$id_Sanatorio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Login"; 
	  $vista_usar=$this->config->item("vista_usar");	  
	 // por ahora no hay premenu 
	  $this->premenu();
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	 // $this->data['detaFactu'] = $this->Factu_deta_model->get_detallefactu($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
	  
	  $this->data['encaFactu']=	$this->Factu_resu_model->get_encab_detafac($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
	  $this->data['fmes']=$fmes;
	  $this->data['fanio']=$fanio;
	  
	  //$sql=$this->db->last_query();	  
	  //log_message('error',print_r('quiero saberrrree',TRUE));			
	  //log_message('error',print_r($sql,TRUE));	
	  	 
	  $this->data['resuFactu']=$this->Factu_deta_model->get_detallefactu_totales($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);	  
	  $sql=$this->db->last_query();	  
	  log_message('error',print_r('resu factu',TRUE));			
	  log_message('error',print_r($sql,TRUE));		  
	  
	  
	  $this->data['totFactu']=$this->Factu_deta_model->get_sum_detafac($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);




	  
 	  switch($vista_usar)	{
		case 0:	
			  $this->data['xMenu']=array("","active","","");			  
			  $this->data['pie_js'] ='facturaciones/unafactu_js';
			  $this->render( 'facturaciones/unafactu'); 		
		case 1:		
		
		
			$this->data['pie_js'] ='facturaciones/unafactu_js';		
			//seteo menu activo			
			$this->data['xMenu']=op_menu(2);						

			$this->data['xOpcion']=0;
		
			$this->render( 'facturaciones/unafactu_b4','autob4_master'); 		
			break;
	  }
	}

	public function fverSubcodigo($fmes=0,$fanio=0,$idos=0,$presenta=0,$id_Sanatorio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Login"; 
	  $vista_usar=$this->config->item("vista_usar");	  
	 // por ahora no hay premenu 
	  $this->premenu();
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	 // $this->data['detaFactu'] = $this->Factu_deta_model->get_detallefactu($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
	  

	  $this->data['fmes']=$fmes;
	  $this->data['fanio']=$fanio;
	  
	  //$sql=$this->db->last_query();	  
	  //log_message('error',print_r('quiero saberrrree',TRUE));			
	  //log_message('error',print_r($sql,TRUE));	
	  	 
	  $this->data['resuFactu']=$this->Factu_deta_model->get_detallefactu_subcodigo($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);	  
	  
	  $sql=$this->db->last_query();	  
	  log_message('error',print_r('resu factu',TRUE));			
	  log_message('error',print_r($sql,TRUE));		  
	  
	  
	  //$this->data['totFactu']=$this->Factu_deta_model->get_sum_detafac($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);




	  
 	  switch($vista_usar)	{
		case 0:	
			  $this->data['xMenu']=array("","active","","");			  
			  $this->data['pie_js'] ='facturaciones/unafactu_js';
			  $this->render( 'facturaciones/unafactu'); 		
		case 1:		
		
		
			$this->data['pie_js'] ='facturaciones/unafactusubco_js';		
			//seteo menu activo			
			$this->data['xMenu']=op_menu(2);						

			$this->data['xOpcion']=0;
		
			$this->render( 'facturaciones/unafactu_subcodigo','autob4_master'); 		
			break;
	  }
	}

	public function fverunafactu_dtable($fmes=0,$fanio=0,$idos=0,$presenta=0,$id_Sanatorio=0)
		 {
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		//log_message('error',print_r('preage id en liquis pdo',TRUE));									
		//log_message('error',print_r($preage_id,TRUE));						
		
			//$mes='03';
			//$anio='2018';
			
			
			// Datatables Variables
			$draw = intval($this->input->get("draw"));
			$start = intval($this->input->get("start"));
			$length = intval($this->input->get("length"));


			$order = $this->input->get("order");

			$col = 0;
			$dir = "";
			if(!empty($order)) {
				foreach($order as $o) {
					$col = $o['column'];
					$dir= $o['dir'];
				}
			}

			if($dir != "asc" && $dir != "desc") {
				$dir = "asc";
			}

			$columns_valid = array(
				"nroorden", 			
				"FecRealizacion", 				
				"NroAfiliado", 
				"apno", 
				"NomCodigo", 
				"NomDescripcion",
				"cantidad",
				"THonorarios",
				"tGastos",
				"total"
			);

			if(!isset($columns_valid[$col])) {
				$order = null;
			} else {
				$order = $columns_valid[$col];
			}



			$detalle = $this->Factu_deta_model->get_detallefactu($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id,$start, $length, $order, $dir);
     
			 $sql=$this->db->last_query();
			log_message('error',print_r('quiero ver tengo que sumrizar porque total0 ',TRUE));						 
			log_message('error',print_r($sql,TRUE));			
			
//			log_message('error',print_r($detalle,TRUE));			
			
			$data = array();
			//	log_message('error',print_r('antes de for each',TRUE));			
			//$felix ="estoy limpia";
			foreach($detalle->result() as $r) {
				//  $felix="ya nooooo	 ";
				 // log_message('error',print_r('hay datoSSSD  F FELIIII JFIEI IIIFEFE',TRUE));			

				   $data[] = array(
						$r->nroorden,
						$r->FecRealizacion,
						$r->NroAfiliado,
						$r->apno,						
						$r->NomCodigo,
						$r->NomDescripcion,
						$r->cantidad,
						$r->THonorarios,
						$r->tGastos,
						$r->total,
				   );
			  }
			  $total_liq = $this->Factu_deta_model->get_canti_detafac($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
  			  
		//	  $sql=$this->db->last_query();
			//  log_message('error',print_r($sql,TRUE));			
			  
	//		  log_message('error',print_r($felix,TRUE));						  
			  
			  $output = array(
				   "draw" => $draw,
					 "recordsTotal" => $total_liq,
					 "recordsFiltered" => $total_liq,
					 "data" => $data
				);
			//  log_message('error',print_r(json_encode($output),TRUE));							
			  echo json_encode($output);
			  exit();
		 }	 	

	public function fverunafactu_subcodigo_dtable($fmes=0,$fanio=0,$idos=0,$presenta=0,$id_Sanatorio=0)
		 {
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		//log_message('error',print_r('preage id en liquis pdo',TRUE));									
		//log_message('error',print_r($preage_id,TRUE));						
		
			//$mes='03';
			//$anio='2018';
			
			
			// Datatables Variables
			$draw = intval($this->input->get("draw"));
			$start = intval($this->input->get("start"));
			$length = intval($this->input->get("length"));


			$order = $this->input->get("order");

			$col = 0;
			$dir = "";
			if(!empty($order)) {
				foreach($order as $o) {
					$col = $o['column'];
					$dir= $o['dir'];
				}
			}

			if($dir != "asc" && $dir != "desc") {
				$dir = "asc";
			}

			$columns_valid = array(
				"IDObraSocial", 			
				"sigla", 							
				"nropresentacion", 							
				"presentacion", 											
				"codigoanaanaefector", 							
				"NomCodigo", 
				"NomDescripcion",
				"NroAfiliado", 
				"apno", 
				"cantidad",
				"THonorarios",
				"tGastos",
				"Precio"
			);

			if(!isset($columns_valid[$col])) {
				$order = null;
			} else {
				$order = $columns_valid[$col];
			}



			$detalle = $this->Factu_deta_model->get_detallefactu_subcodigox($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id,$start, $length, $order, $dir);
     
			 $sql=$this->db->last_query();
			log_message('error',print_r('quiero ver tengo que sumrizar porque total0 ',TRUE));						 
			log_message('error',print_r($sql,TRUE));			
			
//			log_message('error',print_r($detalle,TRUE));			
			
			$data = array();
			//	log_message('error',print_r('antes de for each',TRUE));			
			//$felix ="estoy limpia";
			foreach($detalle->result() as $r) {
				//  $felix="ya nooooo	 ";
				 // log_message('error',print_r('hay datoSSSD  F FELIIII JFIEI IIIFEFE',TRUE));			

				   $data[] = array(
						$r->IDObraSocial.'-'.$r->sigla,
						$r->nropresentacion.'-'.$r->presentacion,
						$r->codigoanaanaefector,
						$r->NroAfiliado,
						$r->apno,						
						$r->NomCodigo,
						$r->NomDescripcion,
						$r->cantidad,
						$r->THonorarios,
						$r->tGastos,
						$r->Precio,
				   );
			  }
			  $total_liq = $this->Factu_deta_model->get_canti_detafac_subcodigo($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
  			  
		//	  $sql=$this->db->last_query();
			//  log_message('error',print_r($sql,TRUE));			
			  
	//		  log_message('error',print_r($felix,TRUE));						  
			  
			  $output = array(
				   "draw" => $draw,
					 "recordsTotal" => $total_liq,
					 "recordsFiltered" => $total_liq,
					 "data" => $data
				);
			//  log_message('error',print_r(json_encode($output),TRUE));							
			  echo json_encode($output);
			  exit();
		 }	 	

	
	public function fverfacpdo($mes,$anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');			
      $this->data['title']= "Login"; 
	  $vista_usar=$this->config->item("vista_usar");
	  
	  //$sql=$this->db->last_query();
	  
	  $this->data['Mes']=$mes;			
	  $this->data['Anio']=$anio;			
	  $this->data['preage_id']=$preage_id;
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  


	  $this->premenu();
 	  switch($vista_usar)	{
		case 0:	
	  
		  $this->data['xMenu']=array("","","active","");			  
		  $this->data['pie_js'] ='facturaciones/factu_por_pdo_js';
		  $this->render( 'facturaciones/factu_por_pdo_gris'); 		
		case 1:		
			$this->data['pie_js'] ='facturaciones/factu_por_pdo_js';		
			// seteo opcion de menu activa
			$this->data['xMenu']=op_menu(2);									

			$this->data['xOpcion']=0;
		
			$this->render( 'facturaciones/factu_por_pdo_b4','autob4_master'); 		
			break;
		
	  }
		
	
	}
	
	

	
	public function fverfactu_pdf($mes,$anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		//log_message('error',print_r('preage id en liquis pdo',TRUE));									
		//log_message('error',print_r($preage_id,TRUE));						
			
		// enviamos el cabezal de la tabla
        $arrHeading = array('Presentacion', 'Obra Social','Sanatorio','Tipo','Unid.Paga','TUG','TUH','Total');


		
 // obtenemos los datos resultantes de la consulta

		$arrData = $this->Factu_resu_model->get_resumenfactu_pdo_pdf($mes,$anio,$preage_id);
			
  // enviaremos el titulo
        $sTitulo    = 'Facturación del Periodo '.$mes.'/'.$anio; 
        $sNombreArchi='Factu_'.$mes.'_'.$anio.'.pdf';
        // generamos el pdf
      generar_pdf($arrHeading,$arrData,$sTitulo,$sNombreArchi);
		
	
	}
	
	public function fverunaliqui($lmes=0,$lanio=0,$lnumero=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Login"; 
	 // por ahora no hay premenu 
	  $this->premenu();
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  $this->data['osLiquis'] = $this->Liquidacion_os_model->get_osliquidadas($preage_id,$lanio,$lmes,$lnumero);
	  
	  $this->data['desLiquis'] = $this->Liquidacion_descuentos_model->get_descu_liquidados($preage_id,$lanio,$lmes,$lnumero);

		//	$sql=$this->db->last_query();
		//	log_message('error',print_r($sql,TRUE));			
	  
	  $this->data['xMenu']=array("","active","","");			  
 	  $this->data['pie_js'] ='liquidaciones/unaliqui_js';
      $this->render( 'liquidaciones/unaliqui_gris'); 		
		
	
	}
	public function factus_pdo($mes,$anio)
		 {
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		
			//$mes='03';
			//$anio='2018';
			
			
			// Datatables Variables
			$draw = intval($this->input->get("draw"));
			$start = intval($this->input->get("start"));
			$length = intval($this->input->get("length"));


			$order = $this->input->get("order");

			$col = 0;
			$dir = "";
			if(!empty($order)) {
				foreach($order as $o) {
					$col = $o['column'];
					$dir= $o['dir'];
				}
			}

			if($dir != "asc" && $dir != "desc") {
				$dir = "asc";
			}

			$columns_valid = array(
				"Presentacion", 			
				"des_presentacion", 				
				"IDObraSocial", 
				"sigla", 
				"CodigoSanatorio", 
				"Sanatorio", 				
				"tipo_unidad", 				
				"tug", 
				"tuh", 
				"total",
				"id_Tipo"
			);

			if(!isset($columns_valid[$col])) {
				$order = null;
			} else {
				$order = $columns_valid[$col];
			}



			$detalle = $this->Factu_resu_model->get_resumenfactu_pdo($mes,$anio,$preage_id,$start, $length, $order, $dir);
			
		//	$sql=$this->db->last_query();
			
		//	log_message('error',print_r('que devuelve en el ajax ver felix',TRUE));						
		//	log_message('error',print_r($sql,TRUE));			
			
//			log_message('error',print_r($detalle,TRUE));			
			
			$data = array();
			//	log_message('error',print_r('antes de for each',TRUE));			
			//$felix ="estoy limpia";
			foreach($detalle->result() as $r) {
				//  $felix="ya nooooo	 ";
				 // log_message('error',print_r('hay datoSSSD  F FELIIII JFIEI IIIFEFE',TRUE));			

				   $data[] = array(
						$r->Presentacion.' '.$r->des_presentacion,
						$r->IDObraSocial.' '.$r->sigla,
						$r->CodigoSanatorio.' '.$r->Sanatorio,
						$r->Tipo,						
						$r->tipo_unidad,
						$r->tug,
						$r->tuh,
						$r->total,
						$r->id_Tipo,
						$r->Presentacion,
						$r->IDObraSocial,
						$r->CodigoSanatorio,
				   );
			  }
			  $total_liq = $this->Factu_resu_model->get_canti_resumenfactu_pdo($mes,$anio,$preage_id);
  			  
			 // $sql=$this->db->last_query();
			  //log_message('error',print_r($sql,TRUE));			
			  
	//		  log_message('error',print_r($felix,TRUE));						  
			  
			  $output = array(
				   "draw" => $draw,
					 "recordsTotal" => $total_liq,
					 "recordsFiltered" => $total_liq,
					 "data" => $data
				);
			//  log_message('error',print_r(json_encode($output),TRUE));							
			  echo json_encode($output);
			  exit();
		 }	 		
	
public function get_DetalleFactu_Totales()
 {
        $pMes = $this->input->post('pMes');
        $pAnio = $this->input->post('pAnio');
        $pOs = $this->input->post('pOs');		
        $pPresenta = $this->input->post('pPresenta');		
        $pid_Sanatorio = $this->input->post('pid_Sanatorio');				
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		
		
        if(isset($pPresenta) and !empty($pPresenta)){
			if ($pPresenta==1) {
				$records = $this->Factu_deta_model->get_detallefactu_totales($pMes,$pAnio,$pOs,$pPresenta,$pid_Sanatorio,$preage_id);
				
				$sql=$this->db->last_query();
				log_message('error',print_r($sql,TRUE));			
				
				$output = '';
				$output .='<div class="table-responsive mailbox-messages ">   
				  <table class="table table-hover table-striped table-bordered table-fixed">
					<tr>
					  <th>Presentacion</th>
					  <th>SubCodigo</th>
					  <th>Cod.Pract</th>				  
					  <th>Práctica</th>				  				  
					  <th>Sanatorio</th>				  				  				  				  					  
					  <th>Cantid.</th>				  				  				  
					  <th>Honor.</th>				  				  				  				  				  
					  <th>Gastos</th>				  				  				  				  				  				  
					  <th>Categ.</th>				  				  				  				  				  				  
					  <th>Total</th>				  				  				  				  				  				  
					</tr>';
				$tcantidad=0;
				$thonor=0;
				$tgasto=0;
				$tcateg=0;
				$ttotal=0;	
				foreach($records->result_array() as $row){
					 $output .='<tr>
					  <td>'.$row["nropresentacion"].'-'.$row["presentacion"].'</td>
					  <td>'.$row["codigoanaanaefector"].'</td>				  
					  <td>'.$row["nomcodigo"].'</td>				  				  
					  <td>'.$row["nomdescripcion"].'</td>
					  <td>'.$row["codigosanatorio"].'-'.$row["sanatorio"].'</td>
					  <td>'.$row["Cantidades"].'</td>
					  <td>'.$row["honorarios"].'</td>				  
					  <td>'.$row["gastos"].'</td>
					  <td>'.$row["categoria"].'</td>
					  <td>'.$row["total"].'</td>				  
					</tr>';
					$tcantidad += $row["Cantidades"];
					$thonor += $row["honorarios"];
					$tgasto += $row["gastos"];
					$tcateg += $row["categoria"];
					$ttotal += $row["total"];

				}
				$output .='<tr>
					<th colspan="5" class="text-right"> TOTALES ....  </th>
					<th> '.$tcantidad.' </th>				
					<th> '.$thonor.' </th>				
					<th> '.$tgasto.' </th>								
					<th> '.$tcateg.' </th>								
					<th> '.$ttotal.' </th>								
				</tr>';
				$output .='              </table> </div>';
			}
			else {
				$records = $this->Factu_deta_model->get_detallefactu_paraliqui($pMes,$pAnio,$pOs,$pPresenta,$pid_Sanatorio,$preage_id);
				
				$sql=$this->db->last_query();
				log_message('error',print_r($sql,TRUE));			
				
				$output = '';
				$output .='<div id="div1"> <div class="table-responsive mailbox-messages">   
				  <table class="table table-striped w-auto">
					<tr>
					  <th>Presentacion</th>
					  <th>SubCodigo</th>
					  <th>CodAfil</th>
					  <th>Afiliado</th>					  
					  <th>Cod.Pract</th>				  
					  <th>Práctica</th>				  				  
					  <th>Sanatorio</th>				  				  				  				  
					  <th>Cantid.</th>				  				  				  
					  <th>Honor.</th>				  				  				  				  				  
					  <th>Gastos</th>				  				  				  				  				  				  
					  <th>Categ.</th>				  				  				  				  				  				  
					  <th>Total</th>				  				  				  				  				  				  
					</tr>';
				$tcantidad=0;
				$thonor=0;
				$tgasto=0;
				$tcateg=0;
				$ttotal=0;	
				foreach($records->result_array() as $row){
					 $output .='<tr>
					  <td>'.$row["nropresentacion"].'-'.$row["presentacion"].'</td>
					  <td>'.$row["codigoanaanaefector"].'</td>				  
					  <td>'.$row["nroafiliado"].'-'.$row["cmbo"].'</td>					  
					  <td>'.$row["apno"].'</td>				  
					  <td>'.$row["nomcodigo"].'</td>				  				  
					  <td>'.$row["nomdescripcion"].'</td>
					  <td>'.$row["codigosanatorio"].'-'.$row["sanatorio"].'</td>					  
					  <td>'.$row["cantidad"].'</td>
					  <td>'.$row["thonorarios"].'</td>				  
					  <td>'.$row["tgastos"].'</td>
					  <td>'.$row["importecategoria"].'</td>
					  <td>'.$row["precio"].'</td>				  
					</tr>';
					$tcantidad += $row["cantidad"];
					$thonor += $row["thonorarios"];
					$tgasto += $row["tgastos"];
					$tcateg += $row["importecategoria"];
					$ttotal += $row["precio"];

				}
				$output .='<tr>
					<th colspan="6" class="text-right"> TOTALES ....  </th>
					<th> '.$tcantidad.' </th>				
					<th>  </th>				
					<th> '.$thonor.' </th>				
					<th> '.$tgasto.' </th>								
					<th> '.$tcateg.' </th>								
					<th> '.$ttotal.' </th>								
				</tr>';
				$output .='              </table> </div></div>';				
				
			}
            echo $output;
        }
        else {
         echo '<center><ul class="list-group"><li class="list-group-item">'.'No hay datos'.'</li></ul></center>';
        }
 }		 

}	