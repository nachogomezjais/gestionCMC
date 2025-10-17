<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Liquidaciones extends MY_Controller {
	protected $mes ;
	protected $anio;	
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		
		$this->load->model('Liqui_totalxsocio_model');				
		$this->load->model('Liquidacion_os_model');			
		$this->load->model('Mensajes_model');				
		
		$this->load->model('Liquidacion_descuentos_model');						
		
		$this->load->model('Factu_resu_model');						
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
	  $this->fverliqui($this->mes,$this->anio);				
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
	
	public function fverliqui($mes,$anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Liquidacion"; 
	  $vista_usar=$this->config->item("vista_usar");
	  //$sql=$this->db->last_query();
	  
	  $this->data['Mes']=$mes;			
	  $this->data['Anio']=$anio;			
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  $this->data['xMenu']=array("","active","","");			  

 	  switch($vista_usar)	{
		case 0:	
			$this->data['pie_js'] ='liquidaciones/liqui_por_pdo_js';		
			$this->render( 'liquidaciones/liqui_por_pdo_gris'); 
			break;
		case 1:		
			$this->data['pie_js'] ='liquidaciones/liqui_por_pdo_js';	
			//seteo menu activo			
			$this->data['xMenu']=op_menu(1);						
			


			$this->data['xOpcion']=0;
		
			$this->render( 'liquidaciones/liqui_por_pdo_b4','autob4_master'); 		
			break;
		
	  }
	}
	
	public function fverliqui_pdf($mes,$anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		//log_message('error',print_r('preage id en liquis pdo',TRUE));									
		//log_message('error',print_r($preage_id,TRUE));						
			
		// enviamos el cabezal de la tabla
        $arrHeading = array('Liquidación', 'Recibo','Fecha','Subtotal','Descuentos','Total');


		
 // obtenemos los datos resultantes de la consulta
        $arrData  = $this->Liqui_totalxsocio_model->get_liquispdo_pdf($mes,$anio,$preage_id);

  // enviaremos el titulo
        $sTitulo    = 'Liquidaciones del Periodo '.$mes.'/'.$anio; 
        $sNombreArchi='Liquis_'.$mes.'_'.$anio.'.pdf';
        // generamos el pdf
      generar_pdf($arrHeading,$arrData,$sTitulo,$sNombreArchi);
		
	
	}
	
	public function fverunaliqui($lmes=0,$lanio=0,$lnumero=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $vista_usar=$this->config->item("vista_usar");			
      $this->data['title']= "Liquidación Nro: ".$lmes."/".$lanio."-".$lnumero ; 
	 // por ahora no hay premenu 
	  $this->premenu();
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  $this->data['lmes']=$lmes;
	  $this->data['lanio']=$lanio;
	  $this->data['lnumero']=$lnumero;
	  $this->data['xTotal']=0;	  
	  
	//  $this->data['osLiquis'] = $this->Liquidacion_os_model->get_osliquidadas($preage_id,$lanio,$lmes,$lnumero);
	//		$sql=$this->db->last_query();
	//		log_message('error',print_r('CANDENA SQL',TRUE));						
	//		log_message('error',print_r($sql,TRUE));			
	  
	  $this->data['desLiquis'] = $this->Liquidacion_descuentos_model->get_descu_liquidados($preage_id,$lanio,$lmes,$lnumero);
	  $this->data['desRojos'] = $this->Liquidacion_descuentos_model->get_rojos_liquidados($preage_id,$lanio,$lmes,$lnumero);								 

	  //$sql=$this->db->last_query();
      //log_message('error',print_r($sql,TRUE));			

 	  switch($vista_usar)	{
		case 0:	
   		    $this->data['xMenu']=array("","active","","");			  
			$this->data['pie_js'] ='liquidaciones/unaliqui_js';
			$this->render( 'liquidaciones/unaliqui_gris'); 		
		    break;
		case 1:  
			$this->data['totLiqui'] =$this->Liqui_totalxsocio_model->get_unaliqui_totales($preage_id,$lanio,$lmes,$lnumero);
			$this->data['pie_js'] ='liquidaciones/unaliqui_js';		
			//seteo menu activo			
			$this->data['xMenu']=op_menu(1);						


			$this->data['xOpcion']=0;
		
			$this->render( 'liquidaciones/unaliqui_b4','autob4_master'); 		
			break;
	  } 
	
	}
// -- Fin fverunaliqui ---//

// ver una liquidacion en pdf
// todo el codigo pdf va a quedar aquii

	


	// .fin genera pdf de una liquidaciones
	
	public function os_liquidadas($lanio,$lmes,$lnumero)
		 {
			if (!$this->ion_auth->logged_in()) 
				{	
					 redirect('user/login'); 
				}
			$preage_id=$this->session->userdata('IDNroInscripcionEfector');
			 
			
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
				"Periodo", 
				"Id_OS", 
				"Sigla", 
				"Nro_Pres",
				"Cod_Sanat", 
				"Porcentaje",
				"Tipo",
				"TUH",
				"TUG",
				"Total"
			);

			if(!isset($columns_valid[$col])) {
				$order = null;
			} else {
				$order = $columns_valid[$col];
			}




			$detalle =$this->Liquidacion_os_model->get_osliquidadas($preage_id,$lanio,$lmes,$lnumero,$start, $length, $order, $dir);
			//$sql=$this->db->last_query();
			//log_message('error',print_r('en ajax',TRUE));						
			//log_message('error',print_r($sql,TRUE));			

			$data = array();

			foreach($detalle->result() as $r) {

				   $data[] = array(
						"0",
						$r->Periodo,
						$r->Id_OS,
						$r->Sigla,
						$r->Nro_Pres,
						$r->Cod_Sanat,
						$r->Porcentaje,
						$r->Tipo,
						$r->TUH,
						$r->TUG,
						$r->Total					
				   );
			  }
			  $total_liq = $this->Liquidacion_os_model->get_canti_osliquidadas($preage_id,$lanio,$lmes,$lnumero);
			  
			  //$total_liq=0;
			  
			  $output = array(
				   "draw" => $draw,
					 "recordsTotal" => $total_liq,
					 "recordsFiltered" => $total_liq,
					 "data" => $data
				);
			  echo json_encode($output);
			  exit();
		 }	 	

	public function os_factu_resumen($zmes,$zanio,$id_os,$zpresen,$idSanat)
		 {
			if (!$this->ion_auth->logged_in()) 
				{	
					 redirect('user/login'); 
				}
			$preage_id=$this->session->userdata('IDNroInscripcionEfector');


			$detalle =$this->Factu_resu_model->get_resumenfactu($zmes,$zanio,$id_os,$zpresen,$idSanat,$preage_id);
			

			//$sql=$this->db->last_query();
			//log_message('error',print_r('en resumen factu',TRUE));						
			//log_message('error',print_r($sql,TRUE));			
			
			echo  json_encode( $detalle )  ;				

		 }	 	

	
	public function liquis_pdo($mes,$anio)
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
				"Liquidacion", 			
				"Fecha_Liquidacion", 				
				"NroRecibo", 
				"Subtotal", 
				"Descuentos", 
				"Total",
				"NroLiquiCMC",
				"Mes_Liqui",
				"Anio_Liqui",
				"Nro_Liqui"
			);

			if(!isset($columns_valid[$col])) {
				$order = null;
			} else {
				$order = $columns_valid[$col];
			}



			$detalle = $this->Liqui_totalxsocio_model->get_liquispdo($mes,$anio,$preage_id,$start, $length, $order, $dir);
			
			$sql=$this->db->last_query();
			
			//log_message('error',print_r('cADENA SQL',TRUE));						
			//log_message('error',print_r($sql,TRUE));			
			
//			log_message('error',print_r($detalle,TRUE));			
			
			$data = array();
			//	log_message('error',print_r('antes de for each',TRUE));			
			//$felix ="estoy limpia";
			foreach($detalle->result() as $r) {
				//  $felix="ya nooooo	 ";
				 // log_message('error',print_r('hay datoSSSD  F FELIIII JFIEI IIIFEFE',TRUE));			

				   $data[] = array(
						$r->Liquidacion,
						$r->Fecha_Liquidacion,
						$r->NroRecibo,
						$r->Subtotal,						
						$r->Descuentos,
						$r->Total,
						$r->NroLiquiCMC,
						$r->Mes_Liqui,
						$r->Anio_Liqui,
						$r->Nro_Liqui,
				   );
			  }
			  $total_liq = $this->Liqui_totalxsocio_model->get_canti_liquispdo($preage_id,$mes,$anio);
  			  
			  //$sql=$this->db->last_query();
			  //log_message('error',print_r($sql,TRUE));			
			  
	//		  log_message('error',print_r($felix,TRUE));						  
			  
			  $output = array(
				   "draw" => $draw,
					 "recordsTotal" => $total_liq,
					 "recordsFiltered" => $total_liq,
					 "data" => $data
				);
			  //log_message('error',print_r(json_encode($output),TRUE));							
			  echo json_encode($output);
			  exit();
		 }	 	
		 
public function fverunaliqui_pdf($lmes=0,$lanio=0,$lnumero=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $vista_usar=$this->config->item("vista_usar");			
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');	  
 // incluimos el plugin
//		require_once(base_url().'/libraries/tcpdf/config/lang/spa.php');
//	 require_once(base_url().'application/libraries/tcpdf/tcpdf.php');
	$this->load->library('Pdf');
// create a PDF object
	$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
 
	$pdf->SetCreator(PDF_CREATOR);
	$pdf->SetAuthor('Felix Cusipuma');
//	$pdf->SetTitle('preuba.pdf');
 
	$pdf->setPrintHeader(false); 
	$pdf->setPrintFooter(false);
	$pdf->SetMargins(10, 10, 10, false); 
	$pdf->SetAutoPageBreak(true, 10); 
//	$pdf->SetFont('Helvetica', '', 8);
	$pdf->addPage();
 
	$totLiqui =$this->Liqui_totalxsocio_model->get_unaliqui_totales($preage_id,$lanio,$lmes,$lnumero);	

	$pdf->SetFont('helvetica', 'B', 12);
	//$pdf->setCellHeightRatio(1.25);


	$pdf->Cell(198,8,'Circulo Médico de Catamarca','LTR');

	$pdf->Image('images/logocmcv2_sm.png', 175, 12, 30, 25, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false);
	$pdf->Ln(8);
	$pdf->SetFont('times', ' ', 8);
	
	$pdf->Cell(198,6,'Av. Hipolito Irigoyen 1233 4700 - S. FDO. Del V. De Catamarca','LR');
	$pdf->Ln(6);
	$pdf->Cell(198,6,'NO RESPONSABLE IVA	','LR');
	$pdf->Ln(6);
	$pdf->Cell(99,6,'CUIT: 30-70723224-9 - INGRESOS BRUTOS: 1164','L');
	$pdf->Cell(99,6,'INICIO DE ACTIVIDADES: 18/08/2000','R');
	$pdf->Ln(6);
	$pdf->SetFont('timesB', 'B', 14);	
	$pdf->Cell(198,6,'ANTICIPO CUENTA DE VENTA Y LÍQUIDO PRODUCTO','LR',0,'C');

	$pdf->Ln(6);
	$pdf->Cell(198,6,'(Recibo de Liquidación Honorarios Médicos)','LR',0,'C');
	$pdf->SetFont('helvetica', '', 8);	
	$UnaLiqui[]=$this->Liqui_totalxsocio_model->get_unaliqui_pdf($lmes,$lanio,$lnumero,$preage_id);

	$sql=$this->db->last_query();
	log_message('error',print_r('en una liqui pdf',TRUE));						
	log_message('error',print_r($sql,TRUE));			
	log_message('error',print_r($UnaLiqui,TRUE));			
	$pdf->Ln(6);
	$pdf->Cell(198,6,'Recibo Nro: 001-'.$UnaLiqui[0][0][1],'LRT');

	$pdf->Ln(6);
	$pdf->Cell(198,6,'Anticipo Liq. Nro:'.$UnaLiqui[0][0][6]. ' -  Fecha:'.$UnaLiqui[0][0][2],'LR');
	$pdf->Ln(6);
	$pdf->Cell(66,6,'Mes Liquidación: '.$lmes,'LRTB');
	$pdf->Cell(66,6,'Año Liquidación: '.$lanio,'RTB');
	$pdf->Cell(66,6,'Nro Liquidación: '.$lnumero,'RTB');

    $user = $this->ion_auth->user()->row();
  	$Usuario = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	


	$pdf->Ln(6);
	$pdf->Cell(198,6,'Socio: ' .$Usuario,'LRB');
	$pdf->SetFont('helvetica', 'B', 8);	
	$pdf->Ln(8);
	$pdf->Cell(12,6,'Periodo','1');
	$pdf->Cell(11,6,'CodOS','1');
	$pdf->Cell(55,6,'Obra Social','1');
	$pdf->Cell(10,6,'Pres','1');
	$pdf->Cell(10,6,'San','1');
	$pdf->Cell(12,6,'%','1');
	$pdf->Cell(22,6,'Tipo','1');
	$pdf->Cell(22,6,'TUH','1');
	$pdf->Cell(22,6,'TUG','1');	
	$pdf->Cell(22,6,'Total','1');	
	
	$detalle =$this->Liquidacion_os_model->get_osliquidadas($preage_id,$lanio,$lmes,$lnumero,0,1000);
			$sql=$this->db->last_query();
			log_message('error',print_r('que passsaaaaa',TRUE));						
			log_message('error',print_r($sql,TRUE));			

	$pdf->Ln(6);

	$tuh=0;
	$tug=0;
	$tfinal=0;
	$pdf->SetFont('helvetica', '', 8);	
	foreach($detalle->result() as $r) {
		$pdf->Cell(12,6,$r->Periodo,'1');
		$pdf->Cell(11,6,$r->Id_OS,'1');
		$pdf->Cell(55,6,$r->Sigla,'1');
		$pdf->Cell(10,6,$r->Nro_Pres,'1');
		$pdf->Cell(10,6,$r->Cod_Sanat,'1');
		$pdf->Cell(12,6,$r->Porcentaje,'1');
		$pdf->Cell(22,6,$r->Tipo,'1');
		$pdf->Cell(22,6,$r->TUH,'1',0,'R');
		$pdf->Cell(22,6,$r->TUG,'1',0,'R');	
		$pdf->Cell(22,6,$r->Total,'1',0,'R');	
		
	    $pdf->Ln(6);		
		$tuh += $r->TUH;
		$tug += $r->TUG;
		$tfinal += $r->Total;
	}

	$pdf->Ln(2);
	$pdf->SetFont('helvetica', 'B', 8);	
	$pdf->Cell(132,6,'Subtotales','1',0,'R');
	$pdf->Cell(22,6,$tuh,'1',0,'R');
	$pdf->Cell(22,6,$tug,'1',0,'R');	
	$pdf->Cell(22,6,$tfinal,'1',0,'R');	
	
	$pdf->SetFont('helvetica', 'B', 8);	
 	
	$pdf->Ln(8);

	$pdf->Cell(15,6,'Cod.','1');
	$pdf->Cell(138,6,'Descuento','1');
	$pdf->Cell(22,6,'Pdo/Pje','1');
	$pdf->Cell(23,6,'Importe','1');
	
	$pdf->Ln(6);	
	$pdf->SetFont('helvetica', '', 8);		
	$descus=$this->Liquidacion_descuentos_model->get_descu_liquidados($preage_id,$lanio,$lmes,$lnumero);
	$tDescu=0;
	foreach ($descus as $descuento) {
		$pdf->Cell(15,6,$descuento->Cod_Descu,'1');
		$pdf->Cell(138,6,$descuento->Descuento,'1');
		$pdf->Cell(22,6,$descuento->PdoPasaje,'1');
		$pdf->Cell(23,6,$descuento->Importe,'1',0,'R');
		$pdf->Ln(6);	
		$tDescu += $descuento->Importe;
	}
	$pdf->Ln(2);
	$pdf->SetFont('helvetica', 'B', 8);	
	$pdf->Cell(175,6,'Total Descuentos','1',0,'R');
	$pdf->Cell(23,6,$tDescu,'1',0,'R');	
	
 	
	$pdf->Ln(8);	
	$pdf->SetFont('helvetica', 'B', 8);	
	$pdf->Cell(175,6,'Total a Cobrar','1',0,'R');
	$pdf->Cell(23,6,number_format($totLiqui->Total ,2,",","."),'1',0,'R');	
	
	$pdf->Ln(8);		
	$desRojos = $this->Liquidacion_descuentos_model->get_rojos_liquidados($preage_id,$lanio,$lmes,$lnumero);								 	
	if ($desRojos) {
				
		$pdf->Cell(198,6,'Conceptos No Descontados (Saldos Pendientes)','1',0,'C');		
		$pdf->Ln(8);				
		$pdf->Cell(15,6,'Cod.','1');
		$pdf->Cell(138,6,'Descuento','1');
		$pdf->Cell(22,6,'Pdo/Pje','1');
		$pdf->Cell(23,6,'Importe','1');
		
		$pdf->Ln(6);	
		$pdf->SetFont('helvetica', '', 8);		
		$tRojo=0;
		foreach ($desRojos as $descuento) {
			$pdf->Cell(15,6,$descuento->Cod_Descu,'1');
			$pdf->Cell(138,6,$descuento->Descuento,'1');
			$pdf->Cell(22,6,$descuento->PdoPasaje,'1');
			$pdf->Cell(23,6,$descuento->Importe,'1',0,'R');
			$pdf->Ln(6);	
			$tRojo += $descuento->Importe;
		}
		$pdf->Ln(2);
		$pdf->SetFont('helvetica', 'B', 8);	
		$pdf->Cell(175,6,'Total Saldo Pendiente','1',0,'R');
		$pdf->Cell(23,6,$tRojo,'1',0,'R');	
		
	}
	$pdf->lastPage();
	//* Limpiamos la salida del búfer y lo desactivamos */
	if (ob_get_length()) ob_end_clean();
	$Nombre='liq'.$lanio.'-'.$lmes.'-'.$lnumero.'.pdf';
	$pdf->output($Nombre, 'I');


}
 
		 
}	