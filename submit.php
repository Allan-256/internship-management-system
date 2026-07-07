<?php
session_start();
include "db_connect.php";

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$error = "";
$success = "";
$user_id = $_SESSION['user_id'];

// Get groups for dropdown
$groups = mysqli_query($conn, "SELECT * FROM `groups`");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $group_id = intval($_POST['group_id']);
    
    // Handle file upload
    $file_path = '';
    $file_name = '';
    $file_size = '';
    
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $allowed = ['pdf', 'doc', 'docx', 'zip', 'txt'];
        $filename = $_FILES['file']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $filesize = $_FILES['file']['size'];
        
        if(in_array(strtolower($filetype), $allowed)) {
            if($filesize <= 5000000) { // 5MB max
                $upload_dir = 'uploads/';
                if(!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                $new_filename = time() . '_' . $filename;
                $file_path = $upload_dir . $new_filename;
                $file_name = $filename;
                $file_size = number_format($filesize / 1024, 2) . ' KB';
                
                if(move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
                    // File uploaded successfully
                } else {
                    $error = "Failed to upload file!";
                }
            } else {
                $error = "File too large! Maximum 5MB allowed.";
            }
        } else {
            $error = "File type not allowed! Allowed: PDF, DOC, DOCX, ZIP, TXT";
        }
    }
    
    if(empty($error)) {
        $sql = "INSERT INTO submissions (user_id, group_id, title, description, file_path, file_name, file_size, status) 
                VALUES ('$user_id', '$group_id', '$title', '$description', '$file_path', '$file_name', '$file_size', 'pending')";
        
        if(mysqli_query($conn, $sql)) {
            // Log activity
            mysqli_query($conn, "INSERT INTO activities (user_id, activity_type, description) 
                                VALUES ('$user_id', 'submission', 'Submitted: $title')");
            $success = "Submission created successfully!";
        } else {
            $error = "Failed to create submission: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit - Internship Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body { background: #f0f2f5; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .submit-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 600px;
            margin: auto;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
        }
        .form-control { border-radius: 10px; padding: 12px; }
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
    <div class="submit-card">
        <h4><i class="fas fa-upload me-2"></i>New Submission</h4>
        <hr>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Project/Assignment Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Group</label>
                <select name="group_id" class="form-control" required>
                    <option value="">Select Group...</option>
                    <?php while($group = mysqli_fetch_assoc($groups)): ?>
                    <option value="<?php echo $group['id']; ?>"><?php echo htmlspecialchars($group['group_name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Upload File</label>
                <input type="file" name="file" class="form-control">
                <small class="text-muted">Allowed: PDF, DOC, DOCX, ZIP, TXT (Max 5MB)</small>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-upload me-2"></i>Submit
            </button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
