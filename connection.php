<?php 
    $servername = "localhost";
    $username = "root";
    $password = ""; // Changed from " " to ""
    $db_name = "sales";  

    // Use the variables instead of hardcoding to avoid mistakes
    $conn = new mysqli($servername, $username, $password, $db_name);

    if($conn->connect_error){
        die("Connection failed: " . $conn->connect_error);
    }

    // Connection successful
?>