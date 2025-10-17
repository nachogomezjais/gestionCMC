<style type="text/css">
.result_ok{
    background: none repeat scroll 0 0 #1EA700;
/*    border-radius: 20px 20px 20px 20px; */
    color: white;
    font-weight: bold;
    padding: 10px 20px;
    text-align: center;
	font-family: sans-serif;
}
</style>

<?php

header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
//header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Fecha en el pasado

header("Content-type: text/html; charset=utf-8"); 

header('Refresh: 1; URL=abmos.php');

//initialize the session
session_start();

session_register("var1nrosocio"); // registrar $variable en session.
$var1nrosocio=$varnrosocio; // El valor de la $variable se puede dar

//echo $var1nrosocio;

$link = mysql_connect("localhost", "wi550602", "baneZAti73") or die ("No se puede conectar");
//echo 'Conección Exitosa  :';
mysql_select_db("wi550602_cmc", $link);

$ClaveUsuario = $_POST['clave2']; 
  
$ssql = "update usuarios set password='$ClaveUsuario' where dni='$var1nrosocio' "; 
 
if (mysql_query($ssql, $link)) { 
//echo " Clave cambiada con exito "; 
} else { 
echo "Error de actualizacion "; 
} 
?> 
<div class="result_ok">Clave cambiada con exito.</div>
<br>
<br>
<input type="submit" onClick="javascript:window.close()" name="Submit2"  value="Aceptar">
