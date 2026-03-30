<?php
include "connection.php";
echo "Connected to DB: " . $db_name . "<br>";

$res = $conn->query("SELECT COUNT(*) as total FROM login");
$count = $res->fetch_assoc()['total'];
echo "Total rows in 'login': " . $count . "<br>";

$resAll = $conn->query("SELECT * FROM login");
echo "<h2>Login Data:</h2><table border='1'>";
while($row = $resAll->fetch_assoc()) {
    echo "<tr><td>".htmlspecialchars($row['username'])."</td><td>".htmlspecialchars($row['password'])."</td><td>".($row['role'] ?? 'N/A')."</td></tr>";
}
echo "</table>";
?>
