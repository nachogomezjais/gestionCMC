<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Factu_deta_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('Factu_deta');
		 
         return $query->result();
     }
	 function get_detallefactu_totales($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) {
		 $this->db->select("idobrasocial,sigla,nropresentacion,presentacion,codigoanaanaefector,nomcodigo,nomdescripcion,sum(cantidad) as Cantidades,codigosanatorio,sanatorio,sum(thonorarios) as honorarios,sum(tgastos) as gastos,sum(importecategoria) as categoria,sum(precio)  as total");
		 
		 
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
        $this->db->group_by('nomcodigo');
        $this->db->order_by('nomcodigo', 'asc');
		//$query=$this->db->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
        //return $query->result();
		 return $this->db->get();
        
		 
	 } 
	 function get_detallefactu_subcodigo($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) {
		 $this->db->select("idobrasocial,sigla,nropresentacion,presentacion,codigoanaanaefector,nomcodigo,nomdescripcion,nroafiliado,apno,cantidad,thonorarios,tgastos,Precio");
		 
		 
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('codigoanaanaefector !=','0');		 		 		 
        
        $this->db->order_by('codigoanaanaefector', 'asc');
		//$query=$this->db->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
        //return $query->result();
		 return $this->db->get();
        
		 
	 } 	 
	 function get_detallefactu_paraliqui($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) {
		 $this->db->select("idobrasocial,sigla,nropresentacion,presentacion,codigoanaanaefector,nroafiliado,cmbo,apno,nomcodigo,nomdescripcion,cantidad,codigosanatorio,sanatorio,thonorarios,tgastos,importecategoria,precio");
		 
		 
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
        $this->db->order_by('nomcodigo', 'asc');
		//$query=$this->db->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
        //return $query->result();
		 return $this->db->get();
        
		 
	 } 
	 
     public function get_detallefactu($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id,$start=null, $length=null, $order=null, $dir=null) {
		 
        if($order !=null) {
            $this->db->order_by($order, $dir);
        }
		
		
		 $this->db->select("nroorden,date_format(fecharealizacion,'%d/%m/%Y') as FecRealizacion,cgpo,NroAfiliado,cmbo,apno,NomCodigo,NomDescripcion,cantidad,THonorarios,tGastos,Precio as total");
		 
		 
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 


		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 return $this->db->limit($length,$start)->get();
     }	 
	 
	public function get_detallefactu_subcodigox($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id,$start=null, $length=null, $order=null, $dir=null) {
		 
        if($order !=null) {
            $this->db->order_by($order, $dir);
        }
		
		
		 $this->db->select("IDObraSocial,sigla,nropresentacion,presentacion,codigoanaanaefector,NomCodigo,NomDescripcion,NroAfiliado,apno,cantidad,THonorarios,tGastos,Precio");
		 
		 
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('codigoanaanaefector !=','0');		 		 		 


		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		 return $this->db->limit($length,$start)->get();
     }	 
	 
    public function get_canti_detafac($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }

	public function get_canti_detafac_subcodigo($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $this->db->where('codigoanaanaefector !=','0');		 		 		 		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }
    public function get_sum_detafac($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) 
    {
		 $this->db->select("sum(precio) as Total");
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->Total;
        return 0;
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

     
	 
	

 }