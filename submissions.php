<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
$result = mysqli_query($conn, "SELECT * FROM `submissions` ORDER BY submitted_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submissions - Internship Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body { background: #f0f2f5; margin: 0; }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 0;
        }
        .submission-item {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            transition: transform 0.3s;
        }
        .submission-item:hover { transform: translateX(5px); }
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
    <h2><i class="fas fa-file-upload me-2"></i>Submissions</h2>
    <div class="mt-3">
        <?php if($result && mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="submission-item">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-1"><?php echo htmlspecialchars($row['title']); ?></h5>
                        <p class="text-muted mb-0"><?php echo htmlspecialchars($row['description'] ?? ''); ?></p>
                    </div>
                    <div class="col-md-3">
                        <span class="badge bg-<?php echo ($row['status'] == 'approved') ? 'success' : (($row['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                            <?php echo ucfirst($row['status'] ?? 'pending'); ?>
                        </span>
                    </div>
                    <div class="col-md-3 text-end">
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>
                            <?php echo date('M d, Y H:i', strtotime($row['submitted_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-file-upload" style="font-size: 60px; color: #dee2e6;"></i>
                <h4 class="mt-3">No Submissions Yet</h4>
                <p class="text-muted">Submissions will appear here once created.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
