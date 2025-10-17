<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"

$hostname_Conn = "localhost";
$database_Conn = "wi550602_cmc";
$username_Conn = "wi550602";
$password_Conn = "baneZAti73";
$Conn = mysql_connect($hostname_Conn, $username_Conn, $password_Conn) or trigger_error(mysql_error(),E_USER_ERROR); 
?>


