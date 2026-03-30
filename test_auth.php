<?php
include "connection.php";
$username = 'manager';
$password = 'manager123';
$sql = "SELECT * from login WHERE username = '$username' and password = '$password'";  
$result = mysqli_query($conn, $sql);  
if (!$result) {
    echo "Query Error: " . mysqli_error($conn) . "\n";
} else {
    $row = mysqli_fetch_array($result, MYSQLI_ASSOC);  
    $count = mysqli_num_rows($result);
    echo "Count: $count\n";
    print_r($row);
}
?>
