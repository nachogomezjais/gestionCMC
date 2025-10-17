<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mensajes_model extends CI_Model {
    function get_titulocorto($id_usuario){
		 $this->db->select("noticias.id,titulo as titulocorto,fechacreacion",false); 
		 $this->db->from('noticias');
		 $this->db->join('noticia_leida','noticias.id=noticia_leida.id_noticia and '.$id_usuario.' =noticia_leida.id_usuario','left');
		 $this->db->where('fechavencimiento >=', date("Y-m-d H:i:s"));		 		 		 
		 $this->db->where(' noticia_leida.id_usuario IS NULL',NULL,false);		 		 		 		 
		 $this->db->order_by('fechacreacion', 'DESC');
		 

		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Id"=>htmlspecialchars($record->id,ENT_QUOTES),			
			   "TituloCorto"=>htmlspecialchars($record->titulocorto,ENT_QUOTES),
			   "Tiempo"=>$this->time_ago($record->fechacreacion),
			   "Cantidad"=>$query->num_rows()
			); 
		}
     return $data; 
    }
  function get_mensajespublicados($id_usuario){

		 $this->db->select("noticias.id,titulo,copete,fechacreacion,count(noticia_leida.id) as visitas",false); 
		 $this->db->from('noticias');
		 $this->db->join('noticia_leida','noticias.id=noticia_leida.id_noticia' ,'left');		 
		 $this->db->where('noticias.id_usuario', $id_usuario);		 		 		 		 
		 $this->db->where('fechavencimiento >=', date("Y-m-d H:i:s"));	
		 $this->db->group_by('noticias.id'); 		 
		 $this->db->order_by('fechacreacion', 'DESC');
		 
	  	 $query=$this->db->get();
		 
         return $query->result();		
   }

   
   function get_mensajes($id_usuario){

		 $this->db->select("noticias.id,titulo,copete,fechacreacion,if(noticia_leida.id_usuario is null,0,1) as leida",false); 
		 $this->db->from('noticias');
		 $this->db->join('noticia_leida','noticias.id=noticia_leida.id_noticia and '.$id_usuario.' =noticia_leida.id_usuario','left');
		 $this->db->where('fechavencimiento >=', date("Y-m-d H:i:s"));		 		 		 
		 $this->db->order_by('fechacreacion', 'DESC');
		 

		 $query=$this->db->get();		 		 
		 $records= $query->result();		


		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Id"=>htmlspecialchars($record->id,ENT_QUOTES),			
			   "Titulo"=>htmlspecialchars($record->titulo,ENT_QUOTES),
			   "Copete"=>htmlspecialchars($record->copete,ENT_QUOTES),
			   "Tiempo"=>$this->time_ago($record->fechacreacion),
			   "Leida"=>$record->leida
			); 
		}
     return $data; 
   }
   
 function del_mensaje($id_mensaje,$id_usuario)  
	{
	$this->db->delete('noticias', array('id' => $id_mensaje,'id_usuario'=>$id_usuario));  	 
	
	return $this->db->affected_rows();
	
	}
 function get_unmensaje($id_mensaje){


		$this->db->select("id,titulo,noticia,DATE_FORMAT(fechacreacion,'%d/%m/%Y %H:%i:%s') as fechacreacion,nombre_usuario",false); 
		 $this->db->from('noticias');
		 $this->db->where('id', $id_mensaje);		 		 		 		 
		 $this->db->where('fechavencimiento >=', date("Y-m-d H:i:s"));		 		 		 

		 

		 $query=$this->db->get();		 		 
		 $records= $query->result();		

		$data = array();

		foreach($records as $record ){

			$data[] = array( 
			   "Id"=>htmlspecialchars($record->id,ENT_QUOTES),			
			   "Titulo"=>htmlspecialchars($record->titulo,ENT_QUOTES),
			   "Noticia"=>html_entity_decode($record->noticia),
			   "Fecha"=>$record->fechacreacion,
			   "Autor"=>$record->nombre_usuario
			); 
		}
     return $data; 
   }   
  
  // marca un mensaje como leido
	function set_leido($id_mensaje,$id_usuario)
	 {
		$this->db->where('id_noticia', $id_mensaje);
		$this->db->where('id_usuario', $id_usuario);		
		$q = $this->db->get('noticia_leida');
		$this->db->reset_query();
 
		if ( $q->num_rows() <= 0 ) 
		{	
			$data=array('id_noticia'=>$id_mensaje,'id_usuario'=>$id_usuario);
			$this->db->insert('noticia_leida',$data);
		}       
	 }

	// insertar un mesjae
	function set_mensaje($datos)
	 {
		$this->db->insert('noticias', $datos);
		return $this->db->insert_id();	 

	 }	 
   // devuelve tiempo de una noticia
	 public function time_ago($fecha) {
		   $months = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
		  
		  //$diff = $dnow->diff($dpost);

		  //$seconds= ( ($diff->days * 24 ) * 60 ) + ( $diff->i * 60 ) + $diff->s ;
		  $seconds= strtotime('now') - strtotime($fecha);
		
		  //log_message('debug',print_r( strtotime('now'),TRUE));		
		  //log_message('debug',print_r(strtotime($fecha),TRUE));		
		  
		 //log_message('debug',print_r($seconds,TRUE));		
		  // dividimos por mil porque son milisegundos
		  //$seconds = ($dnow->diff($dpost)) / 1000;


		  // aquí pongo algunos ejemplos, puedes añadir más `if else` para hacer los tiempos más específicos
		  if ($seconds <= 10) {
			return "ahora mismo";
		  } else if ($seconds < 60) {
			return "hace " . ceil($seconds) . " segundos";
		  } else if ($seconds < 300) {
			return "hace " . (ceil($seconds / 60)) . " minutos";
		  } else if ($seconds < 1000) {
			return "hace 15 minutos";
		  } else if ($seconds < 2000) {
			return "hace 30 minutos";
		  } else if ($seconds < 86400) {
			return "hace " . (ceil($seconds / 3600)) . " horas";
		  } else if ($seconds < 610000) {
			return "hace " . (ceil($seconds / 86400)) . " días";
		  } else if ($seconds < 2600000) {
			return "hace " . (ceil($seconds / 604800)) . " semanas";
		  } else if ($seconds < 32000000) {
			return "hace " . (ceil($seconds / 2592000)) . " meses";
		  } else if ($seconds < 95000000) {
			return "hace " . (ceil($seconds / 31536000)) . " años";
		  } else {
			return "el ".$fecha;
		  }
	}
   
   

}