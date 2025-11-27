
<?php
session_start();
include 'config/db_connect.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);

    // Check if user already reviewed this product
    $check = $conn->query("SELECT id FROM reviews WHERE user_id=$user_id AND product_id=$product_id");
    
    if($check->num_rows > 0) {
        // Option: Update existing review
        $sql = "UPDATE reviews SET rating='$rating', comment='$comment', created_at=NOW() WHERE user_id=$user_id AND product_id=$product_id";
    } else {
        // Insert new review
        $sql = "INSERT INTO reviews (user_id, product_id, rating, comment) VALUES ($user_id, $product_id, '$rating', '$comment')";
    }

    if($conn->query($sql)) {
        header("Location: my_reviews.php?msg=review_saved");
    } else {
        header("Location: my_reviews.php?msg=error");
    }
}
?>