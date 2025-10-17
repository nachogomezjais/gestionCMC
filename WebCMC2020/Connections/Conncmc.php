<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"

$hostname_Conn = "66.97.34.80";
$database_Conn = "cmc";
$username_Conn = "siscmc18";
$password_Conn = "CNcirculo2018";
$Conncmc = mysql_connect($hostname_Conn, $username_Conn, $password_Conn) or trigger_error(mysql_error(),E_USER_ERROR); 

//$hostname_Conn = "66.97.33.51";
//$database_Conn = "cbc";
//$username_Conn = "siscbc18";
//$password_Conn = "CNcolegio2018";

//$Conn = mysql_connect($hostname_Conn, $username_Conn, $password_Conn) or trigger_error(mysql_error(),E_USER_ERROR); 

//mysql_select_db ("cbc", $Conn) OR die ("No se puede conectar");


?>


