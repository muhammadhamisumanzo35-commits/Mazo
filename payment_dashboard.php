<?php
session_start();
include "connection.php";

// Security: Only admins and managers can access
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'manager')) {
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'];
$is_admin = ($role === 'admin');

// 📊 Fetch Payment Statistics
$total_revenue_res = $conn->query("SELECT SUM(amount) as total FROM payments WHERE status = 'completed'");
$total_revenue = $total_revenue_res->fetch_assoc()['total'] ?? 0;

$pending_payments_res = $conn->query("SELECT COUNT(*) as total FROM payments WHERE status = 'pending'");
$pending_payments = $pending_payments_res->fetch_assoc()['total'];

// Fetch Payments List
$filter_status = $_GET['status'] ?? '';
if ($filter_status === 'pending') {
    $payments_list = $conn->query("SELECT p.*, l.username FROM payments p LEFT JOIN login l ON p.user_id = l.id WHERE p.status = 'pending' ORDER BY p.created_at DESC");
} else {
    $payments_list = $conn->query("SELECT p.*, l.username FROM payments p LEFT JOIN login l ON p.user_id = l.id ORDER BY p.created_at DESC");
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Dashboard | Manzo Tech World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style_v2.css">
</head>
<body class="bg-canvas">
    <canvas id="bg-canvas"></canvas>

    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand glow-text" href="admin_dashboard.php">
            Payment Operations
        </a>
        <div class="ms-auto d-flex align-items-center">
            <a href="first_page.php" class="btn-neon btn-sm me-3"><i class="bi bi-shop"></i> View Store</a>
            <a href="index.php" class="btn-neon btn-neon-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
      </div>
    </nav>

    <div class="container" style="margin-top: 100px; padding-bottom: 50px;">
        <h2 class="neon-text mb-4">Financial Overview</h2>
        
        <!-- Stat Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-currency-dollar display-6 text-success mb-2"></i>
                    <h5 class="text-secondary">Total Revenue</h5>
                    <h3 class="text-success">$<?php echo number_format($total_revenue, 2); ?></h3>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-hourglass-split display-6 text-warning mb-2"></i>
                    <h5 class="text-secondary">Pending Payments</h5>
                    <h3 class="text-warning"><?php echo $pending_payments; ?></h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12">
                <div class="glass-panel p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="m-0 text-primary"><i class="bi bi-credit-card"></i> 
                            <?php echo ($filter_status === 'pending') ? 'Pending Transactions' : 'Payment Transaction History'; ?>
                        </h4>
                        <?php if($filter_status === 'pending'): ?>
                        <a href="payment_dashboard.php" class="btn btn-sm btn-outline-info">View All</a>
                        <?php endif; ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Amount</th>
                                    <th>Method</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($payments_list && $payments_list->num_rows > 0): ?>
                                    <?php while($payment = $payments_list->fetch_assoc()): ?>
                                    <tr>
                                        <td>#<?php echo $payment['id']; ?></td>
                                        <td><?php echo $payment['username'] ?: 'Guest'; ?></td>
                                        <td class="fw-bold text-info">$<?php echo number_format($payment['amount'], 2); ?></td>
                                        <td><?php echo $payment['payment_method']; ?></td>
                                        <td>
                                            <span class="badge <?php 
                                                echo $payment['status'] == 'completed' ? 'bg-success' : 
                                                    ($payment['status'] == 'pending' ? 'bg-warning text-dark' : 'bg-danger'); ?>">
                                                <?php echo strtoupper($payment['status']); ?>
                                            </span>
                                        </td>
                                        <td class="small opacity-75"><?php echo $payment['created_at']; ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-4">No payment records found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="canvas_bg.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
