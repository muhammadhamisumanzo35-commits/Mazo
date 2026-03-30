<?php 
    include("connection.php");
    
    $msg = "";
    if (isset($_POST['submit'])) {
        $username = $_POST['user'];
        $password = $_POST['pass'];
        $cpassword = $_POST['cpass'];
        
        $fname = $_POST['fname'];
        $sname = $_POST['sname'];
        $dob = $_POST['dob'];
        $email = $_POST['email'];
        $zip = $_POST['zip'];

        if($password != $cpassword){
            $msg = "<div class='alert alert-danger'>Passwords do not match!</div>";
        } else {
            // Check if user exists
            $check = "SELECT * FROM login WHERE username = '$username'";
            $res = $conn->query($check);
            if($res->num_rows > 0){
                $msg = "<div class='alert alert-warning'>Username already taken!</div>";
            } else {
                // Insert new user with all details
                $role = 'customer';
                $sql = "INSERT INTO login (username, password, firstname, surname, dob, email, zipcode, role) 
                        VALUES ('$username', '$password', '$fname', '$sname', '$dob', '$email', '$zip', '$role')";
                
                if($conn->query($sql) === TRUE){
                    echo '<script>alert("Registration Successful!"); window.location.href = "index.php";</script>';
                } else {
                    $msg = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
                }
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign Up | Manzo Tech World</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom Theme -->
    <link rel="stylesheet" href="style_v2.css">
</head>
<body>
    <!-- Background -->
    <canvas id="bg-canvas"></canvas>

    <div class="login-container" style="padding-top: 50px; padding-bottom: 50px;">
        <div class="login-card" style="max-width: 600px;">
            <h2>NEW PERSONNEL REGISTRATION</h2>
            <?php echo $msg; ?>
            <form name="form" action="" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" name="fname" placeholder="First Name" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Surname</label>
                        <input type="text" class="form-control" name="sname" placeholder="Surname" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" class="form-control" name="dob" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Postal / Zip Code</label>
                        <input type="text" class="form-control" name="zip" placeholder="Zip Code" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" class="form-control" name="email" placeholder="name@example.com" required>
                </div>

                <hr style="border-color: var(--neon-blue); opacity: 0.3;">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background: rgba(255, 255, 255, 0.05); border-color: var(--glass-border); color: var(--neon-blue);">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input type="text" class="form-control" name="user" placeholder="Choose a Username" required>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255, 255, 255, 0.05); border-color: var(--glass-border); color: var(--neon-blue);">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" class="form-control" name="pass" placeholder="Create Password" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background: rgba(255, 255, 255, 0.05); border-color: var(--glass-border); color: var(--neon-blue);">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" class="form-control" name="cpass" placeholder="Confirm Password" required>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-neon" name="submit" style="text-align: center; justify-content: center;">Register Access</button>
                    
                    <div class="text-center my-3" style="position: relative;">
                        <hr style="border-color: var(--neon-blue); opacity: 0.3;">
                        <span style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #050510; padding: 0 10px; color: #888; font-size: 0.8em;">OR SIGN UP WITH</span>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-light w-100" style="border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-google"></i>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-light w-100" style="border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-apple"></i>
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-light w-100" style="border-color: rgba(255,255,255,0.2);">
                                <i class="bi bi-twitter-x"></i>
                            </button>
                        </div>
                    </div>

                    <a href="index.php" class="btn btn-sm mt-3" style="color: var(--neon-blue); text-decoration: none; text-align: center;">Already have an account? Login</a>
                </div>
            </form>
        </div>
    </div>

    <script src="canvas_bg.js"></script>
</body>
</html>
