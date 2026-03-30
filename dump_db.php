<?php
include "connection.php";
$output = "DB Dump:\n";
$result = $conn->query("SELECT product_id, product_name, product_image FROM product");
while($row = $result->fetch_assoc()){
    $output .= "ID: {$row['product_id']} | Name: {$row['product_name']} | Image: '{$row['product_image']}'\n";
}
file_put_contents("db_dump.txt", $output);
echo "Dumped to db_dump.txt";
?>
