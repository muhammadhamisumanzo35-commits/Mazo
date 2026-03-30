<?php
include "connection.php";

$updates = [
    "High-End Laptop" => "high-end laptop.jfif",
    "Desktop Computer" => "desktop computer.avif",
    "Smartphone 5G" => "smartphone 5G.webp",
    "Quantum X1 Smartphone" => "smartphone 5G.webp", // Mapping to the 5G image
    "Titan Gaming Laptop" => "high-end laptop.jfif" // Mapping to the laptop image
];

foreach ($updates as $name => $file) {
    $sql = "UPDATE product SET product_image = '$file' WHERE product_name LIKE '%$name%'";
    if ($conn->query($sql)) {
        echo "Updated $name with $file\n";
    } else {
        echo "Error updating $name: " . $conn->error . "\n";
    }
}
?>
