<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Errores extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();

		$this->load->helper(['url', 'language']);
		
	}

    public function index()
    {
			if ($this->ion_auth->logged_in()) 
			{	
                 redirect('user/bienvenido'); 
			}
			else
			{
				$this->sinacceso();	
				}
    }

    public function sinacceso()
    {

		//$vista_usar=$this->config->item("vista_usar");
		
/*		if ($this->ion_auth->logged_in()) 
			{	
                 redirect('user/bienvenido'); 
			}
     
	*/ 
		$this-> data['title'] = "Sin Acceso a Esta Pagina" ; 
			
	    $this->load-> helper('form') ; 
		$this->render( 'errores/sinacceso','loginb4_master'); 					 

	}

}