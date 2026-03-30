<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize favorites if not exists
if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

// Handle Add/Remove Toggle Logic
if (isset($_GET['action']) && $_GET['action'] == 'toggle' && isset($_GET['product_id'])) {
    $pid = $_GET['product_id'];
    
    if (isset($_SESSION['favorites'][$pid])) {
        // Remove from favorites
        unset($_SESSION['favorites'][$pid]);
        $msg = "fav_removed";
    } else {
        // Add to favorites
        $_SESSION['favorites'][$pid] = true;
        $msg = "fav_added";
    }
    
    // Redirect back to referring page (or first_page.php if unknown)
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'first_page.php';
    if (strpos($redirect, '?') !== false) {
        $parts = explode('?', $redirect);
        $redirect = $parts[0] . "?msg=" . $msg;
    } else {
        $redirect = $redirect . "?msg=" . $msg;
    }
    header("Location: " . $redirect);
    exit();
}

// Clear Favorites
if (isset($_GET['action']) && $_GET['action'] == 'clear') {
    $_SESSION['favorites'] = [];
    header("Location: favorites.php?msg=fav_cleared");
    exit();
}
?>
