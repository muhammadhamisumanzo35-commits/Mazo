<?php
include "connection.php";

echo "<h2>Image Diagnostic Tool</h2>";

// 1. Check Filesystem
$files = ['images/desktop computer.avif', 'images/high-end laptop.jfif', 'images/smartphone 5G.webp'];
echo "<h3>Path Checks:</h3>";
foreach ($files as $f) {
    if (file_exists($f)) {
        echo "<p style='color:green;'>Found file: $f</p>";
    } else {
        echo "<p style='color:red;'>NOT FOUND: $f (Current Dir: " . getcwd() . ")</p>";
    }
}

// 2. Check Database
echo "<h3>Database Checks:</h3>";
$sql = "SELECT product_id, product_name, product_image FROM product";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Stored Image Path</th><th>Effective Path Found?</th></tr>";
    while($row = $result->fetch_assoc()) {
        $img_name = $row['product_image'];
        $found = "None";
        if (!empty($img_name)) {
            if (file_exists("uploads/".$img_name)) $found = "uploads/";
            elseif (file_exists("images/".$img_name)) $found = "images/";
        }
        
        $color = ($found != "None") ? "green" : "red";
        echo "<tr>
                <td>{$row['product_id']}</td>
                <td>{$row['product_name']}</td>
                <td>'$img_name'</td>
                <td style='color:$color;'>$found</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No products in database.";
}
?>
