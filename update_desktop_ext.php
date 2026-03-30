<?php
include "connection.php";

$old = "desktop computer.avif";
$new = "desktop computer.webp";

$sql = "UPDATE product SET product_image = '$new' WHERE product_image = '$old'";
if ($conn->query($sql)) {
    echo "Successfully updated " . $conn->affected_rows . " products from $old to $new.";
} else {
    echo "Error: " . $conn->error;
}
?>
