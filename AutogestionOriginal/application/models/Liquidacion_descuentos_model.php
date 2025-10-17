<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Liquidacion_descuentos_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('liquidacion_descuentos');
		 
         return $query->result();
     }
	 
     function get_descu_liquidados($preage_id,$zanio,$zmes,$znumero) {
		 

    //    $this->db->order_by("Cod_Descu");

		 $this->db->select("Cod_Descu,Descuento,concat(MesPasaje,'/',AnioPasaje) as PdoPasaje,Importe");
		 $this->db->from('liquidacion_descuentos');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Anio_liqui',$zanio);		 		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Nro_Liqui',$znumero);
		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		// log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 $query=$this->db->get();
         return $query->result();	
     }	 

	 // el resot hay qu ajustar sino borrar despues ----
	
     function get_rojos_liquidados($preage_id,$zanio,$zmes,$znumero) {
		 

    //    $this->db->order_by("Cod_Descu");

		 $this->db->select("Cod_Descu,Descuento,concat(MesPasaje,'/',AnioPasaje) as PdoPasaje,Importe");
		 $this->db->from('DescuentosLiquidadosRojos');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Anio_liqui',$zanio);		 		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Nro_Liqui',$znumero);
		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		// log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 $query=$this->db->get();
         return $query->result();	
     }	 

	 // el resot hay qu ajustar sino borrar despues ----

 }