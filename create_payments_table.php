<?php
include "connection.php";

echo "<h2>Setting up Payments Table...</h2>";

$sql = "CREATE TABLE IF NOT EXISTS payments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('completed', 'pending', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "<p style='color: green;'>Table 'payments' created successfully.</p>";
    
    // Insert Mock Data
    $mock_payments = [
        [1, 150.00, 'Credit Card', 'completed'],
        [2, 299.99, 'PayPal', 'completed'],
        [3, 45.50, 'Bank Transfer', 'pending'],
        [4, 899.00, 'Credit Card', 'completed'],
        [5, 120.00, 'Crypto', 'failed']
    ];

    foreach ($mock_payments as $p) {
        $check = "SELECT * FROM payments WHERE user_id = {$p[0]} AND amount = {$p[1]}";
        if ($conn->query($check)->num_rows == 0) {
            $insert = "INSERT INTO payments (user_id, amount, payment_method, status) VALUES ('{$p[0]}', '{$p[1]}', '{$p[2]}', '{$p[3]}')";
            $conn->query($insert);
        }
    }
    echo "<p style='color: blue;'>Mock payment data inserted.</p>";
} else {
    echo "<p style='color: red;'>Error creating table: " . $conn->error . "</p>";
}

echo "<br><a href='first_page.php'>Back to Dashboard</a>";
?>
