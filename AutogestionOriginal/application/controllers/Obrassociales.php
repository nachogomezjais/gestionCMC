<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Obrassociales extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		

		$this->load->model('Obrassociales_model');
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
	  // muestro el nomenclador de consultas		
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

	public function fverObrasSociales() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Obras Sociales"; 
	  $vista_usar=$this->config->item("vista_usar");
	  
	  //$sql=$this->db->last_query();
	  
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  $this->data['xMenu']=array("","active","","");			  

 	  switch($vista_usar)	{
		case 0:	
			//$this->data['pie_js'] ='liquidaciones/liqui_por_pdo_js';		
			//$this->render( 'liquidaciones/liqui_por_pdo_gris'); 
			break;
		case 1:		
			$this->data['pie_js'] ='nomencladores/obrassociales_js';	
			//seteo menu
			$this->data['xMenu']=op_menu(3,6);															
;				

			$this->data['xOpcion']=0;
		
			$this->render( 'nomencladores/obrassociales_b4','autob4_master'); 		
			break;
		
	  }
	}
   public function cargoObraSocial(){
     
     // POST data
     $postData = $this->input->post();

     // Get data
     $data = $this->Obrassociales_model->getObrassociales($postData);
	 			
				
			//$sql=$this->db->last_query();
			//log_message('error',print_r('en Obra social',TRUE));						
			//log_message('error',print_r($sql,TRUE));	
     echo json_encode($data);
  }	
}