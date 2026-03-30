<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include "connection.php";

$mapping = [
    "Quantum X1 Smartphone" => "smartphone 5G.webp",
    "Titan Gaming Laptop" => "high-end laptop.jfif",
    "Wi-Fi 6 Router" => "desktop computer.avif",
    "Smartphone 5G" => "smartphone 5G.webp",
    "High-End Laptop" => "high-end laptop.jfif",
    "Desktop Computer" => "desktop computer.avif"
];

foreach ($mapping as $name => $img) {
    $stmt = $conn->prepare("UPDATE product SET product_image = ? WHERE product_name = ?");
    $stmt->bind_param("ss", $img, $name);
    $stmt->execute();
    echo "Updated $name: " . $stmt->affected_rows . " rows<br>";
}

echo "Done.";
?>
