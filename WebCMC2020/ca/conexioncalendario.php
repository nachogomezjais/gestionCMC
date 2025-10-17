<?php
try
{
	/*$bdd = new PDO('mysql:host=localhost;dbname=calendar;charset=utf8', 'root', '');*/
	$bdd = new PDO('mysql:host=66.97.34.80;dbname=cmc;charset=utf8', "siscmc18", "CNcirculo2018");
   
}
catch(Exception $e)
{
        die('Error : '.$e->getMessage());
}