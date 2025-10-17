<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Osepusuario_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('usuario_osep');
		 
         return $query->result();
     }
     
	 function get_usuarioosep($zMatricula) {
		 $this->db->select("matriculaprov,usuario,clave");
		 $this->db->from('usuario_osep');
		 $this->db->where('matriculaprov',$zMatricula);		 		 
		 $query=$this->db->get();
		 
         return $query->row();		
     }

 }