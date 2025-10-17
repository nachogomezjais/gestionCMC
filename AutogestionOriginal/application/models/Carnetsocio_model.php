<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Carnetsocio_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

  
     
	 function get_datosocios($zIdNroinscri) {
		 $this->db->select("IDNroInscripcion, MatriculaProvincial, Nombre, Documento, IF(sexo='Femenino','Dra','Dr') as trato, DATE_FORMAT(FechaInscripcion, '%d/%m/%Y') AS FechaInscrip");
		 $this->db->from('LegajoMedico');
		 $this->db->where('IDNroInscripcion',$zIdNroinscri);		 		 
		 $query=$this->db->get();
		 
         return $query->row();		
     }

	function get_grupofamiliar($zIdNroinscri) {
		 $this->db->select("GrupoFliar.IDNroInscripcion, GrupoFliar.IdItemCuenta, GrupoFliar.Nombre as Nombre, GrupoFliar.IDGrupoFlia, TipoGrupoFliar.Detalle, DATE_FORMAT(GrupoFliar.FechaNac, '%d/%m/%Y') AS FechaNac, TIMESTAMPDIFF(YEAR,GrupoFliar.FechaNac,CURDATE()) AS Edad  , GrupoFliar.Documento, GrupoFliar.Vive, GrupoFliar.ACargo");
		 $this->db->from('GrupoFliar');
		 $this->db->join('TipoGrupoFliar', 'GrupoFliar.IDGrupoFlia = TipoGrupoFliar.IDGrupoFlia');		 
		 $this->db->where('GrupoFliar.IDGrupoFlia <=',2);
		 $this->db->where('IDNroInscripcion',$zIdNroinscri);		 
		 $query=$this->db->get();
		 
         return $query->result();		
		 
	 } 
 }