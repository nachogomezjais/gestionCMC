<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Obrassociales_model extends CI_Model {

   function getObrassociales($postData=null){

     $response = array();

     ## Read value
     $draw = $postData['draw'];
     $start = $postData['start'];
     $rowperpage = $postData['length']; // Rows display per page
     $columnIndex = $postData['order'][0]['column']; // Column index
     $columnName = $postData['columns'][$columnIndex]['data']; // Column name
     $columnSortOrder = $postData['order'][0]['dir']; // asc or desc
     $searchValue = $postData['search']['value']; // Search value

     ## Search 
     $searchQuery = "";
     if($searchValue != ''){
        $searchQuery = " (sigla like '%".$searchValue."%' or RazonSocial like '%".$searchValue."%'  ) ";
     }

     ## Veo si quiere saber de una consulta u obra social
     $this->db->select('*');


     ## Total number of records without filtering
     $this->db->select('count(*) as allcount');

	 
     $records = $this->db->get('obrassocialesweb')->result();
     $totalRecords = $records[0]->allcount;

     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 

     if($searchValue != '')
        $this->db->where($searchQuery);
	
     $records = $this->db->get('obrassocialesweb')->result();
     $totalRecordwithFilter = $records[0]->allcount;

     ## Fetch records	 

     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('obrassocialesweb')->result();

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "IDObraSocial"=>$record->IDObraSocial,
           "Sigla"=>$record->Sigla,
           "RazonSocial"=>$record->RazonSocial,
           "CUIT"=>$record->CUIT,
           "Estado"=>$record->Estado
        ); 
     }

     ## Response
     $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecordwithFilter,
        "iTotalDisplayRecords" => $totalRecords,
        "aaData" => $data
     );

		//	log_message('error',print_r('postdate',TRUE));	
		//	log_message('error',print_r($postData,TRUE));						


     return $response; 
   }

}