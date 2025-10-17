<?php defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {
	
	function __construct()
    {
        parent::__construct();

		$this->load->model('Certificaciones_model');		
		$this->load->model('Usuariomasinfo_model');		
		$this->load->model('Liqui_totalxsocio_model');				
		$this->load->model('Estadisticas_model');						
		$this->load->model('Mensajes_model');				
		$this->load->model('Osepusuario_model');				
		
		$this->load->library(['ion_auth', 'form_validation']);
		$this->load->helper(['url', 'language']);

		$this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));

		$this->lang->load('auth');
		
	}

    public function index()
    {
			// FOR SI AND CKFINDER
			if (defined('REQUEST') && REQUEST === 'external') {
				return;
			}
			if ($this->ion_auth->logged_in()) 
			{	
                 redirect('bienvenido'); 
			}
			else
			{
				$this->login();	
				}
    }

    public function login()
    {

		$vista_usar=$this->config->item("vista_usar");
		
		if ($this->ion_auth->logged_in()) 
			{	
                 redirect('bienvenido'); 
			}
     
	 
		 $this-> data['title'] = "Login" ; 
			
		 $this-> load->library( 'form_validation'); 
		 $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');		 
         $this->form_validation->set_rules('username','Usuario','trim|required'); 
         $this->form_validation->set_rules('password','Clave','required'); 
		 
         if ($this->form_validation->run() === FALSE) 
         { 
			switch($vista_usar)	{
				case 0:	
					 $this->data['pie_js'] ='plantillas/_parts/nada_view';			 
					 $this->load-> helper('form') ; 
					 $this->data['xMenu']=array("active","","","");			  
					 $this->render( 'usuarios/logingris_view','gris_master'); 
					 break;
				case 1:
					 $this->load-> helper('form') ; 
					 $this->render( 'usuarios/loginb4_view','loginb4_master'); 					 
					 break;
			} 
         } 
         else 
         { 
			if ($this->ion_auth->logged_in()) 
			{	
				//log_message('error',print_r('ya logueado felix',TRUE));							 
				redirect('bienvenido'); 

			}
			else 
			{	
				$remember =(bool) $this->input->post('remember'); 
				//log_message('error',print_r(' Felix remember ',TRUE));					
				//log_message('error',print_r($remember,TRUE));									
				
				if ($this->ion_auth->login($this->input->post('username'),$this->input->post('password'),$remember)) 
				{ 
					$user = $this->ion_auth->user()->row();					
					$newdata = array(
							   'usuario'  => $user->username,
							   'email'     => $user->email,
							   'IDNroInscripcionEfector' => $user->IDNroInscripcionEfector,
							   'Nombrex'=>$user->first_name.' '.$user->last_name,
							   'id'    => $user->id,
						   );
					//log_message('error',print_r('ahora guardo en la sesions',TRUE));							 
					$this->session->set_userdata($newdata);
					
					//session_start(); 
					//$_SESSION['ci_session'] = $this->session->userdata['usuario'];					
					
					redirect('bienvenido'); 
				} 
				else 
				{ 
					$_SESSION['auth_message'] = $this->ion_auth->errors(); 
					$this->session->mark_as_flash( 'auth_message' ) ; 
					redirect( 'credenciales'); 
				} 
			}	
         } 
	}
	public function cambio_email()	{
      $data = array(
            'email' => $this->input->post('email')
        );	

		//verificar que email no exista	en otro usuario
		//log_message('error',print_r('estoy en cambio de email',TRUE));				
			
		$json= array( 'status' => 'Error', 'error_msg' => 'Error al Modificar el email');
		
		if ($this->Usuariomasinfo_model->email_check($data['email']))
		{
			$json= array( 'status' => 'Error', 'error_msg' => 'El email ingresado ya fue registrado por otro Usuario');
		}
		else {
			$identity = $this->session->userdata('identity');
			//log_message('error',print_r('esto vale identify',TRUE));				
			//log_message('error',print_r($identity,TRUE));							
			$xregre=$this->Usuariomasinfo_model->set_email($identity,$data['email']);
			if ($xregre) {
				$json= array( 'status' => 'Ok', 'error_msg' => 'Email actualizado correctamente');
			}

		}
		
		echo json_encode($json);
	}
	
	
	public function cambio_clave()
	{
		$vista_usar=$this->config->item("vista_usar");
		
		if (!$this->ion_auth->logged_in()) 
			{	
                 redirect('bienvenido'); 
			}
	    $this-> data['title'] = "Cambio de Clave" ; 
			
		$this-> load->library( 'form_validation'); 		 
		$this->form_validation->set_rules('old', $this->lang->line('change_password_validation_old_password_label'), 'required');
		$this->form_validation->set_rules('new', $this->lang->line('change_password_validation_new_password_label'), 'required|min_length[' . $this->config->item('min_password_length', 'ion_auth') . ']|matches[new_confirm]');
		$this->form_validation->set_rules('new_confirm', $this->lang->line('change_password_validation_new_password_confirm_label'), 'required');


		$user = $this->ion_auth->user()->row();
			//felix

		$xdni=intval($user->dni);

	
		if ((900 <= $xdni) && ($xdni <= 999)) {
			
				$this->data['retorno']="user/perfilback";		
		}
		else {
				$this->data['retorno']="user/perfil";					
		}

		if ($this->form_validation->run() === FALSE)
		{
			// display the form
			// set the flash data error message if there is one
			$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');

			$this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
			$this->data['old_password'] = [
				'name' => 'old',
				'id' => 'old',
				'type' => 'password',
				 'class'=>'form-control',
				 'placeholder'=>'Clave actual',
			];
			$this->data['new_password'] = [
				'name' => 'new',
				'id' => 'new',
				'type' => 'password',
				 'class'=>'form-control',
				 'placeholder'=>'Clave nueva',
				'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
			];
			$this->data['new_password_confirm'] = [
				'name' => 'new_confirm',
				'id' => 'new_confirm',
				'type' => 'password',
				 'class'=>'form-control',
				 'placeholder'=>'Reingrese clave nueva',
				'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
			];
			$this->data['user_id'] = [
				'name' => 'user_id',
				'id' => 'user_id',
				'type' => 'hidden',
				'value' => $user->id,
			];

	 
			$this-> data['title'] = "Login" ; 
			
			switch($vista_usar)	{
				case 0:	
					 break;
				case 1:
					 $this->load-> helper('form') ; 
					 $this->render( 'usuarios/cambioclaveb4_view','loginb4_master'); 					 
					 break;
			} 
         } 
		else
		{
			$identity = $this->session->userdata('identity');

	//		$sql=$this->db->last_query();
	//		log_message('error',print_r('indentiyt',TRUE));						
	//		log_message('error',print_r($identity,TRUE));			


			$change = $this->ion_auth->change_password($identity, $this->input->post('old'), $this->input->post('new'));

	//		$sql=$this->db->last_query();
	//		log_message('error',print_r('busco usr',TRUE));						
	//		log_message('error',print_r($sql,TRUE));			


			if ($change)
			{
				//if the password was successfully changed
				$this->session->set_flashdata('message', $this->ion_auth->messages());
				$this->logout();
			}
			else
			{
				$this->session->set_flashdata('message', $this->ion_auth->errors());
				redirect('user/cambio_clave', 'refresh');
			}
		}
          
		
	}



    public function bienvenido()
    {
     
		if (!$this->ion_auth->logged_in()) 
		{	
			$this->login();	
			return;
		}
		//log_message('error',print_r('dndi',TRUE));					
		//log_message('error',print_r($xdni,TRUE));			

		$user = $this->ion_auth->user()->row();	
		$xdni=intval($user->dni);

	
		if ((900 <= $xdni) && ($xdni <= 999)) {
			
			if ($this->ion_auth->get_users_groups()->row()->id == 1) {
				$this->data['title']= "Login Admin"; 			
				$user = $this->ion_auth->user()->row();
				$this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	
				$this->data['xMenu']=op_menu(0);						
				$this->data['pie_js'] ='plantillas/_parts/nada_view';			 

				$this->render( 'usuarios/principalback_view','back_master'); 					 
			}
		}
		else		
		{
		
			$this->data['title']= "Login"; 

			$this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	

			$this->data['cer_vencida']=$this->Certificaciones_model->get_certi_vencidas($user->IDNroInscripcionEfector);	 
			$this->data['alerta_menu']=$this->Usuariomasinfo_model->get_alertas($user->IDNroInscripcionEfector);	 
			

			
			$this->data['qcertificaciones']=$this->Certificaciones_model->get_certificaciones($user->IDNroInscripcionEfector);	 		 
			$this->data['qmasinfo']=$this->Usuariomasinfo_model->get_masinfo($user->IDNroInscripcionEfector);	 		 		
		    $this->data['qmensajes']=$this->Mensajes_model->get_titulocorto($user->IDNroInscripcionEfector);	 		 				
			
			$EstaLiqui[]=$this->Estadisticas_model->getLiquimensual($user->IDNroInscripcionEfector);
			
			$this->data['LiquiMensu']=json_encode($EstaLiqui);
			
			$EstaFactu[]=$this->Estadisticas_model->getFactumensual($user->IDNroInscripcionEfector);
			
			$this->data['FactuMensu']=json_encode($EstaFactu);
		
			$user = $this->ion_auth->user()->row();
			$this->data['matri_prov'] = $user->matri_prov;			

			$sql=$this->db->last_query();			
			log_message('error',print_r('matri prov',TRUE));						
			log_message('error',print_r($sql,TRUE));			

			
			$this->data['usuario_osep']=$this->Osepusuario_model->get_usuarioosep($user->matri_prov);	 		
			
			$sql=$this->db->last_query();			
			log_message('error',print_r('usu osep',TRUE));						
			log_message('error',print_r($sql,TRUE));			

			$this->data['pie_js'] ='usuarios/graficob4_js';
			//seteo menu activo			
			$this->data['xMenu']=op_menu(0);						

			$this->data['xOpcion']=0;
			
			$this->data['grupo']= ''; 							
			$group = 'comision';
			if ($this->ion_auth->in_group($group))
			{
				$this->data['grupo']= $group; 			
			}
			
			$this->render( 'usuarios/principalb4_view','autob4_master'); 					 
		}	
	}	
	
    public function perfil()
    {
     
	 		if (!$this->ion_auth->logged_in()) 
			{	
                $this->login();	
				return;
			}
			
		$vista_usar=$this->config->item("vista_usar");
		
		$this->data['title']= "Login"; 
		$user = $this->ion_auth->user()->row();
		$this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	
		$this->data['email'] = $user->email;	
		$this->data['matri_prov'] = $user->matri_prov;			
		$this->data['matri_nac'] = $user->matri_nac;	
		
		$this->data['cer_vencida']=$this->Certificaciones_model->get_certi_vencidas($user->IDNroInscripcionEfector);	 
		$this->data['alerta_menu']=$this->Usuariomasinfo_model->get_alertas($user->IDNroInscripcionEfector);	 

		$this->data['qcertificaciones']=$this->Certificaciones_model->get_certificaciones($user->IDNroInscripcionEfector);	 		 
		$this->data['qmasinfo']=$this->Usuariomasinfo_model->get_masinfo($user->IDNroInscripcionEfector);	 		 		
		
		$EstaLiqui[]=$this->Estadisticas_model->getLiquimensual($user->IDNroInscripcionEfector);
		
		$this->data['LiquiMensu']=json_encode($EstaLiqui);
		
		$EstaFactu[]=$this->Estadisticas_model->getFactumensual($user->IDNroInscripcionEfector);
		
		$this->data['FactuMensu']=json_encode($EstaFactu);
		

		
		
		
		switch($vista_usar)	{
			
			case 0:	
				break;
			case 1:
				//seteo menu activo			
				$this->data['xMenu']=op_menu(0);						
				$this->data['pie_js'] ='usuarios/perfilb4_js';
				$this->data['xOpcion']=0;
				$this->render( 'usuarios/perfilb4_view','autob4_master'); 					 
				break;
			} 
	}	

    public function perfilback()
    {
     
	 		if (!$this->ion_auth->logged_in()) 
			{	
                $this->login();	
				return;
			}
			
		$vista_usar=$this->config->item("vista_usar");
		
		$this->data['title']= "Perfil "; 
		$user = $this->ion_auth->user()->row();
		$this->data['usuario'] = $user->IDNroInscripcionEfector.'-'. $user->first_name.' '.$user->last_name;	

		$this->data['id'] = $user->id;	

		
		//seteo menu activo			
		$this->data['xMenu']=op_menu(0);						
		$this->data['pie_js'] ='usuarios/perfilb4_js';
		$this->data['xOpcion']=0;
		$this->render( 'usuarios/perfilback_view','back_master'); 					 
	}	



	public function logout()
	{
		$this->ion_auth->logout();
		redirect('credenciales');
	}

	public function generaclave($name=null,$matri=null)
	{
	//	log_message('error',print_r('esto viene '.$name.' - '.$matri,TRUE));
		if ($matri=='Kine2017') 
				echo $this->ion_auth->hash_password($name);
		else				
				echo '999';
	}

	

		//Working code for this example is in the example Auth controller in the github repo
	public function olvide_clave()
		{
			$this->data['title'] = $this->lang->line('forgot_password_heading');
			
			// setting validation rules by checking whether identity is username or email
			if ($this->config->item('identity', 'ion_auth') != 'email')
			{
				$this->form_validation->set_rules('identity', $this->lang->line('forgot_password_identity_label'), 'required');
			}
			else
			{
				$this->form_validation->set_rules('identity', $this->lang->line('forgot_password_validation_email_label'), 'required|valid_email');
			}


			if ($this->form_validation->run() === FALSE)
			{
				$this->data['type'] = $this->config->item('identity', 'ion_auth');
				// setup the input
				$this->data['identity'] = [
					'name' => 'identity',
					'id' => 'identity',
					'type' => 'email',
					'class'=>'form-control validate',
					'required'=>'required', 
					'autofocus'=>'autofocus',
					'placeholder'=>'Correo Electronico'				
					
				];



				if ($this->config->item('identity', 'ion_auth') != 'email')
				{
					$this->data['identity_label'] = $this->lang->line('forgot_password_identity_label');
				}
				else
				{
					$this->data['identity_label'] = $this->lang->line('forgot_password_email_identity_label');
				}

				// set any errors and display the form
				$this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
				
				$this->load-> helper('form') ; 
				$this->render( 'usuarios/olvideclaveb4_view','loginb4_master'); 					 
				
			}
			else
			{
				$identity_column = 'email';
		//		$sql=$this->db->last_query();
				log_message('error',print_r('indentiyt',TRUE));						
				log_message('error',print_r($identity_column,TRUE));			
				
				
				$identity = $this->ion_auth->where($identity_column, $this->input->post('identity'))->users()->row();
				
				$sql=$this->db->last_query();
				log_message('error',print_r('busco usr',TRUE));						
				log_message('error',print_r($sql,TRUE));			
				

				if (empty($identity))
				{

					if ($this->config->item('identity', 'ion_auth') != 'email')
					{
						$this->ion_auth->set_error('forgot_password_identity_not_found');
					}
					else
					{
						$this->ion_auth->set_error('forgot_password_email_not_found');
					}

					$this->session->set_flashdata('message', $this->ion_auth->errors());
					redirect("user/olvide_clave", 'refresh');
				}

				// run the forgotten password method to email an activation code to the user
				log_message('error',print_r('esto mando',TRUE));						
				log_message('error',print_r($identity->{$this->config->item('identity', 'ion_auth')},TRUE));			
				
				$forgotten = $this->ion_auth->forgotten_password($identity->{$this->config->item('identity', 'ion_auth')});

			$sql=$this->db->last_query();
			log_message('error',print_r('consulta olvide clave',TRUE));						
			log_message('error',print_r($sql,TRUE));			

				if ($forgotten)
				{
					// if there were no errors
					$this->session->set_flashdata('message', $this->ion_auth->messages());
					redirect("user/olvide_clave", 'refresh'); //we should display a confirmation page here instead of the login page
				}
				else
				{
					$this->session->set_flashdata('message', $this->ion_auth->errors());
					redirect("user/olvide_clave", 'refresh');
				}
			}
		}	
}