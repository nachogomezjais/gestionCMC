
<?php

// Pasamos los datos del formulario. 
session_start(); 

$zcodigoos = $_POST['zcodigoos']; 


header("Cache-Control: no-cache, must-revalidate"); // HTTP/1.1
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT"); // Fecha en el pasado

header("Content-type: text/html; charset=utf-8"); 

header('Refresh: 2; URL=abmos.php');
// Incluimos la conexión. 
//include_once("Connections/cnCubra2015.php"); 



include("Connections\Conn.php");

$link = mysql_connect("localhost", "wi550602", "baneZAti73") or die ("No se puede conectar");
echo 'Conección Exitosa';
mysql_select_db("wi550602_cmc", $link);

$NroOS=$_POST['NroOS'];
$UltimoPago = $_POST['UP']; 
$FechaUltimoPago = $_POST['FUP']; 
$Estado = $_POST['Estado']; 

$ssql = "update obrassociales set UltimoPago='$UltimoPago', FechaUltimoPago='$FechaUltimoPago' , Estado='$Estado' where IDObraSocial=" . $NroOS;  
 
// Liberamos los datos con la condición if. 
if (mysql_query($ssql, $link)) { 
echo "Actualización exitosa "; 
} else { 
echo "Error de actualizacion "; 
} 
// Mostramos los datos. 

echo 'Obra Social Nro: ' . $_POST['NroOS'] . ', - ' . $_POST['Sigla'] . '<br /><br />'; 
echo 'Actualización realizada con exito. <br /><br />';
echo '<a href="abmos.php" target="_self">Aceptar</a>'; 
// Cerramos la conexion con el servidor. 
//mysql_close($conexion); 
?> 