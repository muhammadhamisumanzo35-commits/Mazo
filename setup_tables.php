<?php
include "connection.php";

echo "<h2>Setting up Database Tables...</h2>";

// Create Product Table
$sql_product = "CREATE TABLE IF NOT EXISTS product (
    product_id INT(11) PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    units_available INT(11) NOT NULL
)";

if ($conn->query($sql_product) === TRUE) {
    echo "<p style='color: green;'>Table 'product' created successfully or already exists.</p>";
    
    // Check for image column
    $check_col = "SHOW COLUMNS FROM product LIKE 'product_image'";
    $result = $conn->query($check_col);
    if($result->num_rows == 0) {
        $alter = "ALTER TABLE product ADD COLUMN product_image VARCHAR(255)";
        if($conn->query($alter) === TRUE) {
            echo "<p style='color: green;'>Added column 'product_image' to product table.</p>";
        }
    }
} else {
    echo "<p style='color: red;'>Error creating table 'product': " . $conn->error . "</p>";
}

// Create Login Table
$sql_login = "CREATE TABLE IF NOT EXISTS login (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";

if ($conn->query($sql_login) === TRUE) {
    echo "<p style='color: green;'>Table 'login' created successfully or already exists.</p>";
    // Insert default users if not exist
    $chk_admin = "SELECT * FROM login WHERE username='admin'";
    $res_admin = $conn->query($chk_admin);
    if($res_admin->num_rows == 0) {
        $sql_insert = "INSERT INTO login (username, password, role) VALUES ('admin', 'admin123', 'admin')";
        $conn->query($sql_insert);
        echo "<p style='color: blue;'>Default user 'admin' (password: admin123) created.</p>";
    }

    $chk_mgr = "SELECT * FROM login WHERE username='manager'";
    $res_mgr = $conn->query($chk_mgr);
    if($res_mgr->num_rows == 0) {
        $sql_mgr = "INSERT INTO login (username, password, role) VALUES ('manager', 'manager123', 'manager')";
        $conn->query($sql_mgr);
        echo "<p style='color: blue;'>Default user 'manager' (password: manager123) created.</p>";
    }
} else {
    echo "<p style='color: red;'>Error creating table 'login': " . $conn->error . "</p>";
}

// Update Login Table with new columns if they don't exist
$cols = [
    "firstname VARCHAR(50)",
    "surname VARCHAR(50)",
    "dob DATE",
    "email VARCHAR(100)",
    "zipcode VARCHAR(20)",
    "role VARCHAR(20) DEFAULT 'customer'"
];

foreach($cols as $col) {
    $colName = explode(" ", $col)[0];
    
    // Check if column exists first to avoid errors
    $check_col = "SHOW COLUMNS FROM login LIKE '$colName'";
    $result = $conn->query($check_col);
    
    if($result->num_rows == 0) {
        $alter = "ALTER TABLE login ADD COLUMN $col";
        if($conn->query($alter) === TRUE) {
            echo "<p style='color: green;'>Added column '$colName' to login table.</p>";
        } else {
            echo "<p style='color: red;'>Error adding '$colName': " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>Column '$colName' already exists (Skipped).</p>";
    }
}

// Set Admin Role
$update_admin = "UPDATE login SET role='admin' WHERE username='admin'";
$conn->query($update_admin);


// Insert Sample Product Data
// Insert Expanded Sample Product Data (Starting ID 201 to avoid conflicts)
$products = [
    [201, "Quantum X1 Smartphone", 899.00, 999.00, 50, "smartphone 5G.webp"],
    [202, "Nebula Smart Watch", 199.00, 249.00, 100, ""],
    [203, "CyberOver Earphones", 149.00, 199.00, 75, ""],
    [204, "Holographic Projector", 450.00, 500.00, 20, ""],
    [205, "Nano-Drone 4K", 299.00, 350.00, 45, ""],
    [206, "Titan Gaming Laptop", 1500.00, 1700.00, 15, "high-end laptop.jfif"],
    [207, "Fusion Tablet Pro", 600.00, 700.00, 30, ""],
    [208, "Smart Home Hub", 120.00, 150.00, 80, ""],
    [209, "VR Headset Ultra", 399.00, 499.00, 25, ""],
    [210, "Wireless Charging Pad", 29.99, 40.00, 200, ""],
    [211, "4K Action Camera", 250.00, 300.00, 60, ""],
    [212, "Mechanic Keyboard RGB", 89.99, 120.00, 90, ""],
    [213, "Laser Mouse Pro", 59.99, 80.00, 120, ""],
    [214, "Smart LED Strip", 35.00, 50.00, 150, ""],
    [215, "Portable SSD 1TB", 110.00, 140.00, 70, ""],
    [216, "Noise Cancel Earbuds", 129.00, 160.00, 85, ""],
    [217, "Fitness Tracker Band", 45.00, 60.00, 110, ""],
    [218, "Robot Vacuum Cleaner", 299.00, 399.00, 40, ""],
    [219, "Smart Thermostat", 199.00, 250.00, 55, ""],
    [220, "Wi-Fi 6 Router", 150.00, 200.00, 65, ""] // Removed wrong image
];

foreach ($products as $prod) {
    // Check if product exists
    $check = "SELECT * FROM product WHERE product_id = $prod[0]";
    $res = $conn->query($check);
    
    if ($res->num_rows == 0) {
        $sql = "INSERT INTO product (product_id, product_name, base_price, total_price, units_available, product_image) 
                VALUES ('$prod[0]', '$prod[1]', '$prod[2]', '$prod[3]', '$prod[4]', '$prod[5]')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Inserted: $prod[1]</p>";
        }
    } else {
        // Update values to match script
        $sql = "UPDATE product SET 
                product_name = '$prod[1]',
                base_price = '$prod[2]',
                total_price = '$prod[3]',
                units_available = '$prod[4]',
                product_image = '$prod[5]' 
                WHERE product_id = $prod[0]";
        $conn->query($sql);
    }
}

// Create Payments Table
$sql_payments = "CREATE TABLE IF NOT EXISTS payments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('completed', 'pending', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_payments) === TRUE) {
    echo "<p style='color: green;'>Table 'payments' created successfully.</p>";
    
    // Insert Mock Data for payments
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
} else {
    echo "<p style='color: red;'>Error creating table 'payments': " . $conn->error . "</p>";
}


// Global Cleanup for "Desktop Computer" image mapping
// Removed as per request

echo "<br><a href='index.php'>Go to Login</a>";
?>
