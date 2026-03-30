<?php
session_start();
include "connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['cart'])) {
    $user_id = $_SESSION['id'] ?? 0; // Default to 0 for guests if not logged in correctly
    $amount = $_POST['amount'];
    $method = $_POST['method'];
    $status = 'completed';

    // Insert into payments table
    $stmt = $conn->prepare("INSERT INTO payments (user_id, amount, payment_method, status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $user_id, $amount, $method, $status);

    if ($stmt->execute()) {
        // Clear cart
        $_SESSION['cart'] = [];
        header("Location: first_page.php?msg=payment_success");
    } else {
        header("Location: checkout.php?err=failed");
    }
    $stmt->close();
} else {
    header("Location: first_page.php");
}
$conn->close();
?>
