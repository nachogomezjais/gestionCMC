<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Liqui_totalxsocio_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('liquidaciones_totales_por_socio');
		 
         return $query->result();
     }
	 
     function get_liquispdo($zmes,$zanio,$preage_id,$start=null, $length=null, $order=null, $dir=null) {
		 
        if($order !=null) {
            $this->db->order_by($order, $dir);
        }
		
		
		 $this->db->select("concat(Mes_Liqui,'/',Anio_Liqui,'-',Nro_Liqui) as Liquidacion,NroRecibo,date_format(Fecha_Liquidacion,'%d/%m/%Y') as Fecha_Liquidacion,Subtotal,Descuentos,Total,NroLiquiCMC,Mes_Liqui,Anio_Liqui,Nro_Liqui");
		 
		 
		 $this->db->from('liquidaciones_totales_por_socio');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Anio_Liqui',$zanio);		 
		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 return $this->db->limit($length,$start)->get();
     }	 

     function get_unaliqui_totales($preage_id,$zlanio,$zlmes,$zlnumero) {
		 
		
		 $this->db->select("Subtotal,Descuentos,Total");
		 
		 
		 $this->db->from('liquidaciones_totales_por_socio');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Mes_Liqui',$zlmes);
		 $this->db->where('Anio_Liqui',$zlanio);		 
		 $this->db->where('Nro_Liqui',$zlnumero);		 		 
		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 $query=$this->db->get();
         return $result = $query->row();;		
     }	 
	 
	function get_liquispdo_pdf($zmes,$zanio,$preage_id){
	  
        
	    $this->db->select("concat(Mes_Liqui,'/',Anio_Liqui,'-',Nro_Liqui) as Liquidacion,NroRecibo,date_format(Fecha_Liquidacion,'%d/%m/%Y') as Fecha_Liquidacion,Subtotal,Descuentos,Total,NroLiquiCMC");
		 
		 
		$this->db->from('liquidaciones_totales_por_socio');
		$this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		$this->db->where('Mes_Liqui',$zmes);
		$this->db->where('Anio_Liqui',$zanio);		 
		
		$query=$this->db->get();
		$result=$query->result_array();
 // recuerda que puiedes hacer cualquier filtro usando SQL
 // como limitar el numero de registros, mostrar todo en mayúscula, etc..

        $arrDatos=array();
		$suma=0;
        foreach ($result as $row){
            $arrDatos[] = array(
                htmlspecialchars($row['Liquidacion'],ENT_QUOTES),
                htmlspecialchars($row['NroRecibo'],ENT_QUOTES),
                htmlspecialchars($row['Fecha_Liquidacion'],ENT_QUOTES),				
                htmlspecialchars($row['Subtotal'],ENT_QUOTES),				
                htmlspecialchars($row['Descuentos'],ENT_QUOTES),				
                htmlspecialchars($row['Total'],ENT_QUOTES),				
            ); 
			$suma+=$row['Total'];
        }
		$arrDatos[]=array('','','','','Total', number_format($suma,2,",","."));
        return($arrDatos);
  }
	function get_unaliqui_pdf($zlmes,$zlanio,$zlnumero,$preage_id){
	  
        
	    $this->db->select("concat(Mes_Liqui,'/',Anio_Liqui,'-',Nro_Liqui) as Liquidacion,NroRecibo,date_format(Fecha_Liquidacion,'%d/%m/%Y') as Fecha_Liquidacion,Subtotal,Descuentos,Total,NroLiquiCMC");
		 
		 
		$this->db->from('liquidaciones_totales_por_socio');
		$this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		$this->db->where('Mes_Liqui',$zlmes);
		$this->db->where('Anio_Liqui',$zlanio);		 
		$this->db->where('Nro_Liqui',$zlnumero);		 
		
		$query=$this->db->get();
		$result=$query->result_array();
 // recuerda que puiedes hacer cualquier filtro usando SQL
 // como limitar el numero de registros, mostrar todo en mayúscula, etc..

        $arrDatos=array();
		$suma=0;
        foreach ($result as $row){
            $arrDatos[] = array(
                htmlspecialchars($row['Liquidacion'],ENT_QUOTES),
                htmlspecialchars($row['NroRecibo'],ENT_QUOTES),
                htmlspecialchars($row['Fecha_Liquidacion'],ENT_QUOTES),				
                htmlspecialchars($row['Subtotal'],ENT_QUOTES),				
                htmlspecialchars($row['Descuentos'],ENT_QUOTES),				
                htmlspecialchars($row['Total'],ENT_QUOTES),				
                htmlspecialchars($row['NroLiquiCMC'],ENT_QUOTES),								
            ); 
			$suma+=$row['Total'];
        }
		$arrDatos[]=array('','','','','Total', number_format($suma,2,",","."));
        return($arrDatos);
  }
     
	 
    public function get_canti_liquispdo($preage_id,$zmes,$zanio) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('liquidaciones_totales_por_socio');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Anio_Liqui',$zanio);		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }
	

 }