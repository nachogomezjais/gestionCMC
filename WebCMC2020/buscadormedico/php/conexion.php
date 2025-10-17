<?php 
function getConnexion()
{
  $mysqli = new Mysqli('66.97.34.80', 'siscmc18', 'CNcirculo2018', 'cmc');
  if($mysqli->connect_errno) exit('Error en la conexión: ' . $mysqli->connect_errno);
  //$mysqli->set_charset('utf8');
  return $mysqli;
}