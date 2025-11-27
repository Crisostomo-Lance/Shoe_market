<?php
// profile_action.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db_connect.php';

// Security: Kick out if not logged in
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- 1. HANDLE PERSONAL INFO UPDATE ---
if(isset($_POST['update_personal'])) {
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $bday = $_POST['birthdate'];
    
    // Use prepared statement
    if(empty($bday)) {
        $stmt = $conn->prepare("UPDATE users SET name=?, birthdate=NULL, gender=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $gender, $user_id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, birthdate=?, gender=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $bday, $gender, $user_id);
    }
    
    if($stmt->execute()) {
        $_SESSION['user_name'] = $name; // Update session name immediately
        $stmt->close();
        header("Location: profile.php?msg=updated&type=success");
    } else {
        $stmt->close();
        header("Location: profile.php?msg=error&type=danger");
    }
    exit();
}

// --- 2. HANDLE PASSWORD UPDATE ---
if(isset($_POST['update_security'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Fetch current password using prepared statement
    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_check = $result->fetch_assoc();
    $stmt->close();

    if(password_verify($old_pass, $user_check['password'])) {
        if($new_pass === $confirm_pass) {
            $new_hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $stmt->bind_param("si", $new_hashed, $user_id);
            $stmt->execute();
            $stmt->close();
            
            header("Location: profile.php?msg=pass_changed&type=success");
        } else {
            header("Location: profile.php?msg=pass_mismatch&type=danger");
        }
    } else {
        header("Location: profile.php?msg=pass_wrong&type=danger");
    }
    exit();
}

// --- 3. HANDLE ADDRESS UPDATE ---
if(isset($_POST['update_address'])) {
    $addr = trim($_POST['address']);
    $city = trim($_POST['city']);
    $zip = trim($_POST['zip']);
    
    $stmt = $conn->prepare("UPDATE users SET address=?, city=?, zip=? WHERE id=?");
    $stmt->bind_param("sssi", $addr, $city, $zip, $user_id);
    
    if($stmt->execute()) {
        $stmt->close();
        header("Location: profile.php?msg=addr_updated&type=success");
    } else {
        $stmt->close();
        header("Location: profile.php?msg=error&type=danger");
    }
    exit();
}

// --- 4. HANDLE ACCOUNT DELETION ---
if(isset($_POST['delete_account'])) {
    // Start transaction for data integrity
    $conn->begin_transaction();
    
    try {
        // 1. Delete cart items
        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // 2. Delete wishlist items
        $stmt = $conn->prepare("DELETE FROM wishlist WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // 3. Delete order items (linked to orders)
        $stmt = $conn->prepare("DELETE FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE user_id=?)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // 4. Delete orders
        $stmt = $conn->prepare("DELETE FROM orders WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // 5. Delete user account
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        // Commit transaction
        $conn->commit();
        
        // Destroy session and redirect
        session_destroy();
        header("Location: login.php?msg=deleted");
        exit();
        
    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();
        header("Location: profile.php?msg=delete_error&type=danger");
        exit();
    }
}

// If no action was taken, redirect back
header("Location: profile.php");
exit();
?>