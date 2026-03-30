<?php
include "cart_handler.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security: Only logged in customers (or guests if allowed)
if (empty($_SESSION['cart'])) {
    header("Location: first_page.php");
    exit();
}

$total = getCartTotal();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Manzo Tech World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style_v2.css">
</head>
<body class="bg-canvas">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand glow-text" href="first_page.php">Manzo Tech World</a>
        <div class="ms-auto d-flex align-items-center">
            <a href="first_page.php" class="btn-neon btn-sm me-3"><i class="bi bi-shop"></i> Continue Shopping</a>
        </div>
      </div>
    </nav>

    <div class="container" style="margin-top: 100px; max-width: 800px; padding-bottom: 50px;">
        <div class="glass-panel p-5">
            <h2 class="neon-text mb-4"><i class="bi bi-shield-check"></i> Order Review</h2>
            
            <div class="table-responsive mb-4">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr class="text-secondary small uppercase">
                            <th>Product</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($_SESSION['cart'] as $id => $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end text-info">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="border-0">
                            <td colspan="2" class="text-end fw-bold pt-4" style="font-size: 1.2rem;">Total Amount:</td>
                            <td class="text-end fw-bold text-success pt-4" style="font-size: 1.5rem;">
                                $<?php echo number_format($total, 2); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-secondary">Payment Method</label>
                    <select class="form-select bg-dark text-white border-secondary" id="payment_method">
                        <option value="Credit Card">Credit Card</option>
                        <option value="PayPal">PayPal</option>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Crypto">Crypto</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="first_page.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Store</a>
                <form action="process_payment.php" method="POST">
                    <input type="hidden" name="amount" value="<?php echo $total; ?>">
                    <input type="hidden" name="method" id="hidden_method" value="Credit Card">
                    <button type="submit" class="btn-neon px-5 py-2">Confirm Payment</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('payment_method').addEventListener('change', function() {
            document.getElementById('hidden_method').value = this.value;
        });
    </script>
    <script src="canvas_bg.js"></script>
</body>
</html>
