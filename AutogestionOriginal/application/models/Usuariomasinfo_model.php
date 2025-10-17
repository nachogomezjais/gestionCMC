<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Usuariomasinfo_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('usuarios_masinfo');
		 
         return $query->result();
     }
    function get_alertas($zNroInscri) {
		 $this->db->select("count(*) as canti");
		 $this->db->from('usuarios_masinfo');
		 $this->db->where('IDNroInscripcionEfector',$zNroInscri);		 		 
		 $this->db->where('Alertar >',0);		 		 		 
		 $this->db->where('Venc_Alerta >=',date('Y-m-d'));		 		 		 
		 $query=$this->db->get();
		 if ($query->num_rows() >0) {
				$row=$query->row();
				return $row->canti;
			 }
		 return 0;	 
     }     
	 function get_masinfo($zNroInscri) {
		 $this->db->select("IDNroInscripcionEfector,Descripcion,Valor,icono");
		 $this->db->from('usuarios_masinfo');
		 $this->db->where('IDNroInscripcionEfector',$zNroInscri);		 		 
		 $query=$this->db->get();
		 
         return $query->result();		
     }
/**
	 * Email check
	 *
	 * @param $identity string
	 *
	 * @return bool
	 * @author Mathew
	 */
	public function email_check($identity = '')
	{


		if (empty($identity))
		{
			return FALSE;
		}

		return $this->db->where('email', $identity)
						->limit(1)
						->count_all_results('usuarios') > 0;
	}	 

	public function set_email($identity, $email)
	{

		$data = array(
					   'email' => $email
					);

		$this->db->where('dni', $identity);
		$this->db->update('usuarios', $data);

		return $this->db->affected_rows() == 1;

	}

	
	

 }