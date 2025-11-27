<?php
// login.php
include 'config/db_connect.php';
session_start();

// If already logged in, go to home
if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = "";
$success = "";

// --- HANDLE REGISTRATION ---
if(isset($_POST['register'])) {
    $name = $conn->real_escape_string($_POST['reg_name']);
    $email = $conn->real_escape_string($_POST['reg_email']);
    $pass = $_POST['reg_pass'];
    
    // Check if email exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0) {
        $error = "Email already registered!";
    } else {
        // Hash Password for security
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_pass')";
        if($conn->query($sql)) {
            // Auto Login after Reg
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_name'] = $name;
            header("Location: index.php"); // Redirect to home
            exit();
        } else {
            $error = "Registration failed: " . $conn->error;
        }
    }
}

// --- HANDLE LOGIN ---
if(isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['login_email']);
    $pass = $_POST['login_pass'];
    
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        // Verify Password
        if(password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Invalid Password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register - Shoe Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .auth-card { max-width: 450px; margin: 80px auto; border-radius: 0; border: none; }
        .nav-tabs .nav-link { color: #000; font-weight: 600; }
        .nav-tabs .nav-link.active { border-bottom: 2px solid #000; }
    </style>
</head>
<body>

<div class="container">
    <div class="card auth-card shadow-lg p-4">
        <h3 class="text-center mb-4 fw-bold">WELCOME</h3>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <ul class="nav nav-tabs nav-fill mb-4" id="authTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button">Login</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button">Register</button>
            </li>
        </ul>

        <div class="tab-content" id="authTabContent">
            
            <div class="tab-pane fade show active" id="login">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Email Address</label>
                        <input type="email" name="login_email" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Password</label>
                        <input type="password" name="login_pass" class="form-control rounded-0" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-dark w-100 rounded-0 py-2">LOGIN</button>
                </form>
            </div>

            <div class="tab-pane fade" id="register">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Full Name</label>
                        <input type="text" name="reg_name" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Email Address</label>
                        <input type="email" name="reg_email" class="form-control rounded-0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small">Password</label>
                        <input type="password" name="reg_pass" class="form-control rounded-0" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-dark w-100 rounded-0 py-2">CREATE ACCOUNT</button>
                </form>
            </div>

        </div>
    </div>
    
    <div class="text-center">
        <a href="index.php" class="text-decoration-none text-muted">Back to Store</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>