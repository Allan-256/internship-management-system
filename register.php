<?php
session_start();
include "db_connect.php";

$error = "";
$success = "";

// Handle Gmail Registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['gmail_register'])) {
    $email = mysqli_real_escape_string($conn, $_POST['gmail_email']);
    $password = mysqli_real_escape_string($conn, $_POST['gmail_password']);
    $full_name = mysqli_real_escape_string($conn, $_POST['gmail_fullname']);
    
    // Generate username from email
    $username = explode('@', $email)[0];
    
    // Check if user exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' OR username='$username'");
    if(mysqli_num_rows($check) > 0) {
        $error = "Account with this email or username already exists!";
    } else {
        $sql = "INSERT INTO users (username, password, email, full_name, role) 
                VALUES ('$username', '$password', '$email', '$full_name', 'user')";
        if(mysqli_query($conn, $sql)) {
            $success = "Account created successfully! Please login.";
            // Auto login
            $user_id = mysqli_insert_id($conn);
            $_SESSION['user_id'] = $user_id;
            $_SESSION['username'] = $username;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = 'user';
            header("Refresh: 2; url=dashboard.php");
        } else {
            $error = "Registration failed: " . mysqli_error($conn);
        }
    }
}

// Handle Regular Registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $department = mysqli_real_escape_string($conn, $_POST['department'] ?? '');
    $student_id = mysqli_real_escape_string($conn, $_POST['student_id'] ?? '');
    
    // Validate
    if($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } elseif(strlen($password) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        // Check if user exists
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Username or email already exists!";
        } else {
            $sql = "INSERT INTO users (username, password, email, full_name, phone, department, student_id, role) 
                    VALUES ('$username', '$password', '$email', '$full_name', '$phone', '$department', '$student_id', 'user')";
            if(mysqli_query($conn, $sql)) {
                $success = "Account created successfully! Redirecting to login...";
                // Auto login
                $user_id = mysqli_insert_id($conn);
                $_SESSION['user_id'] = $user_id;
                $_SESSION['username'] = $username;
                $_SESSION['full_name'] = $full_name;
                $_SESSION['email'] = $email;
                $_SESSION['role'] = 'user';
                header("Refresh: 2; url=dashboard.php");
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Internship Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { font-family: Arial, sans-serif; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px 0;
        }
        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 500px;
            margin: auto;
            width: 100%;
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
        .btn-google {
            background: #fff;
            border: 2px solid #e9ecef;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-google:hover {
            border-color: #ea4335;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .btn-google i { color: #ea4335; font-size: 20px; }
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 2px solid #e9ecef;
        }
        .divider span { padding: 0 15px; color: #6c757d; font-size: 13px; }
        .form-control { border-radius: 10px; padding: 12px; }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-card">
            <div class="text-center mb-4">
                <i class="fas fa-user-plus" style="font-size: 50px; color: #667eea;"></i>
                <h3 class="mt-2">Create Account</h3>
                <p class="text-muted">Join the Internship Management System</p>
            </div>
            
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Regular Registration -->
            <form method="POST">
                <input type="hidden" name="register" value="1">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Phone</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Department</label>
                        <input type="text" name="department" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Student ID</label>
                    <input type="text" name="student_id" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Create Account
                </button>
            </form>
            
            <!-- Divider -->
            <div class="divider">
                <span>OR</span>
            </div>
            
            <!-- Gmail Registration -->
            <form method="POST">
                <input type="hidden" name="gmail_register" value="1">
                <div class="mb-3">
                    <label class="form-label fw-bold"><i class="fab fa-google me-1" style="color: #ea4335;"></i>Gmail Address</label>
                    <input type="email" name="gmail_email" class="form-control" placeholder="your@gmail.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="gmail_fullname" class="form-control" placeholder="Your Full Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Password</label>
                    <input type="password" name="gmail_password" class="form-control" placeholder="Create a password" required>
                </div>
                <button type="submit" class="btn btn-google">
                    <i class="fab fa-google me-2"></i>Register with Gmail
                </button>
            </form>
            
            <div class="text-center mt-3">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
