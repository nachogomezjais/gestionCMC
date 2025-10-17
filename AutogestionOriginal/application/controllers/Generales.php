<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Generales extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->library('phpqrcode/qrlib');
		//$this->load->library('infiqr');		
		
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		
		//$this->load->model('Mensajes_model');				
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
	  $this->fVerLeyAntiplus();				
	}

	public function premenu()
	{
	  $user = $this->ion_auth->user()->row();
  	  $this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	
		

  	  $this->data['cer_vencida']=$this->Certificaciones_model->get_certi_vencidas($user->IDNroInscripcionEfector);	 
	  $this->data['alerta_menu']=$this->Usuariomasinfo_model->get_alertas($user->IDNroInscripcionEfector);	 
		
		
	  $this->data['qcertificaciones']=$this->Certificaciones_model->get_certificaciones($user->IDNroInscripcionEfector);	 		 
	  $this->data['qmasinfo']=$this->Usuariomasinfo_model->get_masinfo($user->IDNroInscripcionEfector);	 		 		
	  
	  //$this->data['qmensajes']=$this->Mensajes_model->get_titulocorto($user->IDNroInscripcionEfector);	 		 		
	
	}
	
	public function fVerLeyAntiplus() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Leyes"; 
	  $vista_usar=$this->config->item("vista_usar");

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(14);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'antiplus/antiplus','autob4_master'); 		

		
	  }
	  
	public function Carnetsocio() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $this->load->model('Carnetsocio_model');					

	  
	  
      $this->data['title']= "Carnet Socios"; 
	  $vista_usar=$this->config->item("vista_usar");

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');

  	  $this->data['dSocio']=$this->Carnetsocio_model->get_datosocios($preage_id);	 
	//	QRcode::png("Dr/a : " .$result -> Nombre. "  DNI: ". $result -> Documento. "  M.P. : ". $result -> MatriculaProvincial , 'test.png');	  
	  // codigo qr
	    //hacemos configuraciones
      //  $params['data'] = $this->data['dSocio']->trato .' '.$this->data['dSocio']->Nombre." DNI: ". $this->data['dSocio']-> Documento. "  M.P. : ". $this->data['dSocio']->MatriculaProvincial ;
       // $params['level'] = 'H';
       // $params['size'] = 10;	  
       // $params['savename'] = FCPATH . "images/qr_$preage_id.png";	  
		//$this->ciqrcode->generate($params);
		//$this->infiqr->generate('Hello, testing qr code');
        //$this->data['imgqr'] = "images/qr_$preage_id.png";
		
		
		
	  //$file_path = 'images/FotosSocios/'.$preage_id.'.jpg';

	 // if (file_exists($file_path)) {
	//		$this->data['user_img'] = $file_path;
	//	} else {
	//		$this->data['user_img'] = 'images/FotosSocios/usuario.jpg';
	 //} 
	 // $this->data['grupofamiliar']=$this->Carnetsocio_model->get_grupofamiliar($preage_id);	 
	  //$sql=$this->db->last_query();	  
	  //log_message('error',print_r($file_path ,TRUE));				  
	  //log_message('error',print_r($this->data['user_img'] ,TRUE));			
	  //log_message('error',print_r($sql,TRUE));	
	  //log_message('error',print_r($this->data['grupofamiliar'],TRUE));	
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(14);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'carnet/carnet','autob4_master'); 		

		
	  }	

public function DiaDelMedico() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $this->load->model('Carnetsocio_model');					

	  
	  
      $this->data['title']= "Dia del Médico"; 
	  $vista_usar=$this->config->item("vista_usar");

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');

  	  $this->data['dSocio']=$this->Carnetsocio_model->get_datosocios($preage_id);	 
	  $this->premenu();
	  
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(15);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'diadelmedico/diadelmedico','autob4_master'); 		

		
	  }	
	  
public function CarnetsocioV2() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $this->load->model('Carnetsocio_model');					

	  
	  
      $this->data['title']= "Carnet Socios"; 
	  $vista_usar=$this->config->item("vista_usar");

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');

  	  $this->data['dSocio']=$this->Carnetsocio_model->get_datosocios($preage_id);	 

	  // codigo qr
	    //hacemos configuraciones
      $textoCodigo = $this->data['dSocio']->trato .' '.$this->data['dSocio']->Nombre." DNI: ". $this->data['dSocio']-> Documento. "  M.P. : ". $this->data['dSocio']->MatriculaProvincial ;
       // $params['level'] = 'H';
       // $params['size'] = 10;	  
       $filename=  FCPATH . "images/qr_$preage_id.png";	  
	  QRcode::png($textoCodigo,$filename);		   
		//$this->ciqrcode->generate($params);
		//$this->infiqr->generate('Hello, testing qr code');
        $this->data['imgqr'] = "images/qr_$preage_id.png";
		
		
		
	  $file_path = 'images/FotosSocios/'.$preage_id.'.jpg';

	  if (file_exists($file_path)) {
			$this->data['user_img'] = $file_path;
		} else {
			$this->data['user_img'] = 'images/FotosSocios/usuario.jpg';
	 } 
	  $this->data['grupofamiliar']=$this->Carnetsocio_model->get_grupofamiliar($preage_id);	 
	  //$sql=$this->db->last_query();	  
	  //log_message('error',print_r($file_path ,TRUE));				  
	  //log_message('error',print_r($this->data['user_img'] ,TRUE));			
	  //log_message('error',print_r($sql,TRUE));	
	  //log_message('error',print_r($this->data['grupofamiliar'],TRUE));	
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(14);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'carnet/carnetv2','autob4_master'); 		

		
	  }	 	  
	  
	public function CarnetSocioPdf()
	{

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');	  
 	$this->load->library('Pdf');
	// create a PDF object
	$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
 
	$pdf->SetCreator(PDF_CREATOR);
	$pdf->SetAuthor('Felix Cusipuma');

 
	$pdf->setPrintHeader(false); 
	$pdf->setPrintFooter(false);
	$pdf->SetMargins(10, 10, 10, false); 
	$pdf->SetAutoPageBreak(true, 10); 
//	$pdf->SetFont('Helvetica', '', 8);
	$pdf->addPage();
		$pdf->SetFont('helvetica', 'B', 12);
		
				// Rounded rectangle
		$pdf->Text(5, 5, 'Carnet de Socio');
		$pdf->SetLineStyle(array('width' => 0.2, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(0, 0, 0)));
		$pdf->RoundedRect(3, 15, 100, 60, 3.50, '1111');
		$pdf->RoundedRect(106, 15, 100, 60, 3.50, '1111');
		
		$pdf->Text(5, 18, 'CIRCULO MÉDICO DE CATAMARCA');	
		$pdf->Image('images/logocmcv2_sm.png', 85, 16, 14, 12, 'PNG', '', '', false, 100, '', false, false, 0, false, false, false);		
	    
		$file_path = 'images/FotosSocios/'.$preage_id.'.jpg';	  
		if (!file_exists($file_path)) {
			$file_path = 'images/FotosSocios/usuario.jpg';
		 } 
//$pdf->StartTransform();
// set clipping mask
//$pdf->StarPolygon(30, 28, 22, 80, 3, 0, 0, 'CNZ');
//$pdf->RoundedRect(3, 28, 64, 64, 3.50,'1111', 'CNZ');
//$pdf->Image($file_path, 8, 6, 44, 64, '', 'URL', '', true, 300);
//$pdf->StopTransform();
		 
		//$pdf->Image($file_path, 7, 26, 32, 32, 'JPG', '', '', false, 300, '', false, false, 0, TRUE, false, false);		
		
	$pdf->lastPage();
	//* Limpiamos la salida del búfer y lo desactivamos */
	if (ob_get_length()) ob_end_clean();
	$Nombre='carnetnro'.'.pdf';
	$pdf->output($Nombre, 'I');
	
	}
	
}	