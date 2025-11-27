<?php
// 1. Start Session & Connect DB (BEFORE HTML)
session_start();
include 'config/db_connect.php';

// 2. Security Check
if(!isset($_SESSION['user_id'])) {
    header("Location: account/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ====================================================
//  DATABASE MANIPULATION: HANDLE CANCEL ORDER
//  (Must be before include 'header.php')
// ====================================================
if(isset($_POST['cancel_order'])) {
    $order_id = $_POST['order_id'];
    
    // Verify ownership and status
    $check_sql = "SELECT status FROM orders WHERE id = $order_id AND user_id = $user_id";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows > 0) {
        $row = $check_result->fetch_assoc();
        
        if($row['status'] == 'Processing') {
            // Update Status
            $update_sql = "UPDATE orders SET status = 'Cancelled' WHERE id = $order_id";
            
            if($conn->query($update_sql)) {
                // Redirect (This works now because no HTML has been sent yet)
                header("Location: my_orders.php?msg=order_cancelled");
                exit();
            }
        } else {
            header("Location: my_orders.php?msg=cannot_cancel");
            exit();
        }
    }
}
// ====================================================

// 3. NOW Include Header (This outputs HTML)
include 'header.php';

// 4. Fetch Orders (Newest First)
$order_sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
$orders = $conn->query($order_sql);
?>

<div class="container my-5">

    <h2 class="mb-4 fw-bold">My Orders</h2>

    <div class="row">
        <div class="col-md-9">
            
            <?php if($orders->num_rows > 0): ?>
                <?php while($order = $orders->fetch_assoc()): 
                    $order_id = $order['id'];
                    
                    // --- STATUS COLOR LOGIC ---
                    $status = isset($order['status']) ? $order['status'] : 'Processing';
                    
                    $badge_class = 'bg-warning text-dark'; // Default Yellow
                    
                    if($status == 'Delivered') { 
                        $badge_class = 'bg-success'; // Green
                    } elseif ($status == 'Cancelled') { 
                        $badge_class = 'bg-danger';  // Red
                    } elseif ($status == 'Shipped') { 
                        $badge_class = 'bg-primary'; // Blue
                    }
                    
                    $items_sql = "SELECT * FROM order_items WHERE order_id = $order_id";
                    $items = $conn->query($items_sql);
                ?>
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span class="fw-bold me-2">Order #<?php echo $order['order_ref']; ?></span>
                                <span class="badge <?php echo $badge_class; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </div>
                            <div class="col-md-6 text-md-end text-muted small">
                                <i class="bi bi-calendar"></i> <?php echo date("F j, Y, g:i a", strtotime($order['order_date'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <?php while($item = $items->fetch_assoc()): ?>
                        <div class="d-flex align-items-center mb-3">
                            <img src="<?php echo $item['product_image']; ?>" class="rounded" width="60" height="60" style="object-fit: cover;">
                            <div class="ms-3 flex-grow-1">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">
                                    <?php echo $item['product_brand']; ?>
                                </small>
                                <h6 class="mb-0 fw-bold"><?php echo $item['product_name']; ?></h6>
                                <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                            </div>
                            <div class="fw-bold">
                                $<?php echo number_format($item['product_price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    
                    <div class="card-footer bg-light py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-2 mb-md-0">
                                <div class="small text-muted">Payment: <strong><?php echo $order['payment_method']; ?></strong></div>
                                <div class="fw-bold fs-5">
                                    Total: <span class="text-success">$<?php echo number_format($order['total_amount'], 2); ?></span>
                                </div>
                            </div>

                            <div class="col-md-6 text-md-end">
                                <?php if($status == 'Processing'): ?>
                                    
                                    <form action="my_orders.php" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <button type="submit" name="cancel_order" class="btn btn-outline-danger btn-sm rounded-0">
                                            Cancel Order
                                        </button>
                                    </form>

                                <?php elseif($status == 'Cancelled'): ?>
                                    <span class="text-muted small fst-italic">Order Cancelled</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php endwhile; ?>

            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-3"><i class="bi bi-bag-x display-1 text-muted"></i></div>
                    <h4>No orders yet</h4>
                    <a href="index.php" class="btn btn-dark mt-3 px-4">Start Shopping</a>
                </div>
            <?php endif; ?>

        </div>
        
        <div class="col-md-3 d-none d-md-block">
            <div class="list-group shadow-sm">
                <a href="account/profile.php" class="list-group-item list-group-item-action border-0 py-3">
                    <i class="bi bi-person me-2"></i> My Profile
                </a>
                <a href="my_orders.php" class="list-group-item list-group-item-action active border-0 py-3 bg-dark">
                    <i class="bi bi-box-seam me-2"></i> My Orders
                </a>
            </div>
        </div>
    </div>
</div>