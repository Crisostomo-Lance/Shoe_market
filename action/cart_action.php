<?php
session_start();
include 'config/db_connect.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ================= CART LOGIC =================

// 1. ADD TO CART
if(isset($_GET['action']) && $_GET['action'] == 'cart') {
    $pid = $_GET['id'];
    $size = isset($_GET['size']) ? $_GET['size'] : '9'; 

    $check_sql = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $pid AND size = '$size'";
    $check_result = $conn->query($check_sql);

    if($check_result->num_rows > 0) {
        $cart_item = $check_result->fetch_assoc();
        $new_qty = $cart_item['quantity'] + 1;
        $cart_id = $cart_item['id'];
        $conn->query("UPDATE cart SET quantity = $new_qty WHERE id = $cart_id");
    } else {
        $conn->query("INSERT INTO cart (user_id, product_id, size, quantity) VALUES ($user_id, $pid, '$size', 1)");
    }
    
    // REDIRECT WITH NOTIFICATION
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'cart.php';
    
    // Check if redirect URL already has parameters (like product_details.php?id=1)
    if (strpos($redirect, '?') !== false) {
        header("Location: " . $redirect . "&msg=cart_added");
    } else {
        header("Location: " . $redirect . "?msg=cart_added");
    }
    exit();
}

// 2. REMOVE FROM CART
if(isset($_GET['remove'])) {
    $cid = $_GET['remove'];
    $conn->query("DELETE FROM cart WHERE id=$cid");
    header("Location: cart.php");
    exit();
}

// ================= WISHLIST LOGIC =================

// 3. ADD TO WISHLIST
if(isset($_GET['action']) && $_GET['action'] == 'wishlist_add') {
    $pid = $_GET['id'];
    
    $check = $conn->query("SELECT id FROM wishlist WHERE user_id=$user_id AND product_id=$pid");
    if($check->num_rows == 0) {
        $conn->query("INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $pid)");
    }
    
    // REDIRECT WITH NOTIFICATION
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'wishlist.php';
    
    if (strpos($redirect, '?') !== false) {
        header("Location: " . $redirect . "&msg=wishlist_added");
    } else {
        header("Location: " . $redirect . "?msg=wishlist_added");
    }
    exit();
}

// 4. REMOVE FROM WISHLIST
if(isset($_GET['action']) && $_GET['action'] == 'wishlist_remove') {
    $wid = $_GET['id'];
    $conn->query("DELETE FROM wishlist WHERE id=$wid");
    
    // Check if we are staying on page or going back
    if(isset($_GET['redirect'])) {
         header("Location: " . $_GET['redirect']);
    } else {
         header("Location: wishlist.php");
    }
    exit();
}
?>