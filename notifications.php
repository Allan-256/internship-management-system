<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Mark all as read
if(isset($_GET['mark_read'])) {
    mysqli_query($conn, "UPDATE notifications SET is_read=TRUE WHERE user_id='$user_id'");
    header("Location: notifications.php");
    exit();
}

// Get notifications
$notifications = mysqli_query($conn, "SELECT * FROM notifications WHERE user_id='$user_id' ORDER BY created_at DESC");
$unread_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM notifications WHERE user_id='$user_id' AND is_read=FALSE");
$unread = mysqli_fetch_assoc($unread_count)['count'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background: #f0f2f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .notification-item {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
            transition: transform 0.3s;
        }
        .notification-item:hover { transform: translateX(5px); }
        .notification-item.unread { background: #f8f9ff; border-left-color: #ff6b6b; }
        .notification-item .time { font-size: 12px; color: #6c757d; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-graduation-cap me-2"></i>Internship Management</a>
        <div class="ms-auto">
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="fas fa-bell me-2"></i>Notifications <?php if($unread > 0): ?><span class="badge bg-danger"><?php echo $unread; ?> unread</span><?php endif; ?></h4>
        <?php if($unread > 0): ?>
            <a href="notifications.php?mark_read=1" class="btn btn-primary btn-sm">Mark All as Read</a>
        <?php endif; ?>
    </div>
    
    <?php if(mysqli_num_rows($notifications) > 0): ?>
        <?php while($notif = mysqli_fetch_assoc($notifications)): ?>
        <div class="notification-item <?php echo $notif['is_read'] ? '' : 'unread'; ?>">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong><?php echo htmlspecialchars($notif['title']); ?></strong>
                    <p class="mb-0"><?php echo htmlspecialchars($notif['message']); ?></p>
                </div>
                <div>
                    <span class="time"><?php echo date('M d, Y H:i', strtotime($notif['created_at'])); ?></span>
                    <?php if(!$notif['is_read']): ?>
                        <span class="badge bg-primary ms-2">New</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-bell" style="font-size: 60px; color: #dee2e6;"></i>
            <h4 class="mt-3">No Notifications</h4>
            <p class="text-muted">You're all caught up!</p>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
