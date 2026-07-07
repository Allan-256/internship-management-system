<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
$result = mysqli_query($conn, "SELECT * FROM `groups` ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Groups - Internship Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body { background: #f0f2f5; margin: 0; }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 0;
        }
        .group-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
        }
        .group-card:hover { transform: translateY(-5px); }
        .group-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: rgba(102,126,234,0.15);
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-graduation-cap me-2"></i>Internship Management</a>
        <div class="ms-auto">
            <span class="text-white me-3"><?php echo htmlspecialchars($full_name); ?></span>
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h2><i class="fas fa-users me-2"></i>Groups</h2>
    <div class="row g-4 mt-2">
        <?php if($result && mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 col-sm-6">
                <div class="group-card">
                    <div class="group-icon"><i class="fas fa-users"></i></div>
                    <h5><?php echo htmlspecialchars($row['group_name']); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars($row['description'] ?? 'No description'); ?></p>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>
                        Created: <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                    </small>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-users" style="font-size: 60px; color: #dee2e6;"></i>
                <h4 class="mt-3">No Groups Yet</h4>
                <p class="text-muted">Groups will appear here once created.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
