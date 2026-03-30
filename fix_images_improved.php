<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "connection.php";

$mapping = [
    "Quantum" => "smartphone 5G.webp",
    "Titan" => "high-end laptop.jfif",
    "Wi-Fi 6" => "desktop computer.avif",
    "Smartphone 5G" => "smartphone 5G.webp",
    "High-End Laptop" => "high-end laptop.jfif",
    "Desktop Computer" => "desktop computer.avif"
];

foreach ($mapping as $search => $img) {
    $sql = "UPDATE product SET product_image = '$img' WHERE product_name LIKE '%$search%'";
    $conn->query($sql);
    echo "Searched '$search', updated " . $conn->affected_rows . " rows.<br>";
}

echo "Done.";
?>
