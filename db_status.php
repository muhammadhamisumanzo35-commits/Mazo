<?php
session_start();
include "connection.php";

// Developer Access: Show a notice if not logged in as admin, but don't block
$is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

if (!$is_admin) {
    header("Location: first_page.php");
    exit();
}

$sql = "SELECT * FROM information_schema.processlist";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DB Process Monitor - Manzo Tech World</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style_v2.css">
</head>
<body class="bg-canvas">
    <canvas id="bg-canvas"></canvas>
    
    <div class="container mt-5">
        <div class="glass-panel p-4">
            <h2 class="neon-text mb-4">Active Database Connections</h2>
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Host</th>
                            <th>DB</th>
                            <th>Command</th>
                            <th>Time</th>
                            <th>State</th>
                            <th>Info</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['ID']; ?></td>
                            <td><?php echo $row['USER']; ?></td>
                            <td><?php echo $row['HOST']; ?></td>
                            <td><?php echo $row['DB']; ?></td>
                            <td><?php echo $row['COMMAND']; ?></td>
                            <td><?php echo $row['TIME']; ?>s</td>
                            <td><?php echo $row['STATE']; ?></td>
                            <td class="small"><?php echo $row['INFO']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <a href="first_page.php" class="btn-neon">Back to Dashboard</a>
            </div>
        </div>
    </div>

    <script src="canvas_bg.js"></script>
</body>
</html>
