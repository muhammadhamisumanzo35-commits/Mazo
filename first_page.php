<?php 
session_start(); 
include "cart_handler.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom Futuristic Theme -->
    <link rel="stylesheet" href="style_v2.css">

    <title>Manzo Tech World | The Future</title>
  </head>
  <body>
    <!-- Interactive Background -->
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
            <!-- Admin/Manager Only Links -->
            <?php if(isset($_SESSION['role'])): ?>
            <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'manager'): ?>
            <li class="nav-item">
              <a class="nav-link" href="admin_dashboard.php" style="color: var(--neon-blue); font-weight: bold;">
                <i class="bi bi-cpu"></i> <?php echo ($_SESSION['role'] == 'admin') ? 'Admin Dashboard' : 'Manager Panel'; ?>
              </a>
            </li>
            <?php endif; ?>
            
            <?php if($_SESSION['role'] == 'admin'): ?>

            <li class="nav-item">
                <a class="btn-neon" href="payment_dashboard.php?status=pending"><i class="bi bi-hourglass-split"></i> Pending</a>
            </li>
            <li class="nav-item">
                <a class="btn-neon" href="db_status.php" style="border-color: #ff9d00; color: #ff9d00;"><i class="bi bi-database"></i> DB Status</a>
            </li>
            <?php endif; ?>
            <?php endif; ?>

            <!-- Customer Only Links -->
            <?php if(!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'manager')): ?>
            <li class="nav-item">
              <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#cartModal">
                <i class="bi bi-cart3"></i> Cart 
                <span class="badge bg-primary rounded-pill"><?php echo getCartCount(); ?></span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="my_orders.php"><i class="bi bi-bag-check"></i> My Orders</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="favorites.php"><i class="bi bi-heart"></i> Favorites</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="coupons.php"><i class="bi bi-ticket-perforated"></i> Coupons</a>
            </li>
            <?php endif; ?>

            <!-- Settings/Help -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-gear"></i> Settings
              </a>
              <ul class="dropdown-menu dropdown-menu-dark glass-panel" aria-labelledby="navbarDropdown" style="padding: 10px;">
                <li><a class="dropdown-item" href="#"><i class="bi bi-question-circle"></i> Help Centers</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear"></i> App Settings</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-shield-lock"></i> Privacy Policy</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-file-text"></i> Terms of Use</a></li>
                <li><hr class="dropdown-divider" style="border-color: var(--neon-blue);"></li>
                <li><a class="dropdown-item" href="index.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <div class="container" style="margin-top: 100px;">
        <!-- Success/Error Notifications -->
        <?php if(isset($_GET['msg'])): ?>
            <div class="alert glass-panel border-0 mb-4 animate__animated animate__fadeInDown" style="background: rgba(0, 243, 255, 0.1); border-left: 4px solid var(--neon-blue) !important;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-info me-3" style="font-size: 1.5rem;"></i>
                    <span class="text-white">
                        <?php 
                            if($_GET['msg'] == 'added') echo "Item added to your cart successfully!";
                            if($_GET['msg'] == 'removed') echo "Item removed from your cart.";
                            if($_GET['msg'] == 'cleared') echo "Your cart has been cleared.";
                            if($_GET['msg'] == 'payment_success') echo "Payment completed! Your order is being processed.";
                        ?>
                    </span>
                </div>
            </div>
        <?php endif; ?>
        <div class="row align-items-center mb-4">
            <div class="col-lg-12 text-center">
                <h1 class="display-3 fw-bold">MANZO TECH <br> <span style="font-size: 0.5em; letter-spacing: 5px; color: var(--primary-blue);">WORLD</span></h1>
            </div>
        </div>

        <!-- Search Section (Moved to Top) -->
        <div class="row mb-4">
            <div class="col-md-8 offset-md-2">
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-search"></i> SEARCH</span>
                    <input type="text" id="searchInput" class="form-control" placeholder="Search products by name..." onkeyup="searchTable()">
                </div>
            </div>
        </div>

        <!-- Dashboard Grid -->
        <div class="row g-4">
            <!-- Main Inventory Table -->
            <div class="col-12">
                <div class="glass-panel text-center">
                    
                    <?php if($_SESSION['role'] !== 'manager'): ?>
                    <!-- Flash Deals Banner (AliExpress Style) -->
                    <div class="hero-banner text-start">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="flash-badge">⚡ FLASH DEALS</span>
                                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">Super Value Deals</h1>
                                <p class="mb-3">Up to 70% off on Tech & Gadgets</p>
                                <div class="d-flex gap-3 align-items-center">
                                    <div style="background: rgba(0,0,0,0.5); padding: 5px 10px; border-radius: 5px;">
                                        <span style="color: var(--neon-blue); font-weight: bold;">02</span> <span style="font-size:0.8rem">H</span>
                                    </div> : 
                                    <div style="background: rgba(0,0,0,0.5); padding: 5px 10px; border-radius: 5px;">
                                        <span style="color: var(--neon-blue); font-weight: bold;">45</span> <span style="font-size:0.8rem">M</span>
                                    </div> : 
                                    <div style="background: rgba(0,0,0,0.5); padding: 5px 10px; border-radius: 5px;">
                                        <span style="color: #ff2a6d; font-weight: bold;">12</span> <span style="font-size:0.8rem">S</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-center d-none d-md-block">
                                <i class="bi bi-lightning-charge-fill" style="font-size: 4rem; color: #ff2a6d; filter: drop-shadow(0 0 10px #ff2a6d);"></i>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="row mb-3">
                        <div class="col-12">
                            <h3 class="m-0" style="color: var(--primary-blue);">Current Inventory</h3>
                        </div>
                    </div>
                    
                    <?php if(isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'manager')): ?>
                        <!-- ADMIN VIEW: DATA TABLE -->
                        <div class="table-responsive">
                            <table class="table custom-table" id="inventoryTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Units</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        include ("connection.php");
                                        $sql = "select * from product";
                                        $result = $conn->query($sql);
                                        while($row=$result->fetch_assoc()){
                                    ?>
                                            <tr>
                                                <td>#<?php echo $row['product_id']; ?></td>
                                                <td style="position: relative; width: 80px; height: 80px; overflow: hidden; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                                                    <?php 
                                                    $img_name = !empty($row['product_image']) ? $row['product_image'] : "";
                                                    $img_src = "https://via.placeholder.com/100/000000/FFFFFF/?text=IMG";
                                                    
                                                    if (!empty($img_name)) {
                                                        if (file_exists(__DIR__ . "/uploads/" . $img_name)) {
                                                            $img_src = "uploads/" . rawurlencode($img_name);
                                                        } elseif (file_exists(__DIR__ . "/images/" . $img_name)) {
                                                            $img_src = "images/" . rawurlencode($img_name);
                                                        }
                                                    }
                                                    ?>
                                                    <!-- Background Blur to fill gaps -->
                                                    <img src="<?php echo $img_src; ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(10px); opacity: 0.4;">
                                                    <!-- Main Image -->
                                                    <img src="<?php echo $img_src; ?>" alt="Item" style="position: relative; width: 100%; height: 100%; object-fit: contain; filter: drop-shadow(0 2px 5px rgba(0,0,0,0.5));">
                                                </td>
                                                <td style='font-weight: bold; color: #fff;'><?php echo $row['product_name']; ?></td>
                                                <td>$<?php echo $row['base_price']; ?></td>
                                                <td><span class='badge bg-info text-dark'><?php echo $row['units_available']; ?></span></td>
                                                <td>
                                                    <a class='btn-neon' href='edit.php?product_id=<?php echo $row['product_id']; ?>'>Edit</a>
                                                    <a class='btn-neon btn-neon-danger' href='delete.php?product_id=<?php echo $row['product_id']; ?>'>Delete</a>
                                                </td>
                                            </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <!-- CUSTOMER VIEW: PRODUCT GRID (AliExpress Style) -->
                        <div class="product-grid" id="inventoryGrid">
                            <?php
                                include ("connection.php");
                                $sql = "select * from product";
                                $result = $conn->query($sql);
                                while($row=$result->fetch_assoc()){
                                    $img_name = !empty($row['product_image']) ? $row['product_image'] : "";
                                    $img_src = "https://via.placeholder.com/200/000000/FFFFFF/?text=IMG";
                                    
                                    if (!empty($img_name)) {
                                        if (file_exists(__DIR__ . "/uploads/" . $img_name)) {
                                            $img_src = "uploads/" . rawurlencode($img_name);
                                        } elseif (file_exists(__DIR__ . "/images/" . $img_name)) {
                                            $img_src = "images/" . rawurlencode($img_name);
                                        }
                                    }
                                    // Mock Data for aesthetics
                                    $sold = rand(10, 5000);
                                    $rating = number_format(rand(35, 50) / 10, 1);
                            ?>
                            <div class="product-card">
                                <div class="product-img-container" style="position: relative; background: rgba(0,0,0,0.2);">
                                    <!-- Background Blur to fill gaps -->
                                    <img src="<?php echo $img_src; ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(20px); opacity: 0.3;">
                                    <!-- Main Image (No cropping) -->
                                    <img src="<?php echo $img_src; ?>" alt="<?php echo $row['product_name']; ?>" style="position: relative; z-index: 1; max-width: 95%; max-height: 95%; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));">
                                </div>
                                <div class="product-title"><?php echo $row['product_name']; ?></div>
                                <div class="product-meta">
                                    <span class="rating-stars">★ <?php echo $rating; ?></span>
                                    <span><?php echo $sold; ?> sold</span>
                                </div>
                                <div class="product-price">$<?php echo $row['base_price']; ?></div>
                                <div style="margin-top: auto; padding-top: 10px;">
                                    <a href="cart_handler.php?action=add&product_id=<?php echo $row['product_id']; ?>&product_name=<?php echo urlencode($row['product_name']); ?>&product_price=<?php echo $row['base_price']; ?>" class="btn-neon w-100 mb-2" style="display: block;">Add to Cart</a>
                                    <?php 
                                        $fav_icon = (isset($_SESSION['favorites'][$row['product_id']])) ? "bi-heart-fill" : "bi-heart";
                                        $fav_text = (isset($_SESSION['favorites'][$row['product_id']])) ? "Saved" : "Favorite";
                                    ?>
                                    <a href="favorite_handler.php?action=toggle&product_id=<?php echo $row['product_id']; ?>" class="btn btn-outline-danger w-100" style="border-radius: 5px; color: #ff2a6d; border-color: #ff2a6d;"><i class="bi <?php echo $fav_icon; ?>"></i> <?php echo $fav_text; ?></a>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    <?php endif; ?>
                    
                    <div id="noResults" style="display:none; text-align:center; padding: 20px; color: #888;">No matching items found.</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cart Modal -->
    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content glass-panel" style="border: 1px solid var(--neon-blue);">
          <div class="modal-header border-0">
            <h5 class="modal-title neon-text" id="cartModalLabel"><i class="bi bi-cart3"></i> Your Shopping Cart</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?php if(empty($_SESSION['cart'])): ?>
                <div class="text-center py-5">
                    <i class="bi bi-cart-x display-1 text-secondary opacity-50"></i>
                    <p class="mt-3 text-secondary">Your cart is currently empty.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr class="text-secondary small uppercase">
                                <th>Product</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($_SESSION['cart'] as $id => $item): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo $item['name']; ?></div>
                                    <div class="small text-secondary">ID: #<?php echo $id; ?></div>
                                </td>
                                <td class="text-center">$<?php echo number_format($item['price'], 2); ?></td>
                                <td class="text-center"><?php echo $item['quantity']; ?></td>
                                <td class="text-end fw-bold text-info">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                <td class="text-center">
                                    <a href="cart_handler.php?action=remove&pid=<?php echo $id; ?>" class="btn btn-sm btn-outline-danger border-0">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="border-0">
                                <td colspan="3" class="text-end fw-bold">Grand Total:</td>
                                <td class="text-end fw-bold text-success" style="font-size: 1.2rem;">
                                    $<?php echo number_format(getCartTotal(), 2); ?>
                                </td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
          </div>
          <div class="modal-footer border-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Continue Shopping</button>
            <?php if(!empty($_SESSION['cart'])): ?>
                <a href="cart_handler.php?action=clear" class="btn btn-outline-danger">Clear Cart</a>
                <a href="checkout.php" class="btn-neon">Checkout Now</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <footer>
        <p>&copy; 2024 Manzo Tech World | Designed by Manzo Tech World</p>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Search Script -->
    <script>
        function searchTable() {
            var input, filter, table, tr, grid, cards, i, txtValue;
            input = document.getElementById("searchInput");
            filter = input.value.toUpperCase();
            
            var hasVisible = false;
            var hasVisibleGrid = false;
            
            // Check if we are in Table Mode (Admin)
            table = document.getElementById("inventoryTable");
            if (table) {
                tr = table.getElementsByTagName("tr");
                for (i = 1; i < tr.length; i++) {
                    // Search in Product Name (column index 2)
                    var td = tr[i].getElementsByTagName("td")[2];
                    if (td) {
                        txtValue = td.textContent || td.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            tr[i].style.display = "";
                            hasVisible = true;
                        } else {
                            tr[i].style.display = "none";
                        }
                    }
                }
            }
            
            // Customer Grid Mode!
            grid = document.getElementById("inventoryGrid");
            if (grid) {
                cards = grid.getElementsByClassName("product-card");
                for (i=0; i < cards.length; i++) {
                    var title = cards[i].querySelector(".product-title");
                    if (title) {
                        txtValue = title.textContent || title.innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            cards[i].style.display = "";
                            hasVisibleGrid = true;
                        } else {
                            cards[i].style.display = "none";
                        }
                    }
                }
            }
            
            // Show no results message
            document.getElementById("noResults").style.display = (!hasVisible && !hasVisibleGrid && filter !== "") ? "block" : "none";
        }
    </script>
    <!-- Background Animation -->
    <script>
        // Inline script to init the canvas properly if external fails or for strict loading
        const canvas = document.getElementById('bg-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        const particleCount = 80;
        let connectionDistance = 150;
        let mouse = { x: null, y: null };

        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.x;
            mouse.y = e.y;
        });
        window.addEventListener('mouseout', () => {
            mouse.x = null;
            mouse.y = null;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.vx = (Math.random() - 0.5) * 0.5;
                this.vy = (Math.random() - 0.5) * 0.5;
                this.size = Math.random() * 2 + 1;
                this.color = Math.random() > 0.5 ? '#00f3ff' : '#bc13fe';
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;
                if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
                if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
                
                if (mouse.x != null) {
                    let dx = mouse.x - this.x;
                    let dy = mouse.y - this.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < 200) {
                        const forceDirectionX = dx / distance;
                        const forceDirectionY = dy / distance;
                        const force = (200 - distance) / 200;
                        this.x -= forceDirectionX * force * 1.5;
                        this.y -= forceDirectionY * force * 1.5;
                    }
                }
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = this.color;
                ctx.fill();
            }
        }
        
        function init() {
            particles = [];
            for (let i = 0; i < particleCount; i++) particles.push(new Particle());
        }
        
        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let a = 0; a < particles.length; a++) {
                for (let b = a; b < particles.length; b++) {
                    let dx = particles[a].x - particles[b].x;
                    let dy = particles[a].y - particles[b].y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < connectionDistance) {
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(100, 200, 255, ${0.2 * (1 - distance/connectionDistance)})`;
                        ctx.lineWidth = 1;
                        ctx.moveTo(particles[a].x, particles[a].y);
                        ctx.lineTo(particles[b].x, particles[b].y);
                        ctx.stroke();
                    }
                }
            }
            particles.forEach(p => { p.update(); p.draw(); });
            requestAnimationFrame(animate);
        }
        init();
        animate();
    </script>
  </body>
</html>
