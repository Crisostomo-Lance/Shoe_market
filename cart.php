<?php
include 'config/db_connect.php';
include 'header.php';

if(!isset($_SESSION['user_id'])) header("Location: account/login.php");
$user_id = $_SESSION['user_id'];

// Get Cart Items (Note: Added p.id as 'pid' for wishlist link)
$sql = "SELECT c.id as cart_id, p.id as pid, p.name, p.brand, p.price, p.image, c.quantity, c.size 
        FROM cart c JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = $user_id";
$result = $conn->query($sql);
?>

<div class="container my-5">
    <h2 class="mb-4 fw-bold">Shopping Cart</h2>
    <div class="row">
        <div class="col-md-8">
            
            <div class="card mb-3 border-0 shadow-sm p-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAll" onclick="toggleSelectAll(this)">
                    <label class="form-check-label fw-bold small text-uppercase" for="selectAll">Select All Items</label>
                </div>
            </div>

            <?php if($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): 
                    $subtotal = $row['price'] * $row['quantity'];
                ?>
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            
                            <div class="col-1">
                                <input class="form-check-input item-checkbox" type="checkbox" 
                                       value="<?php echo $row['cart_id']; ?>" 
                                       data-price="<?php echo $subtotal; ?>" 
                                       onchange="recalculateTotal()">
                            </div>

                            <div class="col-3 col-md-2">
                                <img src="<?php echo $row['image']; ?>" class="img-fluid rounded">
                            </div>

                            <div class="col-6 col-md-7">
                                <small class="text-muted text-uppercase fw-bold"><?php echo $row['brand']; ?></small>
                                <h5 class="card-title mb-1 fs-6"><?php echo $row['name']; ?></h5>
                                
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark border">Size: <?php echo $row['size']; ?></span>
                                </div>

                                <div class="d-flex align-items-center">
                                    <span class="text-muted small me-2">$<?php echo number_format($row['price'], 2); ?></span>
                                    <span class="text-muted small me-2">x</span>
                                    <span class="badge bg-light text-dark border me-2"><?php echo $row['quantity']; ?></span>
                                    <span class="text-muted small me-2">=</span>
                                    <span class="fw-bold text-success">$<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                            </div>

                            <div class="col-2 text-end">
                                <a href="action/cart_action.php?id=<?php echo $row['pid']; ?>&action=wishlist_add" 
                                   class="text-secondary me-3" title="Save for Later">
                                    <i class="bi bi-heart"></i>
                                </a>
                                
                                <a href="action/cart_action.php?remove=<?php echo $row['cart_id']; ?>" 
                                   class="text-danger" title="Remove Item">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                    <h4 class="mt-3">Your cart is empty.</h4>
                    <a href="index.php" class="btn btn-dark mt-3 px-4 rounded-0">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="col-md-4">
            <div class="card p-4 border-0 bg-white shadow-sm sticky-top" style="top: 90px;">
                <h4 class="mb-3">Order Summary</h4>
                <hr>
                
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold" id="displaySubtotal">$0.00</span>
                </div>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping Fee</span>
                    <span class="text-danger fw-bold" id="displayShipping">$0.00</span>
                </div>
                <div class="alert alert-light border small py-1 px-2 mb-3 text-center fst-italic">
                    <small id="shippingNote">Free shipping on orders over $200!</small>
                </div>

                <div class="d-flex justify-content-between mb-4 border-top pt-2">
                    <span class="fw-bold fs-5">Grand Total</span>
                    <span class="fw-bold fs-4 text-success" id="displayGrandTotal">$0.00</span>
                </div>
                
                <?php
                $user = $conn->query("SELECT address FROM users WHERE id=$user_id")->fetch_assoc();
                
                if(empty($user['address'])): ?>
                    <div class="alert alert-danger small">Shipping address required.</div>
                    <a href="account/profile.php" class="btn btn-warning w-100 rounded-0">Set Address</a>
                
                <?php else: ?>
                    
                    <form action="checkout.php" method="POST" id="checkoutForm" onsubmit="return validateCheckout()">
                        <input type="hidden" name="selected_cart_ids" id="selectedIdsInput">

                        <h6 class="fw-bold mb-3">Payment Method</h6>
                        <div class="form-check p-3 border rounded mb-2 bg-light">
                            <input class="form-check-input" type="radio" name="payment_method" value="Cash On Delivery" checked>
                            <label class="form-check-label fw-bold">Cash On Delivery (COD)</label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 py-3 fw-bold rounded-0" id="checkoutBtn" disabled>
                            CHECKOUT SELECTED
                        </button>
                    </form>

                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function recalculateTotal() {
        let subtotal = 0;
        let selectedIds = [];
        const checkboxes = document.querySelectorAll('.item-checkbox');
        const checkoutBtn = document.getElementById('checkoutBtn');

        checkboxes.forEach(box => {
            if (box.checked) {
                subtotal += parseFloat(box.getAttribute('data-price'));
                selectedIds.push(box.value);
            }
        });

        // Shipping Logic
        let shipping = 0;
        let note = "Free shipping applied!";
        
        if (subtotal > 0 && subtotal < 200) {
            shipping = 200 - subtotal;
            note = `Add $${shipping.toFixed(2)} more for free shipping!`;
        } else if (subtotal === 0) {
            shipping = 0; 
            note = "Select items to see shipping";
        }

        let grandTotal = subtotal + shipping;

        // Update UI
        document.getElementById('displaySubtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('displayShipping').innerText = '$' + shipping.toFixed(2);
        document.getElementById('displayGrandTotal').innerText = '$' + grandTotal.toFixed(2);
        document.getElementById('shippingNote').innerText = note;
        
        // Update Form Data
        document.getElementById('selectedIdsInput').value = selectedIds.join(',');

        // Toggle Button
        if (checkoutBtn) {
            checkoutBtn.disabled = (selectedIds.length === 0);
        }
    }

    function toggleSelectAll(source) {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(box => {
            box.checked = source.checked;
        });
        recalculateTotal();
    }

    function validateCheckout() {
        if(document.getElementById('selectedIdsInput').value === '') {
            alert("Please select at least one item.");
            return false;
        }
        return true;
    }
</script>