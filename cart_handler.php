<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add Item Logic
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['product_id'])) {
    $pid = $_GET['product_id'];
    $pname = $_GET['product_name'] ?? 'Unknown Item';
    $pprice = $_GET['product_price'] ?? 0;
    
    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['quantity']++;
    } else {
        $_SESSION['cart'][$pid] = [
            'name' => $pname,
            'price' => $pprice,
            'quantity' => 1
        ];
    }
    header("Location: first_page.php?msg=added");
    exit();
}

// Remove Item Logic
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['pid'])) {
    $pid = $_GET['pid'];
    if (isset($_SESSION['cart'][$pid])) {
        unset($_SESSION['cart'][$pid]);
    }
    header("Location: first_page.php?msg=removed");
    exit();
}

// Clear Cart
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['cart'] = [];
    header("Location: first_page.php?msg=cleared");
    exit();
}

// Get Cart Count
function getCartCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $count += $item['quantity'];
        }
    }
    return $count;
}

// Get Cart Total
function getCartTotal() {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total += ($item['price'] * $item['quantity']);
        }
    }
    return $total;
}
?>
