<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Certificaciones_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('certificaciones');
		 
         return $query->result();
     }
     function get_certi_vencidas($zNroInscri) {
		 $this->db->select("count(*) as canti");
		 $this->db->from('certificaciones');
		 $this->db->where('IDNroInscripcionEfector',$zNroInscri);		 		 
		 $this->db->where('fecha_venc <=',date('Y-m-d'));		 		 		 
		 $query=$this->db->get();
		 if ($query->num_rows() >0) {
				$row=$query->row();
				return $row->canti;
			 }
		 return 0;	 
     }
     
	 function get_certificaciones($zNroInscri) {
		 $this->db->select("IDNroInscripcionEfector,especialidad,date_format(fecha_venc,'%d/%m/%Y') as fecha_venc,case when fecha_venc < sysdate() then 3 when datediff(fecha_venc, sysdate()) < 30 then 2 else 1 end as estado,Matri_espec");
		 $this->db->from('certificaciones');
		 $this->db->where('IDNroInscripcionEfector',$zNroInscri);		 		 
		 $query=$this->db->get();
		 
         return $query->result();		
     }

	

 }