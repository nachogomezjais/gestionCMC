<?php
defined('BASEPATH') OR exit('No direct script access allowed');


if ( !function_exists('op_menu'))
{
   function op_menu($Op,$Subop=0){
	   
	   $Menu=new SplFixedArray(16);
	   
	   $Menu[$Op]="active";
	   
	   if ($Subop >0) {
			$Menu[$Subop]="active";		   
	   }
	   
	return $Menu;
   }	
   
}   

if ( !function_exists('tipo_usuario'))
{
   function ftipo_usuario($xdni){
	   
	$tipo="N";	
	//recupero tipo de usuario y devuelvo de que se trata

	if ((900 <= $xdni) && ($xdni <= 999)) {	
		$tipo="A";
	}
	elseif ($xdni > 1000000) {
		$tipo="U";
	}
	return $tipo;
   }	
   
}   