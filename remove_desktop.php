<?php
include "connection.php";
$name = "Desktop Computer";
$sql = "DELETE FROM product WHERE product_name LIKE '%$name%'";
if ($conn->query($sql)) {
    echo "Successfully removed records matching '$name'. Affected rows: " . $conn->affected_rows;
} else {
    echo "Error: " . $conn->error;
}
?>
