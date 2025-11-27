<?php
include 'config/db_connect.php';
include 'header.php';

// Get Product ID
$pid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $conn->query("SELECT * FROM products WHERE id = $pid")->fetch_assoc();

// If product doesn't exist, redirect
if(!$product) { header("Location: index.php"); exit(); }

// Simulate 8-Digit SKU
$sku = str_pad($product['id'], 8, "0", STR_PAD_LEFT);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <img src="<?php echo $product['image']; ?>" class="img-fluid rounded w-100" style="min-height: 400px; object-fit: cover;">
            </div>
        </div>

        <div class="col-md-5 offset-md-1">
            <small class="text-muted text-uppercase fw-bold"><?php echo $product['brand']; ?></small>
            

     
            <h3 class="text-success fw-bold mb-4">$<?php echo number_format($product['price'], 2); ?></h3>

            <p class="text-muted mb-4" style="line-height: 1.6;">
                Experience ultimate comfort and style with the <?php echo $product['name']; ?>. 
                Engineered for daily wear and athletic performance, featuring premium materials and a responsive sole.
            </p>

            <form action="cart_action.php" method="GET">
                <input type="hidden" name="action" value="cart">
    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
    
    <input type="hidden" name="redirect" value="product_details.php?id=<?php echo $product['id']; ?>">
                
                <div class="mb-4">
                    <label class="fw-bold mb-2 small text-uppercase">Select Size (US)</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <?php 
                        $sizes = [7, 7.5, 8, 8.5, 9, 9.5, 10, 10.5, 11, 12];
                        foreach($sizes as $size): 
                        ?>
                        <div class="position-relative">
                            <input type="radio" class="btn-check" name="size" id="size<?php echo $size; ?>" value="<?php echo $size; ?>" required>
                            <label class="btn btn-outline-dark rounded-0 px-0 py-2" style="width: 50px;" for="size<?php echo $size; ?>">
                                <?php echo $size; ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-dark flex-grow-1 py-3 rounded-0 fw-bold">
                        ADD TO CART
                    </button>
                    
                    <a href="cart_action.php?id=<?php echo $product['id']; ?>&action=wishlist_add" 
                       class="btn btn-outline-secondary px-4 py-3 rounded-0" 
                       title="Add to Wishlist">
                        <i class="bi bi-heart fs-5"></i>
                    </a>
                </div>
            </form>
            
            <div class="mt-4 pt-3 border-top">
                <div class="d-flex align-items-center text-muted small mb-2">
                    <i class="bi bi-truck me-2 fs-5"></i>
                    <span>Standard Delivery: 2-4 Days</span>
                </div>
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-shield-check me-2 fs-5"></i>
                    <span>100% Authentic Guarantee</span>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-5">
    <div class="col-12">
        <h4 class="fw-bold border-bottom pb-3 mb-4">Customer Reviews</h4>
        
        <?php
        // Fetch Reviews
        $rev_sql = "SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = $pid ORDER BY r.created_at DESC";
        $reviews = $conn->query($rev_sql);
        
        if($reviews->num_rows > 0):
            while($rev = $reviews->fetch_assoc()):
        ?>
            <div class="mb-4">
                <div class="d-flex align-items-center mb-1">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold text-muted" style="width: 35px; height: 35px;">
                        <?php echo strtoupper(substr($rev['user_name'], 0, 1)); ?>
                    </div>
                    <strong><?php echo $rev['user_name']; ?></strong>
                    <span class="text-muted small ms-2">- <?php echo date('d M Y', strtotime($rev['created_at'])); ?></span>
                </div>
                <div class="text-warning mb-2 small">
                    <?php for($i=0; $i<$rev['rating']; $i++) echo '<i class="bi bi-star-fill"></i>'; ?>
                    <?php for($i=$rev['rating']; $i<5; $i++) echo '<i class="bi bi-star text-muted"></i>'; ?>
                </div>
                <p class="text-muted"><?php echo $rev['comment']; ?></p>
            </div>
        <?php 
            endwhile;
        else: 
        ?>
            <p class="text-muted">No reviews yet. Be the first to review!</p>
        <?php endif; ?>
    </div>
</div>
</div>