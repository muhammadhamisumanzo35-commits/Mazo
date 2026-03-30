<?php
include "connection.php";

$img = "desktop computer.avif";
$id = 102;

$sql = "UPDATE product SET product_image = '$img' WHERE product_id = $id";
if ($conn->query($sql)) {
    echo "Successfully updated ID $id with $img. Affected: " . $conn->affected_rows;
} else {
    echo "Error: " . $conn->error;
}
?>
