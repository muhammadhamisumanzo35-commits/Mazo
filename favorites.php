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
    <title>Favorites | Manzo Tech World</title>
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
              <a class="nav-link active" href="favorites.php"><i class="bi bi-heart-fill text-danger"></i> Favorites</a>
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
            <h2 class="neon-text"><i class="bi bi-heart-fill text-danger"></i> Your Saved Items</h2>
            <p class="text-secondary">Products you've favorited for later.</p>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert glass-panel border-0 mb-4" style="background: rgba(0, 243, 255, 0.1); border-left: 4px solid var(--neon-blue) !important;">
                <span class="text-white">
                    <?php 
                        if($_GET['msg'] == 'fav_cleared') echo "Your favorites list has been cleared.";
                        else if($_GET['msg'] == 'fav_removed') echo "Item removed from favorites.";
                    ?>
                </span>
            </div>
        <?php endif; ?>

        <div class="glass-panel text-center">
            <div class="product-grid" id="inventoryGrid">
                <?php
                    if (!empty($_SESSION['favorites'])) {
                        include ("connection.php");
                        // Construct IN clause for query
                        $fav_ids = array_keys($_SESSION['favorites']);
                        $in_clause = implode(',', array_map('intval', $fav_ids));
                        
                        $sql = "select * from product where product_id IN ($in_clause)";
                        $result = $conn->query($sql);

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()){
                                $img_name = !empty($row['product_image']) ? $row['product_image'] : "";
                                $img_src = "https://via.placeholder.com/200/000000/FFFFFF/?text=IMG";
                                if (!empty($img_name)) {
                                    if (file_exists(__DIR__ . "/uploads/" . $img_name)) {
                                        $img_src = "uploads/" . rawurlencode($img_name);
                                    } elseif (file_exists(__DIR__ . "/images/" . $img_name)) {
                                        $img_src = "images/" . rawurlencode($img_name);
                                    }
                                }
                                $sold = rand(10, 5000);
                                $rating = number_format(rand(35, 50) / 10, 1);
                ?>
                <div class="product-card">
                    <div class="product-img-container" style="position: relative; background: rgba(0,0,0,0.2);">
                        <img src="<?php echo $img_src; ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; filter: blur(20px); opacity: 0.3;">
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
                        <a href="favorite_handler.php?action=toggle&product_id=<?php echo $row['product_id']; ?>" class="btn btn-outline-danger w-100" style="border-radius: 5px; color: #ff2a6d; border-color: #ff2a6d;"><i class="bi bi-heart-fill"></i> Saved</a>
                    </div>
                </div>
                <?php 
                            }
                        }
                    } else {
                ?>
                <div style="grid-column: 1 / -1; min-height: 300px;" class="d-flex flex-column align-items-center justify-content-center">
                    <i class="bi bi-heart text-secondary" style="font-size: 4rem; opacity: 0.5;"></i>
                    <p class="text-secondary mt-3">You have no saved items yet.</p>
                    <a href="first_page.php" class="btn-neon mt-2">Explore Store</a>
                </div>
                <?php } ?>
            </div>
            
            <?php if (!empty($_SESSION['favorites'])): ?>
            <div class="mt-4 text-end">
                <a href="favorite_handler.php?action=clear" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Clear All Favorites</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modals and Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="canvas_bg.js"></script>
  </body>
</html>
