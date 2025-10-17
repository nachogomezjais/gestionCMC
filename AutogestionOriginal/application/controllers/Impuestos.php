<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Impuestos extends MY_Controller {
	protected $anio;	
	
	function __construct()
    {
        parent::__construct();
		$this->load->library('ion_auth');
		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		
		
		
		$this->load->model('Impuestos_model');						
		$this->load->model('Estadisticas_model');								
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
	  
	  $this->fverIngresosBrutos($this->anio);				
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
	
	public function fverGraficoIB($anio=0) {	
		if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      
		if ($anio==0) {
			$anio=date("Y");
		}
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		
		$EstaIB[]=$this->Estadisticas_model->getIngBrutoAnual($preage_id,$anio);
	  //  $this->data['EstaIB']=json_encode($EstaIB);		
		echo json_encode($EstaIB);			
	}

	public function fverGraficoGA($anio=0) {	
		if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      
		if ($anio==0) {
			$anio=date("Y");
		}
		$preage_id=$this->session->userdata('IDNroInscripcionEfector');
		
		$EstaIB[]=$this->Estadisticas_model->getGananciaAnual($preage_id,$anio);
	    
		echo json_encode($EstaIB);	
	}
	
	public function fverIngresosBrutos($anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      
	  if ($anio==0) {
		$anio=date("Y");
	  }	     
	  
	  $this->data['title']= "Ingresos Brutos Año ".$anio ; 
	  $vista_usar=$this->config->item("vista_usar");
	  //$sql=$this->db->last_query();
	  

	  $this->data['Anio']=$anio;			
	  
  	 //log_message('error',print_r('mesanio '.$this->data['Anio'],TRUE));				  
	 $this->premenu();
	 $this->data['xMenu']=array("","active","","");			  

	 $preage_id=$this->session->userdata('IDNroInscripcionEfector');
	 
	 //para grafico ingresos brutos solo la primera vez
//	 $EstaIB[]=$this->Estadisticas_model->getIngBrutoAnual($preage_id);
//	 $this->data['EstaIB']=json_encode($EstaIB);
 	 
	 switch($vista_usar)	{
		case 0:	
			break;
		case 1:		
			$this->data['pie_js'] ='impuestos/ingresosbrutos_js';	
			
			//seteo menu
			$this->data['xMenu']=op_menu(7,8);															
			
							

			$this->data['xOpcion']=0;
		
			$this->render( 'impuestos/ingresosbrutos_b4','autob4_master'); 		
			break;
		
	  }
	}

	public function fverGanancias($anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      
	  if ($anio==0) {
		$anio=date("Y");
	  }	     
	  
	  $this->data['title']= "Impuesto a las Ganancias del  Año ".$anio ; 
	  $vista_usar=$this->config->item("vista_usar");
	  //$sql=$this->db->last_query();
	  

	  $this->data['Anio']=$anio;			
	  
  	 //log_message('error',print_r('mesanio '.$this->data['Anio'],TRUE));				  
	  $this->premenu();
	  $this->data['xMenu']=array("","active","","");			  

 	  switch($vista_usar)	{
		case 0:	
			break;
		case 1:		
			$this->data['pie_js'] ='impuestos/ganancias_js';		
			//seteo menu
			$this->data['xMenu']=op_menu(7,9);															

			$this->data['xOpcion']=0;
		
			$this->render( 'impuestos/ganancias_b4','autob4_master'); 		
			break;
		
	  }
	}

	public function fverPrueba($anio=0) {	
      if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('user/login'); 
			}
      
	  if ($anio==0) {
		$anio=date("Y");
	  }	     
	  
	  $this->data['title']= "Impuesto a las Ganancias del  Año ".$anio ; 
	  $vista_usar=$this->config->item("vista_usar");
	  //$sql=$this->db->last_query();
	  

	  $this->data['Anio']=$anio;			
	  
  	 // log_message('error',print_r('mesanio '.$this->data['Anio'],TRUE));				  
	  $this->premenu();
	  $this->data['xMenu']=array("","active","","");			  

 	  switch($vista_usar)	{
		case 0:	
			break;
		case 1:		
			$this->data['pie_js'] ='impuestos/prueba_js';		
			$this->data['xMenu']=array(array("",""),array("active",""),array("",""),array("",""),array("",""),array("",""),array("",""));
			$this->data['xOpcion']=0;
		
			$this->render( 'impuestos/prueba_b4','autob4_master'); 		
			break;
		
	  }
	}

	
  public function cargoIngresosBrutos($anio=0){
	  if ($anio==0) {
		$anio=date("Y");
	  }	     
     // POST data
     $postData = $this->input->post();
	 $preage_id=$this->session->userdata('IDNroInscripcionEfector');
     // Get data
     $data = $this->Impuestos_model->getIngresosBrutos($postData,$preage_id,$anio);
	 $EstaIB[]=$this->Estadisticas_model->getIngBrutoAnual($preage_id);
	 $this->data['EstaIB']=json_encode($EstaIB);	 			
				
			//$sql=$this->db->last_query();
			//log_message('error',print_r('en Brutos',TRUE));						
			//log_message('error',print_r($sql,TRUE));	
     echo json_encode($data);
  }	
  public function cargoGanancias($anio=0){
	  if ($anio==0) {
		$anio=date("Y");
	  }	     
     // POST data
     $postData = $this->input->post();
	 $preage_id=$this->session->userdata('IDNroInscripcionEfector');
     // Get data
     $data = $this->Impuestos_model->getGanancias($postData,$preage_id,$anio);
	 			
				
			//$sql=$this->db->last_query();
			//log_message('error',print_r('en Brutos',TRUE));						
			//log_message('error',print_r($sql,TRUE));	
     echo json_encode($data);
  }	
  
}	