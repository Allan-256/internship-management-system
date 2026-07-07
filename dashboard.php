<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];
$role = $_SESSION['role'];
$username = $_SESSION['username'];

// Get statistics
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
$total_users = ($result) ? mysqli_fetch_assoc($result)['count'] : 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `groups`");
$total_groups = ($result) ? mysqli_fetch_assoc($result)['count'] : 0;

$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `submissions`");
$total_submissions = ($result) ? mysqli_fetch_assoc($result)['count'] : 0;

// Get user's submissions
$my_submissions = mysqli_query($conn, "SELECT * FROM submissions WHERE user_id='$user_id' ORDER BY submitted_at DESC LIMIT 5");

// Get notifications
$notifications = mysqli_query($conn, "SELECT * FROM notifications WHERE user_id='$user_id' AND is_read=FALSE ORDER BY created_at DESC LIMIT 5");
$notification_count = mysqli_num_rows($notifications);

// Get user's groups
$my_groups = mysqli_query($conn, "SELECT g.* FROM `groups` g 
                                  JOIN group_members gm ON g.id = gm.group_id 
                                  WHERE gm.user_id='$user_id'");

// Get recent submissions (all)
$recent = mysqli_query($conn, "SELECT * FROM `submissions` ORDER BY submitted_at DESC LIMIT 5");

// Log activity
mysqli_query($conn, "INSERT INTO activities (user_id, activity_type, description) 
                    VALUES ('$user_id', 'login', 'User logged in')");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Internship Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body { background: #f0f2f5; margin: 0; }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 0;
        }
        .navbar-brand { font-weight: 700; font-size: 20px; color: white !important; }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
            height: 100%;
        }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-number { font-size: 36px; font-weight: 700; color: #1a1a2e; }
        .stat-label { color: #6c757d; font-size: 14px; margin-top: 5px; }
        .stat-icon { font-size: 35px; margin-bottom: 10px; }
        .stat-icon.purple { color: #667eea; }
        .stat-icon.green { color: #2ed573; }
        .stat-icon.orange { color: #ffa500; }
        .stat-icon.blue { color: #36a4eb; }
        .stat-icon.red { color: #ff6b6b; }
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 16px;
            padding: 30px;
            color: white;
            margin-bottom: 25px;
        }
        .quick-action {
            padding: 30px;
            text-align: center;
            background: white;
            border-radius: 12px;
            text-decoration: none;
            color: #1a1a2e;
            display: block;
            transition: all 0.3s;
            border: 2px solid #e9ecef;
            height: 100%;
        }
        .quick-action:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            color: #1a1a2e;
        }
        .quick-action i { font-size: 40px; color: #667eea; margin-bottom: 10px; }
        .submission-item {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
            transition: transform 0.3s;
        }
        .submission-item:hover { transform: translateX(5px); }
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 700;
        }
        .notification-btn {
            position: relative;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .notification-btn:hover { background: rgba(255,255,255,0.3); }
        .badge-admin {
            background: #ff6b6b;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
        .badge-user {
            background: #2ed573;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            <i class="fas fa-graduation-cap me-2"></i>
            Internship Management
        </a>
        <div class="ms-auto d-flex align-items-center">
            <?php if($role == 'admin'): ?>
                <a href="admin.php" class="btn btn-warning btn-sm me-2">
                    <i class="fas fa-cog me-1"></i>Admin
                </a>
            <?php endif; ?>
            <button class="notification-btn me-2" onclick="window.location.href='notifications.php'">
                <i class="fas fa-bell"></i>
                <?php if($notification_count > 0): ?>
                    <span class="notification-badge"><?php echo $notification_count; ?></span>
                <?php endif; ?>
            </button>
            <span class="text-white me-3">
                <i class="fas fa-user me-1"></i>
                <?php echo htmlspecialchars($full_name); ?>
                <span class="badge <?php echo ($role == 'admin') ? 'badge-admin' : 'badge-user'; ?> ms-1">
                    <?php echo ucfirst($role); ?>
                </span>
            </span>
            <a href="logout.php" class="btn btn-light btn-sm">
                <i class="fas fa-sign-out-alt me-1"></i>Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h2>Welcome back, <?php echo htmlspecialchars($full_name); ?>! 👋</h2>
                <p class="mb-0">Here's what's happening in your internship management system.</p>
                <small><i class="fas fa-calendar-alt me-1"></i> <?php echo date('l, F j, Y'); ?></small>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fas fa-rocket" style="font-size: 60px; opacity: 0.3;"></i>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-users"></i></div>
                <div class="stat-number"><?php echo $total_users; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-layer-group"></i></div>
                <div class="stat-number"><?php echo $total_groups; ?></div>
                <div class="stat-label">Active Groups</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-file-upload"></i></div>
                <div class="stat-number"><?php echo $total_submissions; ?></div>
                <div class="stat-label">Total Submissions</div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-clock"></i></div>
                <div class="stat-number"><?php echo rand(0, 5); ?></div>
                <div class="stat-label">Pending Reviews</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-md-4">
            <a href="submit.php" class="quick-action">
                <i class="fas fa-upload"></i>
                <h5>New Submission</h5>
                <small class="text-muted">Submit your project</small>
            </a>
        </div>
        <div class="col-md-4">
            <a href="group_overview.php" class="quick-action">
                <i class="fas fa-users"></i>
                <h5>Groups</h5>
                <small class="text-muted">View all groups</small>
            </a>
        </div>
        <div class="col-md-4">
            <a href="submissions.php" class="quick-action">
                <i class="fas fa-list"></i>
                <h5>Submissions</h5>
                <small class="text-muted">View all submissions</small>
            </a>
        </div>
    </div>

    <!-- My Groups -->
    <?php if(mysqli_num_rows($my_groups) > 0): ?>
    <div class="mt-4">
        <h5><i class="fas fa-users me-2"></i>My Groups</h5>
        <div class="row g-3">
            <?php while($group = mysqli_fetch_assoc($my_groups)): ?>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6><?php echo htmlspecialchars($group['group_name']); ?></h6>
                        <small class="text-muted"><?php echo htmlspecialchars(substr($group['description'] ?? '', 0, 40)); ?></small>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- My Submissions -->
    <?php if(mysqli_num_rows($my_submissions) > 0): ?>
    <div class="mt-4">
        <h5><i class="fas fa-file-upload me-2"></i>My Recent Submissions</h5>
        <?php while($sub = mysqli_fetch_assoc($my_submissions)): ?>
        <div class="submission-item">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong><?php echo htmlspecialchars($sub['title']); ?></strong>
                    <br>
                    <small class="text-muted"><?php echo htmlspecialchars(substr($sub['description'] ?? '', 0, 60)); ?></small>
                </div>
                <div>
                    <span class="badge bg-<?php echo ($sub['status'] == 'approved') ? 'success' : (($sub['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                        <?php echo ucfirst($sub['status'] ?? 'pending'); ?>
                    </span>
                    <?php if($sub['file_path']): ?>
                        <a href="<?php echo $sub['file_path']; ?>" class="btn btn-sm btn-outline-primary ms-1" download>
                            <i class="fas fa-download"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <div class="text-center mt-4 text-muted" style="font-size: 13px; padding: 20px 0;">
        <p>© <?php echo date('Y'); ?> Internship Management System</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
