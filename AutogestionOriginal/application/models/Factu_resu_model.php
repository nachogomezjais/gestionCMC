<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

 class Factu_resu_model extends CI_Model {

  function __construct() {
   parent::__construct();
     }

     function all() {
         $query = $this->db->get('Factu_resumen');
		 
         return $query->result();
     }
	 
    public function get_encab_detafac($zmes,$zanio,$zid_os,$zpresenta,$zid_sanatorio,$preage_id) 
    {
		 $this->db->select("Anio_Fac,Mes_Fac,presentacion ,des_presentacion,IDObraSocial,sigla, CodigoSanatorio, Sanatorio, if(tipo_unidad='NULL', 'Honor.Propios', if(tipo_unidad is null, 'Honor.Propios', 'Convenio por subcodigo')) as Tipo, if(tipo_unidad='NULL', '', if(tipo_unidad is null, '', tipo_unidad)) as tipo_unidad, sum(tuh) as tug, sum(tug) as tuh, sum(tuh+tug) as total,if(tipo_unidad='NULL', 1, if(tipo_unidad is null, 1, 0)) as id_Tipo",false);
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Fac',$zanio);		 		 
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Presentacion',$zpresenta);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('CodigoSanatorio',$zid_sanatorio);		 		 
		 
		 $this->db->where("(tipo_unidad='NULL' OR tipo_unidad is null)",null,false);

		 $this->db->group_by('presentacion,CodigoSanatorio,Sanatorio,tipo_unidad');

		 $query=$this->db->get();
         return $result = $query->row();;		
		 
    }
	 
     function get_resumenfactu($zmes,$zanio,$zid_os,$zpresenta,$zcod_sanat,$preage_id) {
		 
		
		$this->db->select("presentacion,CodigoSanatorio,Sanatorio,if(tipo_unidad='NULL','Honor.Propios',if(tipo_unidad is null,'Honor.Propios','Convenio por subcodigo')) as Tipo,if(tipo_unidad='NULL','',if(tipo_unidad is null,'',tipo_unidad)) as tipo_unidad,sum(tuh) as tug,sum(tug) as tuh,sum(tuh+tug) as total",false); 
		 
		 
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Fac',$zanio);		 		 
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Presentacion',$zpresenta);
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('CodigoSanatorio',$zcod_sanat);		 
		 
		 $this->db->group_by('presentacion,CodigoSanatorio,Sanatorio,tipo_unidad');
		 



		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		   $query=$this->db->get();		 
		   return $query->result();		
     }	 
	 
	 
	 
     function get_resumenfactu_pdo($zmes,$zanio,$preage_id,$start=null, $length=100, $order=null, $dir=null) {
		if($order !=null) {
            $this->db->order_by($order, $dir);
			}
		else {
			$this->db->order_by("IDObraSocial");
		}		 
		
		$this->db->select("Presentacion,des_presentacion,IDObraSocial,sigla, CodigoSanatorio, Sanatorio, if(tipo_unidad='NULL', 'Honor.Propios', if(tipo_unidad is null, 'Honor.Propios', 'Convenio por subcodigo')) as Tipo, if(tipo_unidad='NULL', '', if(tipo_unidad is null, '', tipo_unidad)) as tipo_unidad, sum(tuh) as tug, sum(tug) as tuh, sum(tuh+tug) as total,if(tipo_unidad='NULL', 1, if(tipo_unidad is null, 1, 0)) as id_Tipo",false); 
		 
		 
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Fac',$zanio);		 		 
		 $this->db->where('Mes_Fac',$zmes);
		 
		 $this->db->group_by('presentacion,IDObraSocial,CodigoSanatorio,tipo_unidad');
		 



		 //$query=$this->db->limit($length,$start)->get();
        // $query = $this->db->query("Select NroComp,Fecha,Renglon1,Neto,Iva,Total FROM liq_enca Where year(Fecha)=2016 and month(Fecha)=12 and Preage_id=963;");
		 //log_message('debug',print_r($query,TRUE));			
         // return $query->result();
		   //$query=$this->db->get();		 
		   return $this->db->limit($length,$start)->get();	
     }	 

     function get_resumenfactu_pdo_pdf($zmes,$zanio,$preage_id) {
		
		$this->db->select("Presentacion,des_presentacion,IDObraSocial,sigla, CodigoSanatorio, Sanatorio, if(tipo_unidad='NULL', 'Honor.Propios', if(tipo_unidad is null, 'Honor.Propios', 'Convenio por subcodigo')) as Tipo, if(tipo_unidad='NULL', '', if(tipo_unidad is null, '', tipo_unidad)) as tipo_unidad, sum(tuh) as tug, sum(tug) as tuh, sum(tuh+tug) as total,if(tipo_unidad='NULL', 1, if(tipo_unidad is null, 1, 0)) as id_Tipo",false); 
		 
		 
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Fac',$zanio);		 		 
		 $this->db->where('Mes_Fac',$zmes);
		 
		 $this->db->group_by('presentacion,IDObraSocial,CodigoSanatorio,tipo_unidad');
		 
		$query=$this->db->get();
		$result=$query->result_array();
 // recuerda que puiedes hacer cualquier filtro usando SQL
 // como limitar el numero de registros, mostrar todo en mayúscula, etc..

        $arrDatos=array();
		$suma=0;
        foreach ($result as $row){
            $arrDatos[] = array(
                htmlspecialchars($row['Presentacion'].' '.$row['des_presentacion'],ENT_QUOTES),
                htmlspecialchars($row['IDObraSocial'].' '.$row['sigla'],ENT_QUOTES),
                htmlspecialchars($row['CodigoSanatorio'].' '.$row['Sanatorio'],ENT_QUOTES),				
                htmlspecialchars($row['Tipo'],ENT_QUOTES),				
                htmlspecialchars($row['tipo_unidad'],ENT_QUOTES),				
                htmlspecialchars(number_format($row['tug'],2,",","."),ENT_QUOTES),				
                htmlspecialchars(number_format($row['tuh'],2,",","."),ENT_QUOTES),								
                htmlspecialchars(number_format($row['total'],2,",","."),ENT_QUOTES),				

				
            ); 
			$suma+=$row['total'];
        }
		
		$arrDatos[]=array('','','','','','','Total', number_format($suma,2,",","."));
        return($arrDatos);
     }	 

     function get_canti_resumenfactu_pdo($zmes,$zanio,$preage_id) {
		 
		
		$this->db->select("COUNT(*) as num"); 
		 
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Fac',$zanio);		 		 
		 $this->db->where('Mes_Fac',$zmes);
		 
		 $this->db->group_by('presentacion,IDObraSocial,CodigoSanatorio,tipo_unidad');
		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
     }	 
	 
    public function get_canti_resufac($zmes,$zanio,$zid_os,$zpresenta,$preage_id) 
    {
		 $this->db->select("COUNT(*) as num");
		 $this->db->from('Factu_deta');
		 $this->db->where('Mes_Fac',$zmes);
		 $this->db->where('Anio_Fac',$zanio);		 
		 $this->db->where('IDObraSocial',$zid_os);		 
		 $this->db->where('NroPresentacion',$zpresenta);
		 
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 
		 $query=$this->db->get();
		
		
        $result = $query->row();
        if(isset($result)) return $result->num;
        return 0;
    }
	 


     
	 
	

 }