<?php 
session_start(); 
include "cart_handler.php";
include "connection.php";

$user_id = $_SESSION['id'] ?? 0; // Default or guest ID
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style_v2.css">
    <title>My Orders | Manzo Tech World</title>
  </head>
  <body>
    <canvas id="bg-canvas"></canvas>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand glow-text" href="index.php">Manzo Tech World</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item">
              <a class="nav-link" href="first_page.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="my_orders.php"><i class="bi bi-bag-check-fill text-info"></i> My Orders</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="favorites.php"><i class="bi bi-heart"></i> Favorites</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="coupons.php"><i class="bi bi-ticket-perforated"></i> Coupons</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#cartModal">
                <i class="bi bi-cart3"></i> Cart 
                <span class="badge bg-primary rounded-pill"><?php echo getCartCount(); ?></span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <div class="container" style="margin-top: 100px;">
        <div class="row mb-4 text-center">
            <h2 class="neon-text"><i class="bi bi-bag-check-fill text-info"></i> Order History</h2>
            <p class="text-secondary">View your previous purchases and payment statuses.</p>
        </div>

        <div class="glass-panel text-center">
            <div class="table-responsive mt-3">
                <table class="table custom-table" id="ordersTable">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date & Time</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "SELECT * FROM payments WHERE user_id = ? ORDER BY created_at DESC";
                            $stmt = $conn->prepare($sql);
                            if ($stmt) {
                                $stmt->bind_param("i", $user_id);
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while($row = $result->fetch_assoc()){
                                        $badgeClass = 'bg-warning text-dark';
                                        if($row['status'] == 'completed') $badgeClass = 'bg-success';
                                        if($row['status'] == 'failed') $badgeClass = 'bg-danger';
                        ?>
                                <tr>
                                    <td class="fw-bold">#ORD-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo date('M d, Y h:i A', strtotime($row['created_at'])); ?></td>
                                    <td class="fw-bold text-info">$<?php echo number_format($row['amount'], 2); ?></td>
                                    <td>
                                        <i class="bi <?php 
                                            echo ($row['payment_method']=='Credit Card')?'bi-credit-card-2-front':
                                                 (($row['payment_method']=='PayPal')?'bi-paypal':
                                                 (($row['payment_method']=='Crypto')?'bi-currency-bitcoin':'bi-bank'));
                                        ?>"></i> 
                                        <?php echo $row['payment_method']; ?>
                                    </td>
                                    <td><span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                </tr>
                        <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='py-5 text-secondary'>No orders found. Your history is empty.</td></tr>";
                                }
                                $stmt->close();
                            } else {
                                echo "<tr><td colspan='5' class='py-5 text-danger'>Order system is not initialized. Please checkout first.</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            
            <?php if ($result && $result->num_rows == 0): ?>
            <div class="mt-4">
                <a href="first_page.php" class="btn-neon">Continue Shopping</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="canvas_bg.js"></script>
  </body>
</html>
