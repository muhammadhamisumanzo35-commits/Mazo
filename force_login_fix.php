<?php
include "connection.php";

echo "Repairing Login Table...<br>";

// Add role column if it doesn't exist
$conn->query("ALTER TABLE login ADD COLUMN IF NOT EXISTS role VARCHAR(20) DEFAULT 'customer'");

// Clear existing to avoid duplicates/confusion
$conn->query("DELETE FROM login WHERE username IN ('admin', 'manager')");

// Insert clean accounts
$sql1 = "INSERT INTO login (username, password, role) VALUES ('admin', 'admin123', 'admin')";
$sql2 = "INSERT INTO login (username, password, role) VALUES ('manager', 'manager123', 'manager')";

if($conn->query($sql1) && $conn->query($sql2)) {
    echo "✅ SUCCESS: 'admin' and 'manager' accounts inserted.<br>";
} else {
    echo "❌ ERROR: " . $conn->error . "<br>";
}

echo "<br><a href='index.php'>Go to Login</a>";
?>
