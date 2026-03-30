<?php
include "connection.php";
$res = $conn->query("SELECT product_id, product_name FROM product");
echo "<h2>Current Products:</h2><ul>";
while($row = $res->fetch_assoc()) {
    echo "<li>ID: " . $row['product_id'] . " - Name: '" . $row['product_name'] . "'</li>";
}
echo "</ul>";
?>
