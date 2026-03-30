<?php 
session_start(); 
include "cart_handler.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style_v2.css">
    <title>Coupons | Manzo Tech World</title>
    <style>
        .coupon-card {
            background: rgba(0, 0, 0, 0.4);
            border: 2px dashed var(--neon-purple);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .coupon-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(188, 19, 254, 0.3);
            border-color: var(--neon-blue);
        }
        .coupon-code {
            font-size: 2rem;
            font-weight: 900;
            color: var(--neon-blue);
            letter-spacing: 5px;
            text-shadow: 0 0 10px var(--neon-blue);
            margin: 15px 0;
            background: rgba(0, 243, 255, 0.1);
            padding: 10px;
            border-radius: 8px;
            display: inline-block;
        }
        .coupon-badge {
            position: absolute;
            top: 15px;
            right: -35px;
            background: var(--neon-purple);
            color: white;
            padding: 5px 40px;
            transform: rotate(45deg);
            font-weight: bold;
            font-size: 0.8rem;
            box-shadow: 0 0 10px var(--neon-purple);
        }
        .coupon-badge.blue {
            background: var(--neon-blue);
            box-shadow: 0 0 10px var(--neon-blue);
        }
        .copy-btn {
            background: transparent;
            border: 1px solid var(--neon-purple);
            color: var(--neon-purple);
            padding: 5px 15px;
            border-radius: 20px;
            transition: 0.3s;
        }
        .copy-btn:hover {
            background: var(--neon-purple);
            color: white;
            box-shadow: 0 0 15px var(--neon-purple);
        }
    </style>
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
              <a class="nav-link" href="my_orders.php"><i class="bi bi-bag-check"></i> My Orders</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="favorites.php"><i class="bi bi-heart"></i> Favorites</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="coupons.php" style="color: var(--neon-purple);"><i class="bi bi-ticket-perforated-fill"></i> Coupons</a>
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
    <div class="container" style="margin-top: 100px; padding-bottom: 50px;">
        <div class="row mb-5 text-center">
            <h2 class="neon-text" style="color: var(--neon-purple); text-shadow: 0 0 10px var(--neon-purple);"><i class="bi bi-ticket-detailed-fill"></i> Available Coupons</h2>
            <p class="text-secondary">Claim these exclusive promo codes to save big during checkout!</p>
        </div>

        <div class="row g-4">
            <!-- Coupon 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-panel coupon-card h-100 p-4">
                    <div class="coupon-badge">NEW</div>
                    <h4 class="text-white mt-2">Welcome Discount</h4>
                    <p class="text-secondary small">Get 10% off your entire first order.</p>
                    <div class="coupon-code" id="code1">MANZO10</div>
                    <div class="mb-3">
                        <small class="text-info d-block mb-2"><i class="bi bi-clock"></i> Expires: Dec 31, 2026</small>
                        <button class="copy-btn" onclick="copyCode('code1')"><i class="bi bi-clipboard"></i> Copy Code</button>
                    </div>
                </div>
            </div>

            <!-- Coupon 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-panel coupon-card h-100 p-4" style="border-color: var(--neon-blue);">
                    <div class="coupon-badge blue">HOT</div>
                    <h4 class="text-white mt-2">Free Shipping</h4>
                    <p class="text-secondary small">Enjoy free shipping on all orders over $500.</p>
                    <div class="coupon-code" id="code2" style="color: #ff2a6d; text-shadow: 0 0 10px #ff2a6d; border-color: #ff2a6d;">FREESHIP</div>
                    <div class="mb-3">
                        <small class="text-info d-block mb-2"><i class="bi bi-clock"></i> Expires: Ongoing</small>
                        <button class="copy-btn" style="border-color: #ff2a6d; color: #ff2a6d;" onmouseover="this.style.background='#ff2a6d';this.style.color='white'" onmouseout="this.style.background='transparent';this.style.color='#ff2a6d'" onclick="copyCode('code2')"><i class="bi bi-clipboard"></i> Copy Code</button>
                    </div>
                </div>
            </div>

            <!-- Coupon 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="glass-panel coupon-card h-100 p-4">
                    <h4 class="text-white mt-2">Mega Tech Sale</h4>
                    <p class="text-secondary small">Take $50 off when you spend $1000 or more.</p>
                    <div class="coupon-code" id="code3">TECH50</div>
                    <div class="mb-3">
                        <small class="text-info d-block mb-2"><i class="bi bi-clock"></i> Expires: Early Access</small>
                        <button class="copy-btn" onclick="copyCode('code3')"><i class="bi bi-clipboard"></i> Copy Code</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-5">
            <div class="col-12 text-center text-secondary small">
                <p><strong>Note:</strong> Promo codes must be applied manually at checkout (Support coming soon). Only one promo code can be used per transaction.</p>
                <a class="btn-neon mt-3" href="first_page.php">Browse Store</a>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="canvas_bg.js"></script>
    <script>
        function copyCode(elementId) {
            var code = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(code).then(function() {
                alert("Coupon code '" + code + "' copied to clipboard!");
            }, function(err) {
                console.error('Async: Could not copy text: ', err);
            });
        }
    </script>
  </body>
</html>
