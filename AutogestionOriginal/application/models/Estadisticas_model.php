<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Estadisticas_model extends CI_Model {
   
   function getLiquimensual($preage_id,$anio=0){

		 $response = array();
		 $short = array('',
			  'Ene', 
			  'Feb', 
			  'Mar', 
			  'Abr', 
			  'May', 
			  'Jun', 
			  'Jul', 
			  'Ago', 
			  'Sep', 
			  'Oct', 
			  'Nov', 
			  'Dic'
			);	
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("Anio_Liqui,mes_liqui,sum(Subtotal) as totBruto,sum(total) as totpagado",false); 
		 
		 $this->db->from('liquidaciones_totales_por_socio');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Liqui',$anio);		 		 
		 
		 $this->db->group_by('Anio_Liqui,Mes_Liqui');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Anio"=>$record->Anio_Liqui,
			   "Mes"=>$record->mes_liqui,
			   "Mes_Nom"=>$short[$record->mes_liqui],
			   "TotBruto"=>$record->totBruto,
			   "totpagado"=>$record->totpagado
			); 
		}
     return $data; 
   }
   
   function getFactumensual($preage_id,$anio=0){

		 $response = array();
		 $short = array('',
			  'Ene', 
			  'Feb', 
			  'Mar', 
			  'Abr', 
			  'May', 
			  'Jun', 
			  'Jul', 
			  'Ago', 
			  'Sep', 
			  'Oct', 
			  'Nov', 
			  'Dic'
			);	
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("anio_fac,mes_fac,sum(tug+tuh) as totMes",false); 
		 
		 $this->db->from('Factu_resumen');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('anio_fac',$anio);		 		 
		 
		 $this->db->group_by('anio_fac,mes_fac');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Anio"=>$record->anio_fac,
			   "Mes"=>$record->mes_fac,
			   "Mes_Nom"=>$short[$record->mes_fac],
			   "TotMes"=>$record->totMes
			); 
		}
     return $data; 
   }
   
   function getIngBrutoAnual($preage_id,$anio=0){

		 $response = array();
		 $short = array('',
			  'Ene', 
			  'Feb', 
			  'Mar', 
			  'Abr', 
			  'May', 
			  'Jun', 
			  'Jul', 
			  'Ago', 
			  'Sep', 
			  'Oct', 
			  'Nov', 
			  'Dic'
			);	
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("Anio_Liqui,mes_liqui,sum(TUH) as baseImponible,sum(ImpRetenido) as ImpRetenido",false); 
		 
		 $this->db->from('Ingresos_Brutos');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Liqui',$anio);		 		 
		 
		 $this->db->group_by('Anio_Liqui,Mes_Liqui');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Anio"=>$record->Anio_Liqui,
			   "Mes"=>$record->mes_liqui,
			   "Mes_Nom"=>$short[$record->mes_liqui],
			   "baseImponible"=>$record->baseImponible,
			   "ImpRetenido"=>$record->ImpRetenido
			); 
		}
     return $data; 
   }
  
   function getResudescanual($postData=null,$preage_id,$zanio=0){

     $response = array();

     ## Read value
     $draw = $postData['draw'];
     $start = $postData['start'];
     $rowperpage = $postData['length']; // Rows display per page
     $columnIndex = $postData['order'][0]['column']; // Column index
     $columnName = $postData['columns'][$columnIndex]['data']; // Column name
     $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
     $searchValue = $postData['search']['value']; // Search value

	$FiltrarAnio=" (Anio_Liqui = $zanio) " ;
     ## Search 
     $searchQuery = "";

     ## Veo si quiere saber de una consulta u obra social
     $this->db->select('*');

     ## Total number of records without filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 $this->db->group_by('Anio_Liqui,Cod_Descu');	 

	 $totalRecords=0;
     $records = $this->db->get('liquidacion_descuentos')->result();
	 if(isset($records[0]->allcount)) {
		$totalRecords = $records[0]->allcount;}



     



     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 	 
	 $this->db->group_by('Anio_Liqui,Cod_Descu');	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
	 
	 $totalRecordwithFilter=0;
     $records = $this->db->get('liquidacion_descuentos')->result();
	 if(isset($records[0]->allcount)) {
		 $totalRecordwithFilter = $records[0]->allcount;}

     ## Fetch records	 
     $this->db->select('Anio_Liqui, Cod_Descu,Descuento, sum(Importe) as totdescu',false);	 
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 $this->db->group_by('Anio_Liqui,Cod_Descu');	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('liquidacion_descuentos')->result();
	 
				
			$sql=$this->db->last_query();
			log_message('error',print_r('en resuliq anaul',TRUE));						
			log_message('error',print_r($sql,TRUE));		 				

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "Anio_Liqui"=>$record->Anio_Liqui,
           "Cod_Descu"=>$record->Cod_Descu,
           "Descuento"=>$record->Descuento,		   
           "Tot_desc"=>$record->totdescu
        ); 
     }

     ## Response
     $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecordwithFilter,
        "iTotalDisplayRecords" => $totalRecords,
        "aaData" => $data
     );

			//log_message('error',print_r('en Ajax',TRUE));						
			//log_message('error',print_r($response,TRUE));	

     return $response; 
   }
  
// para descuentos  
   function getResuliqanual($postData=null,$preage_id,$zanio=0){

     $response = array();

     ## Read value
     $draw = $postData['draw'];
     $start = $postData['start'];
     $rowperpage = $postData['length']; // Rows display per page
     $columnIndex = $postData['order'][0]['column']; // Column index
     $columnName = $postData['columns'][$columnIndex]['data']; // Column name
     $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
     $searchValue = $postData['search']['value']; // Search value

	$FiltrarAnio=" (Anio_Liqui = $zanio) " ;
     ## Search 
     $searchQuery = "";

     ## Veo si quiere saber de una consulta u obra social
     $this->db->select(' Mes_Liqui,Anio_Liqui,Nro_Liqui,sum(TUH) as tothon,sum(TUG) as totga,sum(TUH) + sum(TUG) as total',false);

     ## Total number of records without filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 $this->db->group_by('Anio_Liqui,Mes_Liqui,Nro_Liqui');	 

	 
     $records = $this->db->get('liquidacion_OS')->result();
     $totalRecords = $records[0]->allcount;

     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 	 
	 $this->db->group_by('Anio_Liqui,Mes_Liqui,Nro_Liqui');	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
	
     $records = $this->db->get('liquidacion_OS')->result();
     $totalRecordwithFilter = $records[0]->allcount;

     ## Fetch records	 
     $this->db->select(' Mes_Liqui,Anio_Liqui,Nro_Liqui,sum(TUH) as tothon,sum(TUG) as totga,sum(TUH) + sum(TUG) as total',false);	 
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 $this->db->group_by('Anio_Liqui,Mes_Liqui,Nro_Liqui');	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('liquidacion_OS')->result();
	 
				
			$sql=$this->db->last_query();
			log_message('error',print_r('en resuliq anaul',TRUE));						
			log_message('error',print_r($sql,TRUE));		 				

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "Mes_Liqui"=>$record->Mes_Liqui,
           "Anio_Liqui"=>$record->Anio_Liqui,
           "Nro_Liqui"=>$record->Nro_Liqui,
           "Tot_hon"=>$record->tothon,		   
           "Tot_gto"=>$record->totga,		   		   
           "Total"=>$record->total
        ); 
     }

     ## Response
     $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecordwithFilter,
        "iTotalDisplayRecords" => $totalRecords,
        "aaData" => $data
     );

			//log_message('error',print_r('en Ajax',TRUE));						
			//log_message('error',print_r($response,TRUE));	

     return $response; 
   }
// fin descuentos  
  
    function getGananciaAnual($preage_id,$anio=0){

		 $response = array();
		 $short = array('',
			  'Ene', 
			  'Feb', 
			  'Mar', 
			  'Abr', 
			  'May', 
			  'Jun', 
			  'Jul', 
			  'Ago', 
			  'Sep', 
			  'Oct', 
			  'Nov', 
			  'Dic'
			);	
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("Anio_Liqui,mes_liqui,sum(TUH) as baseImponible,sum(ImpRetenido) as ImpRetenido",false); 
		 
		 $this->db->from('Ganancias');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Liqui',$anio);		 		 
		 
		 $this->db->group_by('Anio_Liqui,Mes_Liqui');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Anio"=>$record->Anio_Liqui,
			   "Mes"=>$record->mes_liqui,
			   "Mes_Nom"=>$short[$record->mes_liqui],
			   "baseImponible"=>$record->baseImponible,
			   "ImpRetenido"=>$record->ImpRetenido
			); 
		}
     return $data; 
   }  

    function getResuAnualLiq($preage_id,$anio=0){

		 $response = array();
		 $short = array('',
			  'Ene', 
			  'Feb', 
			  'Mar', 
			  'Abr', 
			  'May', 
			  'Jun', 
			  'Jul', 
			  'Ago', 
			  'Sep', 
			  'Oct', 
			  'Nov', 
			  'Dic'
			);	
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("Mes_Liqui, Anio_Liqui,sum(TUH) as tothon, sum(TUG) as totga",false); 
		 
		 $this->db->from('liquidacion_OS');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Liqui',$anio);		 		 
		 
		 $this->db->group_by('Anio_Liqui,Mes_Liqui');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Anio"=>$record->Anio_Liqui,
			   "Mes"=>$record->Mes_Liqui,
			   "Mes_Nom"=>$short[$record->Mes_Liqui],
			   "Tot_Hon"=>$record->tothon,
			   "Tot_Gto"=>$record->totga
			); 
		}
     return $data; 
   }  

//descuentos grafico
    function getResuAnualDesc($preage_id,$anio=0){

		 $response = array();
		 if ($anio==0) {
			 $anio=date("Y");
		 }

		$this->db->select("left(concat(Cod_Descu,'-',descuento),20) as Descuento, sum(Importe) as totdescu",false); 
		 
		 $this->db->from('liquidacion_descuentos');
		 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 
		 $this->db->where('Anio_Liqui',$anio);		 		 
		 
		 $this->db->group_by('Anio_Liqui,Cod_Descu');
		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Descuento"=>$record->Descuento,
			   "Total"=>$record->totdescu
			); 
		}
     return $data; 
   }  


}