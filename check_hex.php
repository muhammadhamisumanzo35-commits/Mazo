<?php
include "connection.php";
$id = 102;
$res = $conn->query("SELECT product_name, product_image FROM product WHERE product_id = $id");
$row = $res->fetch_assoc();
echo "Name: '" . $row['product_name'] . "' (Hex: " . bin2hex($row['product_name']) . ")<br>";
echo "Img: '" . $row['product_image'] . "' (Hex: " . bin2hex($row['product_image']) . ")<br>";
?>
