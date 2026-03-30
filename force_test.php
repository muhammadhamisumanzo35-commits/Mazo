<?php
include "connection.php";

echo "<h2>Force Update Test</h2>";

$id = 201;
$img = "smartphone 5G.webp";

$sql = "UPDATE product SET product_image = '$img' WHERE product_id = $id";
if ($conn->query($sql)) {
    echo "Query successful. Rows affected: " . $conn->affected_rows . "<br>";
} else {
    echo "Query FAILED: " . $conn->error . "<br>";
}

$sql_check = "SELECT product_name, product_image FROM product WHERE product_id = $id";
$res = $conn->query($sql_check);
$row = $res->fetch_assoc();
echo "Verification: Product '{$row['product_name']}' has image: '{$row['product_image']}'";
?>
