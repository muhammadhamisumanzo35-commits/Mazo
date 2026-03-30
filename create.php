<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $product_id = intval($_POST['product_id']);
    $total_price = floatval($_POST['total_price']);
    $base_price = floatval($_POST['base_price']);
    $units_available = intval($_POST['units_available']);
    $product_name = $_POST['product_name'];
    
    // Image Upload Logic
    $product_image = "";
    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){
        $target_dir = "uploads/";
        if(!file_exists($target_dir)){
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
        $new_filename = "prod_" . $product_id . "." . $file_extension;
        $target_file = $target_dir . $new_filename;
        
        if(move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)){
            $product_image = $new_filename;
        }
    }

    $q = "INSERT INTO `product`(`product_id`, `total_price`, `base_price`,`units_available`,`product_name`, `product_image`) VALUES ('$product_id', '$total_price', '$base_price', '$units_available', '$product_name', '$product_image')";
    
    $query = mysqli_query($conn, $q);

    if (!$query) {
        die("Error: " . mysqli_error($conn));
    }else{
        header("location: first_page.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product | Manzo Tech World</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Theme -->
    <link rel="stylesheet" href="style_v2.css">
</head>
<body>
    <!-- Background -->
    <canvas id="bg-canvas"></canvas>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
      <div class="container-fluid">
        <a class="navbar-brand glow-text" href="first_page.php">Manzo Tech World</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="first_page.php">Dashboard</a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="create.php">Add Item</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container" style="margin-top: 100px;">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="glass-panel">
                    <h2 class="text-center mb-4" style="color: var(--neon-blue);">ADD NEW MATERIAL</h2>
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Product ID</label>
                            <input type="text" name="product_id" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Product Image</label>
                            <input type="file" name="product_image" class="form-control" accept="image/*">
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Base Price</label>
                                <input type="text" name="base_price" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Total Price</label>
                                <input type="text" name="total_price" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Units Available</label>
                                <input type="text" name="units_available" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a class="btn-neon btn-neon-danger" href="first_page.php">Cancel</a>
                            <button class="btn-neon" type="submit" name="submit">Add to Inventory</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="canvas_bg.js"></script>
</body>
</html>
