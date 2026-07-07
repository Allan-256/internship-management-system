<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$full_name = $_SESSION['full_name'];

// Handle actions
if(isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if($action == 'delete_user' && $id > 0) {
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
        header("Location: admin.php?tab=users");
        exit();
    }
    if($action == 'approve_submission' && $id > 0) {
        mysqli_query($conn, "UPDATE submissions SET status='approved' WHERE id=$id");
        header("Location: admin.php?tab=submissions");
        exit();
    }
    if($action == 'reject_submission' && $id > 0) {
        mysqli_query($conn, "UPDATE submissions SET status='rejected' WHERE id=$id");
        header("Location: admin.php?tab=submissions");
        exit();
    }
    if($action == 'delete_group' && $id > 0) {
        mysqli_query($conn, "DELETE FROM `groups` WHERE id=$id");
        header("Location: admin.php?tab=groups");
        exit();
    }
}

// Get data for each tab
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
$groups = mysqli_query($conn, "SELECT * FROM `groups` ORDER BY created_at DESC");
$submissions = mysqli_query($conn, "SELECT * FROM submissions ORDER BY submitted_at DESC");
$activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY created_at DESC LIMIT 20");

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'dashboard';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Internship Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body { background: #f0f2f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .sidebar {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .sidebar .nav-link {
            color: #333;
            padding: 10px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover { background: #f0f2f5; }
        .sidebar .nav-link.active { background: #667eea; color: white; }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
        }
        .stat-number { font-size: 28px; font-weight: 700; color: #1a1a2e; }
        .stat-label { color: #6c757d; font-size: 13px; }
        .stat-icon { font-size: 30px; margin-bottom: 5px; }
        .table-actions { display: flex; gap: 5px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-graduation-cap me-2"></i>Admin Panel</a>
        <div class="ms-auto">
            <span class="text-white me-3"><?php echo htmlspecialchars($full_name); ?></span>
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="sidebar">
                <h6 class="mb-3"><i class="fas fa-cog me-2"></i>Admin Menu</h6>
                <a href="admin.php?tab=dashboard" class="nav-link <?php echo $tab == 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-th-large me-2"></i>Dashboard
                </a>
                <a href="admin.php?tab=users" class="nav-link <?php echo $tab == 'users' ? 'active' : ''; ?>">
                    <i class="fas fa-users me-2"></i>Users
                </a>
                <a href="admin.php?tab=groups" class="nav-link <?php echo $tab == 'groups' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group me-2"></i>Groups
                </a>
                <a href="admin.php?tab=submissions" class="nav-link <?php echo $tab == 'submissions' ? 'active' : ''; ?>">
                    <i class="fas fa-file-upload me-2"></i>Submissions
                </a>
                <a href="admin.php?tab=activities" class="nav-link <?php echo $tab == 'activities' ? 'active' : ''; ?>">
                    <i class="fas fa-clock me-2"></i>Activities
                </a>
            </div>
        </div>
        
        <!-- Content -->
        <div class="col-md-9">
            <?php if($tab == 'dashboard'): ?>
                <h4>Admin Dashboard</h4>
                <div class="row g-3 mt-2">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="color: #667eea;"><i class="fas fa-users"></i></div>
                            <div class="stat-number"><?php echo mysqli_num_rows($users); ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="color: #2ed573;"><i class="fas fa-layer-group"></i></div>
                            <div class="stat-number"><?php echo mysqli_num_rows($groups); ?></div>
                            <div class="stat-label">Total Groups</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="color: #ffa500;"><i class="fas fa-file-upload"></i></div>
                            <div class="stat-number"><?php echo mysqli_num_rows($submissions); ?></div>
                            <div class="stat-label">Submissions</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon" style="color: #36a4eb;"><i class="fas fa-clock"></i></div>
                            <div class="stat-number"><?php echo mysqli_num_rows($activities); ?></div>
                            <div class="stat-label">Activities</div>
                        </div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">Recent Activities</div>
                    <div class="card-body">
                        <?php while($act = mysqli_fetch_assoc($activities)): ?>
                        <div class="border-bottom py-2">
                            <small class="text-muted"><?php echo date('M d, Y H:i', strtotime($act['created_at'])); ?></small>
                            <p class="mb-0"><?php echo htmlspecialchars($act['description']); ?></p>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if($tab == 'users'): ?>
                <h4>Manage Users</h4>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($user = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><span class="badge bg-primary"><?php echo $user['role']; ?></span></td>
                                <td><span class="badge bg-success"><?php echo $user['status'] ?? 'active'; ?></span></td>
                                <td>
                                    <a href="admin.php?action=delete_user&id=<?php echo $user['id']; ?>&tab=users" 
                                       class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <?php if($tab == 'groups'): ?>
                <h4>Manage Groups</h4>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Group Name</th>
                                <th>Description</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($group = mysqli_fetch_assoc($groups)): ?>
                            <tr>
                                <td><?php echo $group['id']; ?></td>
                                <td><?php echo htmlspecialchars($group['group_name']); ?></td>
                                <td><?php echo htmlspecialchars(substr($group['description'] ?? '', 0, 50)); ?></td>
                                <td><?php echo date('M d, Y', strtotime($group['created_at'])); ?></td>
                                <td>
                                    <a href="admin.php?action=delete_group&id=<?php echo $group['id']; ?>&tab=groups" 
                                       class="btn btn-danger btn-sm" onclick="return confirm('Delete this group?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <?php if($tab == 'submissions'): ?>
                <h4>Manage Submissions</h4>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($sub = mysqli_fetch_assoc($submissions)): ?>
                            <tr>
                                <td><?php echo $sub['id']; ?></td>
                                <td><?php echo htmlspecialchars($sub['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($sub['description'] ?? '', 0, 50)); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo ($sub['status'] == 'approved') ? 'success' : (($sub['status'] == 'rejected') ? 'danger' : 'warning'); ?>">
                                        <?php echo ucfirst($sub['status'] ?? 'pending'); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($sub['submitted_at'])); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="admin.php?action=approve_submission&id=<?php echo $sub['id']; ?>&tab=submissions" 
                                           class="btn btn-success">Approve</a>
                                        <a href="admin.php?action=reject_submission&id=<?php echo $sub['id']; ?>&tab=submissions" 
                                           class="btn btn-danger">Reject</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            
            <?php if($tab == 'activities'): ?>
                <h4>Activity Log</h4>
                <div class="mt-3">
                    <?php 
                    $all_activities = mysqli_query($conn, "SELECT * FROM activities ORDER BY created_at DESC LIMIT 50");
                    while($act = mysqli_fetch_assoc($all_activities)): 
                    ?>
                    <div class="border-bottom py-2">
                        <small class="text-muted"><?php echo date('M d, Y H:i:s', strtotime($act['created_at'])); ?></small>
                        <p class="mb-0"><strong><?php echo ucfirst($act['activity_type']); ?>:</strong> <?php echo htmlspecialchars($act['description']); ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
