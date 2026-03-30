<?php
include "connection.php";

$img = "desktop computer.webp";
$ids = [102, 220];

foreach ($ids as $id) {
    $sql = "UPDATE product SET product_image = '$img' WHERE product_id = $id";
    $conn->query($sql);
    echo "ID $id updated to $img. Affected: " . $conn->affected_rows . "<br>";
}
?>
