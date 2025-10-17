<?php 
// Database connection info 
$dbDetails = array( 
    'host' => '66.97.33.51', 
    'user' => 'siscbc18', 
    'pass' => 'CNcolegio2018', 
    'db'   => 'cbc' 
); 
 
// DB table to use 
 $table = 'OBRASOC'; 

$sql = "SELECT CODSOC, SIGLA, UH, NOMPREPAGA, NOMEN, TIPO FROM OBRASOC WHERE ESTADO='HABILITADA' ORDER BY CODSOC"; 
 
// Table's primary key 
$primaryKey = 'CODSOC'; 
 
// Array of database columns which should be read and sent back to DataTables. 
// The `db` parameter represents the column name in the database.  
// The `dt` parameter represents the DataTables column identifier. 
$columns = array( 
    array( 'db' => 'CODSOC', 'dt' => 0 ), 
    array( 'db' => 'SIGLA',  'dt' => 1 ), 
    array( 'db' => 'UH',      'dt' => 2 ), 
    array( 'db' => 'NOMPREPAGA',     'dt' => 3 ), 
    array( 'db' => 'ESTADO',    'dt' => 4 ),
    array( 'db' => 'NOMEN',    'dt' => 5 ),
    array( 'db' => 'TIPO',    'dt' => 6 ),
); 

// Include SQL query processing class 
require 'ssp.class.php'; 
 
// Output data as json format 
echo json_encode( 
    SSP::simple( $_GET, $dbDetails, $table, $primaryKey, $columns ) 
);