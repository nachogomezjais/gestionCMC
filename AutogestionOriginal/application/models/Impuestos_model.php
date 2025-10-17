<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Impuestos_model extends CI_Model {

   function getIngresosBrutos($postData=null,$preage_id,$zanio=0){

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
	 
     $records = $this->db->get('Ingresos_Brutos')->result();
     $totalRecords = $records[0]->allcount;

     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 	 

     if($searchValue != '')
        $this->db->where($searchQuery);
	
     $records = $this->db->get('Ingresos_Brutos')->result();
     $totalRecordwithFilter = $records[0]->allcount;

     ## Fetch records	 
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('Ingresos_Brutos')->result();

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "Mes_Liqui"=>$record->Mes_Liqui,
           "Anio_Liqui"=>$record->Anio_Liqui,
           "Nro_Liqui"=>$record->Nro_Liqui,
           "NroRecibo"=>$record->NroRecibo,
           "TUH"=>$record->TUH,
           "ImpRetenido"=>$record->ImpRetenido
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
   function getGanancias($postData=null,$preage_id,$zanio=0){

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
	 
     $records = $this->db->get('Ganancias')->result();
     $totalRecords = $records[0]->allcount;

     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 	 

     if($searchValue != '')
        $this->db->where($searchQuery);
	
     $records = $this->db->get('Ganancias')->result();
     $totalRecordwithFilter = $records[0]->allcount;

     ## Fetch records	 
	 $this->db->where('IDNroInscripcionEfector',$preage_id);		 		 		 	 
	 $this->db->where($FiltrarAnio);	 
	 
     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('Ganancias')->result();

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "Mes_Liqui"=>$record->Mes_Liqui,
           "Anio_Liqui"=>$record->Anio_Liqui,
           "Nro_Liqui"=>$record->Nro_Liqui,
           "IDCodigoDescuento"=>$record->IDCodigoDescuento,		   
           "Descuento"=>$record->Descuento,		   		   
           "NroRecibo"=>$record->NroRecibo,
           "TUH"=>$record->TUH,
           "ImpRetenido"=>$record->ImpRetenido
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

}