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

// 📊 Fetch Statistics
// Total Products
$total_products_res = $conn->query("SELECT COUNT(*) as total FROM product");
$total_products = $total_products_res->fetch_assoc()['total'];

// Out of Stock
$out_of_stock_res = $conn->query("SELECT COUNT(*) as total FROM product WHERE units_available <= 0");
$out_of_stock = $out_of_stock_res->fetch_assoc()['total'];

// Total Inventory Value
$total_value_res = $conn->query("SELECT SUM(base_price * units_available) as total FROM product");
$total_value = $total_value_res->fetch_assoc()['total'];

// Total Users
$total_users_res = $conn->query("SELECT COUNT(*) as total FROM login");
$total_users = $total_users_res->fetch_assoc()['total'];

// Fetch Users List
$users_list = $conn->query("SELECT id, username, email, role FROM login ORDER BY id DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Manzo Tech World</title>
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
            <?php echo $is_admin ? 'Admin Control Panel' : 'Manager Operations'; ?>
        </a>
        <div class="ms-auto d-flex align-items-center">
            <a href="first_page.php" class="btn-neon btn-sm me-3"><i class="bi bi-shop"></i> View Store</a>
            <a href="index.php" class="btn-neon btn-neon-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
      </div>
    </nav>

    <div class="container" style="margin-top: 100px; padding-bottom: 50px;">
        <h2 class="neon-text mb-4">Dashboard Overview</h2>
        
        <!-- Stat Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-box-seam display-6 text-primary mb-2"></i>
                    <h5 class="text-secondary">Total Products</h5>
                    <h3 class="neon-text"><?php echo $total_products; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-exclamation-triangle display-6 text-danger mb-2"></i>
                    <h5 class="text-secondary">Out of Stock</h5>
                    <h3 class="text-danger"><?php echo $out_of_stock; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-currency-dollar display-6 text-success mb-2"></i>
                    <h5 class="text-secondary">Inventory Value</h5>
                    <h3 class="text-success">$<?php echo number_format($total_value, 2); ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="glass-panel text-center p-4">
                    <i class="bi bi-people display-6 text-info mb-2"></i>
                    <h5 class="text-secondary">Registered Users</h5>
                    <h3 class="text-info"><?php echo $total_users; ?></h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- User Management (Admin Only) -->
            <?php if ($is_admin): ?>
            <div class="col-lg-8">
                <div class="glass-panel p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="m-0 text-primary"><i class="bi bi-people"></i> User Management</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-dark table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($user = $users_list->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $user['id']; ?></td>
                                    <td><?php echo $user['username']; ?></td>
                                    <td><?php echo $user['email'] ?: 'N/A'; ?></td>
                                    <td>
                                        <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-primary'; ?>">
                                            <?php echo strtoupper($user['role']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="col-lg-8">
                <div class="glass-panel p-5 h-100 d-flex flex-column align-items-center justify-content-center text-center">
                    <i class="bi bi-shield-lock display-1 text-secondary mb-4"></i>
                    <h3 class="text-secondary">Operations Mode</h3>
                    <p class="text-secondary opacity-75">You are logged in as a Manager. Database monitoring and system resets are restricted to Administrators.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Quick Actions -->
            <div class="col-lg-4">
                <div class="glass-panel p-4 h-100">
                    <h4 class="text-secondary mb-4"><i class="bi bi-lightning-charge"></i> Quick Actions</h4>
                    <div class="d-grid gap-3">
                        <a href="create.php" class="btn-neon text-start"><i class="bi bi-plus-circle me-2"></i> Add New Product</a>
                        <a href="payment_dashboard.php" class="btn-neon text-start" style="border-color: #ff2a6d; color: #ff2a6d;"><i class="bi bi-wallet2 me-2"></i> Manage Payments</a>
                        <?php if ($is_admin): ?>
                            <a href="db_status.php" class="btn-neon text-start" style="border-color: #ff9d00; color: #ff9d00;"><i class="bi bi-database me-2"></i> DB Process Monitor</a>
                            <a href="setup_tables.php" class="btn-neon text-start" onclick="return confirm('Reset/Sync database tables?')"><i class="bi bi-arrow-repeat me-2"></i> Sync/Reset DB</a>
                        <?php endif; ?>
                        <a href="#" class="btn-neon text-start opacity-50"><i class="bi bi-file-earmark-arrow-down me-2"></i> Export Data (CSV)</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="canvas_bg.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
