<?php
session_start();

//unset($_SESSION['idusuario']); 

//$_SESSION["idusuario"] = ""; 

echo "<script> window.close(); </script>";
header("Location: http://autogestioncmcat.org.ar/bienvenido"); // Redireccionando a la pagina index.php


// if(session_destroy()) // Destruye todas las sesiones
// {
// //header("Location: index.php"); // Redireccionando a la pagina index.php
// header("Location: http://www.cirmedcat.org.ar/"); // Redireccionando a la pagina index.php
// }
// 



    
?>

