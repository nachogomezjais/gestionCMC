<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nomencladores extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		

		$this->load->model('Nomencladores_model');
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

	public function fverNomenclador($tipo='C',$idOs=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Nomencladores"; 
	  $vista_usar=$this->config->item("vista_usar");
	  //$premedica=array(34,77,357,359,360,404);
	  $premedica=array(34, 77, 357, 359, 360, 361, 404);
	   

	  if (in_array($idOs ,$premedica)) {
		  $idOs=76;
	  }
	  

	  $iterosam=array(31,46,208);
	  if (in_array($idOs ,$iterosam)) {
		  $idOs=208;
	  }	  
	  
      $this->data['tipo']= $tipo; 	  
      $this->data['idOs']= $idOs; 	  	  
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
			$this->data['pie_js'] ='nomencladores/nomenclador_js';	
			switch($tipo)	{
				case 'C':	
					//seteo menu activo			
					$this->data['xMenu']=op_menu(3,4);						

					break;
				case 'O':
					if ($idOs==327)
					$this->data['xMenu']=op_menu(3,5);												

					else
					$this->data['xMenu']=op_menu(3,6);												
					
					break;
				
			}		
			$this->data['xOpcion']=0;
		
			$this->render( 'nomencladores/nomenclador_b4','autob4_master'); 		
			break;
		
	  }
	}
   public function cargoNomenclador($tipo='C',$idOs=null){
     
     // POST data
     $postData = $this->input->post();

     // Get data
     $data = $this->Nomencladores_model->getNomenclador($postData,$tipo,$idOs);
	 			
				
			//$sql=$this->db->last_query();
			//log_message('error',print_r('en Nomencladores',TRUE));						
			//log_message('error',print_r($sql,TRUE));	
     echo json_encode($data);
  }	
}