<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mensajesver extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		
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
	  $this->fListarMensajes();				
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
	
	public function fListarmensajes() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Mensajes"; 
	  $vista_usar=$this->config->item("vista_usar");

	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  $this->data['dmensajes']=$this->Mensajes_model->get_mensajes($preage_id);
	  
	  
	  
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(13);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'mensajever/mensajes','autob4_master'); 		

		
	  }
	public function fUnmensaje($id_mensaje) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Un Mensaje"; 

	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  
	  $this->data['dmensaje']=$this->Mensajes_model->get_unmensaje($id_mensaje);
	  
	  //marco como leida	
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  $this->Mensajes_model->set_leido($id_mensaje,$preage_id);
	  
	  $this->premenu();
	  
	  $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(13);						

	  $this->data['xOpcion']=0;
		
	  $this->render( 'mensajever/unmensaje','autob4_master'); 		

		
	  }
	  
	 public function time_ago($fecha) {
		   $months = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
		   $dnow = new Date();
		   $dpost = new Date($fecha);

		  // dividimos por mil porque son milisegundos
		  $seconds = ($dnow - $dpost) / 1000;

		  // aquí pongo algunos ejemplos, puedes añadir más `if else` para hacer los tiempos más específicos
		  if ($seconds <= 10) {
			return "ahora mismo";
		  } else if ($seconds < 60) {
			return "hace " + Math.ceil($seconds) + " segundos";
		  } else if ($seconds < 300) {
			return "hace " + (Math.ceil($seconds / 60)) + " minutos";
		  } else if ($seconds < 1000) {
			return "hace 15 minutos";
		  } else if ($seconds < 2000) {
			return "hace 30 minutos";
		  } else if ($seconds < 86400) {
			return "hace " + (Math.ceil($seconds / 3600)) + " horas";
		  } else if ($seconds < 610000) {
			return "hace " + (Math.ceil($seconds / 86400)) + " días";
		  } else if ($seconds < 2600000) {
			return "hace " + (Math.ceil($seconds / 604800)) + " semanas";
		  } else if ($seconds < 32000000) {
			return "hace " + (Math.ceil($seconds / 2592000)) + " meses";
		  } else if ($seconds < 95000000) {
			return "hace " + (Math.ceil($seconds / 31536000)) + " años";
		  } else {
			return "el " + dpost.getDate() + " de " + months[dpost.getMonth()] + " de " + dpost.getFullYear();
		  }
	}

//
	 
		 
}	