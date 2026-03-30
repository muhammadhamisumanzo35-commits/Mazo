<?php
include "connection.php";
echo "Columns in 'product':<br>";
$res = $conn->query("SELECT * FROM product LIMIT 1");
while ($finfo = $res->fetch_field()) {
    echo "- " . $finfo->name . "<br>";
}

echo "<br>Raw first row:<br>";
$res = $conn->query("SELECT * FROM product LIMIT 1");
$row = $res->fetch_row();
var_dump($row);
?>
