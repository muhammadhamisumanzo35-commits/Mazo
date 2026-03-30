<?php 
    include("connection.php");
    // login.php logic integrated or redirected
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Manzo Tech World</title>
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

    <div class="login-container">
        <div class="login-card">
            <h2>ACCESS TERMINAL</h2>
            <form name="form" action="login.php" onsubmit="return isvalid()" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background: rgba(255, 255, 255, 0.05); border-color: var(--glass-border); color: var(--neon-blue);">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input type="text" class="form-control" id="user" name="user" placeholder="Enter ID" required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background: rgba(255, 255, 255, 0.05); border-color: var(--glass-border); color: var(--neon-blue);">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="password" class="form-control" id="pass" name="pass" placeholder="Enter Access Code" required>
                    </div>
                </div>

                <!-- Optional Signup Fields (Hidden by default or styled nicely if needed, based on original file) -->
                <!-- The original file had a weird mix of Signup/Login. I will prioritize Login as per the H2 but keep fields if they were intended for signup? 
                     Original had: Name, email, phone, DOB, country, Zip, Password. 
                     Structure was confusing: H1 "SignUp form", H2 "LOG IN".
                     I will clean this up to be a cleaner Login/Signup hybrid or just Login. 
                     Given "index.php" usually acts as the landing/login, and the form action is "login.php", 
                     I will focus on the Login fields (User/Pass). 
                     *Wait*, the original code had inputs for Name, Email etc in the same form submitting to login.php? 
                     Let's check login.php content. login.php only checks user/pass. 
                     So the extra fields in index.php were likely useless or for a signup feature that wasn't wired up. 
                     I will comment them out or remove them to fix the UX, but mostly streamline to Login. -->
                
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label" for="rememberMe" style="color: rgba(255,255,255,0.7);">Remember System Access</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-neon" name="submit" style="text-align: center; justify-content: center;">Authenticate</button>
                    <a href="signup.php" class="btn btn-sm" style="color: var(--neon-blue); text-decoration: none; text-align: center;">New User? Register Here</a>
                </div>
            </form>
        </div>
    </div>

    <script src="canvas_bg.js"></script>
    <script>
        function isvalid() {
            var user = document.getElementById('user').value;
            var pass = document.getElementById('pass').value;
            if (user == "" || pass == "") {
                alert("Please enter credentials.");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>
