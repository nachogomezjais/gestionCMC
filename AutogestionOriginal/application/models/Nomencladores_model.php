<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Nomencladores_model extends CI_Model {

   function getNomenclador($postData=null,$Tipo='C',$idObra=null){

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
        $searchQuery = " (sigla like '%".$searchValue."%' or NomCodigo like '%".$searchValue."%' or NomDescripcion like '%".$searchValue."%' ) ";
     }

     ## Veo si quiere saber de una consulta u obra social
     $this->db->select('*');
 	  switch($Tipo)	{
		case 'C':	
			$FiltrarSolo=" (NomDescripcion like 'CONSULTA%') " ;
			break;
		case 'O': // OSEP	
			$FiltrarSolo=" (IDObraSocial = $idObra) " ;
			break;		
		case 'OC': // OSEP	
			$FiltrarSolo=" (IDObraSocial = $idObra) and  (NomDescripcion like 'CONSULTA%') " ;
			break;		
			
	  }	


     ## Total number of records without filtering
     $this->db->select('count(*) as allcount');
	 $this->db->where($FiltrarSolo);	 
	 
     $records = $this->db->get('nomencladores')->result();
     $totalRecords = $records[0]->allcount;

     ## Total number of record with filtering
     $this->db->select('count(*) as allcount');
	 
	 $this->db->where($FiltrarSolo);	 
     if($searchValue != '')
        $this->db->where($searchQuery);
	
     $records = $this->db->get('nomencladores')->result();
     $totalRecordwithFilter = $records[0]->allcount;

     ## Fetch records	 
	 $this->db->where($FiltrarSolo);	 	 
     if($searchValue != '')
        $this->db->where($searchQuery);
     $this->db->order_by($columnName, $columnSortOrder);
     $this->db->limit($rowperpage, $start);
     $records = $this->db->get('nomencladores')->result();

     $data = array();

     foreach($records as $record ){

        $data[] = array( 
           "IDObraSocial"=>$record->IDObraSocial,
           "Sigla"=>$record->Sigla,
           "NomCodigo"=>$record->NomCodigo,
           "NomDescripcion"=>$record->NomDescripcion,
		   "Honorarios"=>$record->GalenoEsp,
		   "Gastos"=>$record->UG,
           "Pesos"=>$record->Pesos		   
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