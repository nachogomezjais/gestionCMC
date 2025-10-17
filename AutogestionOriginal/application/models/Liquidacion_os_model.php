<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Liquidacion_os_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('liquidacion_OS');
		 
         return $query->result();
     }
	 
     function get_osliquidadas($preage_id,$zanio,$zmes,$znumero,$start=null, $length=null, $order=null, $dir=null) {
		 
        if($order !=null) {
            $this->db->order_by($order, $dir);
			}
		else {
			$this->db->order_by("Id_OS");
		}
		 $this->db->select("concat(Mes_Factu,'/',Anio_Factu) as Periodo,Id_OS,Sigla,Nro_Pres,Cod_Sanat,Porcentaje,Tipo,TUH,TUG,TUH+TUG as Total",false);
		 $this->db->from('liquidacion_OS');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Anio_liqui',$zanio);		 		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Nro_Liqui',$znumero);
		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		// log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 //$query=$this->db->get();
		
		//log_message('debug','esto quiero ver FELIX');					 
		//log_message('debug',print_r($query,TRUE));					 

         //return $query->result();	
		 return $this->db->limit($length,$start)->get();		 
     }	 

    public function get_canti_osliquidadas($preage_id,$zanio,$zmes,$znumero) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('liquidacion_OS');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('Anio_liqui',$zanio);		 		 
		 $this->db->where('Mes_Liqui',$zmes);
		 $this->db->where('Nro_Liqui',$znumero);
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }



	 // el resot hay qu ajustar sino borrar despues ----
	function get_liquispdo_pdf($zmes,$zanio,$preage_id){
	  
        
	    $this->db->select("concat(Mes_Liquidacion,'/',Año_liquidacion,'-',Nro_Liquidacion) as Liquidacion,NroRecibo,date_format(Fecha_Liquidacion,'%d/%m/%Y') as Fecha_Liquidacion,Subtotal,Descuentos,Total,NroLiquiCMC");
		 
		 
		$this->db->from('liquidaciones_totales_por_socio');
		$this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		$this->db->where('Mes_Liquidacion',$zmes);
		$this->db->where('Año_liquidacion',$zanio);		 
		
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

     
	 
    public function get_canti_liquispdo($preage_id,$zmes,$zanio) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('liquidaciones_totales_por_socio');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 
		 $this->db->where('Mes_Liquidacion',$zmes);
		 $this->db->where('Año_liquidacion',$zanio);		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }
	

 }