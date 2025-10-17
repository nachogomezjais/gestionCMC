<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mensajescrear extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Mensajes_model');				
		

		if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
		$user = $this->ion_auth->user()->row();
	    log_message('error',print_r((ftipo_usuario(intval($user->dni)) !== 'A'),TRUE));				  
		if (ftipo_usuario(intval($user->dni)) !== 'A') {
                 redirect('errores/sinacceso'); 			
			
		}		
		
		
	}

	
    public function index()
    {
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	  $this->fCrearmensaje();				
	}

	public function premenu()
	{
	  $user = $this->ion_auth->user()->row();
  	  $this->data['usuario'] = $user->id.'-'. $user->first_name.' '.$user->last_name;	
	    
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
		
	  $this->render( 'mensajever/unmensaje','back_master'); 		

		
	  }


	public function ListarMensajes()
	{
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Listar Mensajes"; 
	  $id=$this->session->userdata('id');
	  $this->premenu();
	  $this->data['qmensajes']=$this->Mensajes_model->get_mensajespublicados($id);	  
	  
		//$sql=$this->db->last_query();
		//log_message('error',print_r('que pasax',TRUE));						
		//	log_message('error',print_r($sql,TRUE));			
	  
	  
	  
	  $this->data['pie_js'] ='mensajecrear/listarmensajes_js';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(2);						

	  $this->render( 'mensajecrear/listarmensajes','back_master'); 		
		
	}	

	public function BorrarMensaje($id_mensaje)
	{
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
	 $user = $this->ion_auth->user()->row();
	 $id_usuario =$user->id;
		
	  //llamo al model para borra mensajecrear
	 $id_registros=$this->Mensajes_model->del_mensaje($id_mensaje,$id_usuario);
//	 log_message('debug',print_r($id_registros,TRUE));				   	  
	    
	 if ($id_registros) 	$this->session->set_flashdata('Success', 'Mensaje Borrado Correctamente');
	 else $this->session->set_flashdata('Success', 'Error al intentar borrar el Mensaje');
			
	 redirect('mensajescrear/listarmensajes');					
	}
	public function fCrearmensaje() {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      $this->data['title']= "Crer un Mensaje"; 
	 
	  $fechavenci=date('d/m/Y', strtotime(' + 30 days'));
	 
	  $this->data['fechavencimiento']= $fechavenci ;	
	  
  //	 log_message('error',print_r('mesanio'.$data['Mes'].' '.$data['Anio'],TRUE));				  
	  $this->premenu();
	  

	  
	  //marco como leida	
	  $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	  
	  $this->data['pie_js'] ='mensajecrear/crearmensaje_js';			 
			//seteo menu activo			
	  $this->data['xMenu']=op_menu(1);						

	  
	  $this->load-> helper('form') ; 		
	  $this->render( 'mensajecrear/crearmensaje','back_master'); 		
	  

		
	  }
	  public function fRegistroMensaje(){
		 $user = $this->ion_auth->user()->row();
		 $id_usuario =$user->id;
		 $usuario=$user->username;
		 $origDate = $this->input->post('fechavencimiento');
 
		$date = str_replace('/', '-', $origDate );
		$newDate = date("Y-m-d", strtotime($date));		 
		  
		 $data = array(
		'titulo' => $this->input->post('titulo'),
		'titulocorto' => $this->input->post('titulocorto'),
		'copete' => $this->input->post('copete'),		
		'noticia' => htmlentities($this->input->post('noticia')),		
		'id_usuario' => $id_usuario,				
		'nombre_usuario' => $usuario,				
		'fechavencimiento' => $newDate,				
		);

		   
		$id_mensaje=$this->Mensajes_model->set_mensaje($data);
//		log_message('debug',print_r($id_mensaje,TRUE));				   	  
	    
		if ($id_mensaje) {
			$this->session->set_flashdata('Success', 'Mensaje Enviado Correctamente');
			redirect('mensajescrear/fcrearmensaje');			

		}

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