<?php
include "connection.php";

$img = "desktop computer.avif";
$name = "Desktop Computer";

$sql = "UPDATE product SET product_image = '$img' WHERE product_name LIKE '%$name%'";
if ($conn->query($sql)) {
    echo "Successfully updated " . $conn->affected_rows . " rows for Desktop Computer.";
} else {
    echo "Error: " . $conn->error;
}
?>
