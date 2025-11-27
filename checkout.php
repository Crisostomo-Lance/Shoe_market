<?php
include 'config/db_connect.php';
include 'header.php';

// Security Check
if(!isset($_SESSION['user_id'])) {
    header("Location: account/login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// --- 1. PREPARE DATA ---
// Get User Address using prepared statement
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$full_address = $user['address'] . ", " . $user['city'] . " " . $user['zip'];

// Get Cart Items (Join with Products to get Brand/Name/Image)
$stmt = $conn->prepare("SELECT c.id, c.quantity, p.name, p.brand, p.price, p.image, p.id as pid 
                        FROM cart c 
                        JOIN products p ON c.product_id = p.id 
                        WHERE c.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_query = $stmt->get_result();

// Calculate Total
$total = 0;
$cart_items = [];
$cart_ids = [];

while($row = $cart_query->fetch_assoc()){
    $total += ($row['price'] * $row['quantity']);
    $cart_items[] = $row;
    $cart_ids[] = $row['id'];
}
$stmt->close();

// --- 2. PROCESS ORDER (If items exist) ---
if($total > 0) {
    // A. CALCULATE SHIPPING (Backend Logic)
    if ($total >= 200) {
        $shipping_fee = 0;
    } else {
        $shipping_fee = 200 - $total;
    }
    
    // Total payment
    $grand_total = $total + $shipping_fee;

    $payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'Cash On Delivery';
    $order_ref = mt_rand(10000000, 99999999);
    $order_time = date("F j, Y, g:i a");

    // B. Create Order
    $stmt = $conn->prepare("INSERT INTO orders (user_id, order_ref, total_amount, shipping_fee, payment_method, shipping_address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isddss", $user_id, $order_ref, $grand_total, $shipping_fee, $payment_method, $full_address);
    $stmt->execute();
    $order_id = $conn->insert_id;
    $stmt->close();

    // C. Save Order Items
    $stmt_item = $conn->prepare("INSERT INTO order_items (order_id, product_name, product_brand, product_price, quantity, product_image) VALUES (?, ?, ?, ?, ?, ?)");
    foreach($cart_items as $item) {
        $stmt_item->bind_param("issdis", $order_id, $item['name'], $item['brand'], $item['price'], $item['quantity'], $item['image']);
        $stmt_item->execute();
    }
    $stmt_item->close();

    // D. Delete cart items
    if(!empty($cart_ids)) {
        $placeholders = implode(',', array_fill(0, count($cart_ids), '?'));
        $stmt = $conn->prepare("DELETE FROM cart WHERE id IN ($placeholders)");
        $types = str_repeat('i', count($cart_ids));
        $stmt->bind_param($types, ...$cart_ids);
        $stmt->execute();
        $stmt->close();
    }

} else {
    echo "<script>window.location.href='cart.php';</script>";
    exit();
}

// --- 3. RANDOM DELIVERY DATE LOGIC ---
$min_days = rand(1, 11); 
$max_days = $min_days + rand(2, 3);
if($max_days > 14) $max_days = 14; 
$delivery_estimate = "$min_days - $max_days Days";

?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="card border-0 shadow-lg mb-4">
                <div class="card-header bg-success text-white text-center py-4">
                    <i class="bi bi-check-circle-fill display-1"></i>
                    <h2 class="mt-3 fw-bold">Order Placed Successfully!</h2>
                    <p class="mb-0 fs-5">Reference ID: #<?php echo $order_ref; ?></p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <h6 class="text-muted text-uppercase small fw-bold">Shipping Address</h6>
                            <p class="fw-bold mb-0"><?php echo htmlspecialchars($user['name']); ?></p>
                            <p class="text-muted"><?php echo htmlspecialchars($full_address); ?></p>
                        </div>
                        <div class="col-md-6 mb-3 text-md-end">
                            <h6 class="text-muted text-uppercase small fw-bold">Order Details</h6>
                            <p class="mb-0"><strong>Date:</strong> <?php echo $order_time; ?></p>
                            <p class="mb-0"><strong>Payment:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($payment_method); ?></span></p>
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-center mb-4">
                        <i class="bi bi-truck fs-3 me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-0">Estimated Delivery Time</h6>
                            <small>Your package will arrive in <strong><?php echo $delivery_estimate; ?></strong>.</small>
                        </div>
                    </div>

                    <h5 class="fw-bold border-bottom pb-2 mb-3">Product Summary</h5>

                    <div class="list-group list-group-flush mb-4">
                        <?php foreach($cart_items as $item): 
                            // Simulate an 8-digit Product ID (SKU) based on real ID
                            $sku = str_pad($item['pid'], 8, "0", STR_PAD_LEFT); 
                        ?>
                        <div class="list-group-item px-0 py-3">
                            <div class="row align-items-center">
                                <div class="col-3 col-md-2">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="col-9 col-md-10">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <small class="text-muted text-uppercase fw-bold"><?php echo htmlspecialchars($item['brand']); ?></small>
                                            <h6 class="mb-1 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h6>
                                            <small class="text-muted">Product ID: #<?php echo $sku; ?></small>
                                            <div class="text-muted small">Qty: <?php echo $item['quantity']; ?></div>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold text-dark">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Price Breakdown -->
                    <div class="bg-light p-3 rounded">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span class="fw-bold">$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping Fee</span>
                            <span class="fw-bold <?php echo $shipping_fee > 0 ? 'text-danger' : 'text-success'; ?>">
                                <?php echo $shipping_fee > 0 ? '$' . number_format($shipping_fee, 2) : 'FREE'; ?>
                            </span>
                        </div>
                        <?php if($shipping_fee > 0): ?>
                        <small class="text-muted d-block mb-2">
                            <i class="bi bi-info-circle"></i> Free shipping on orders $200+
                        </small>
                        <?php endif; ?>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold fs-5">Grand Total</span>
                            <span class="fw-bold fs-4 text-success">$<?php echo number_format($grand_total, 2); ?></span>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <a href="my_orders.php" class="btn btn-outline-dark px-4 py-2 rounded-0 me-2">VIEW ORDERS</a>
                        <a href="index.php" class="btn btn-dark px-4 py-2 rounded-0">CONTINUE SHOPPING</a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>