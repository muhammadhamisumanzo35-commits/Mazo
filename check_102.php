<?php
include "connection.php";
$id = 102;
$res = $conn->query("SELECT * FROM product WHERE product_id = $id");
$row = $res->fetch_assoc();
echo "ID: " . $row['product_id'] . "<br>";
echo "Name: " . $row['product_name'] . "<br>";
echo "Image: '" . $row['product_image'] . "'<br>";
?>
