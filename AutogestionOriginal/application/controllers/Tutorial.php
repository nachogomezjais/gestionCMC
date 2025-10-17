<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tutorial extends MY_Controller {
	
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
	  $this->fvertutorial();				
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

	public function fvertutorial($curso=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
		$image='';	
		switch ($curso) {
			case 0:
				$image='olvidoclave.gif';
				break;
			case 1:
				$image='liquidacion.gif';
				break;
			case 2:
				$image='facturacion.gif';
				break;
		}	  		
      $this->data['title']= "Tutorial"; 
      $this->data['imagen']= "images/tutorial/".$image; 	  
	  $vista_usar=$this->config->item("vista_usar");	  
	 // por ahora no hay premenu 
	  $this->premenu();
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	 // $this->data['detaFactu'] = $this->Factu_deta_model->get_detallefactu($fmes,$fanio,$idos,$presenta,$id_Sanatorio,$preage_id);
	  
		
			$this->data['pie_js'] ='facturaciones/unafactu_js';		
			//seteo menu activo			
			$this->data['xMenu']=op_menu(2);						

			$this->data['xOpcion']=0;
		
			$this->render( 'tutorial/vertutorial','autob4_master'); 		


	}


}	