<?php 
include 'connection.php'; 
$res = $conn->query('SELECT * FROM login LIMIT 1'); 
$row = $res->fetch_assoc(); 
print_r(array_keys($row)); 
?>
