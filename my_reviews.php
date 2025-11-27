<?php
include 'config/db_connect.php';
include 'header.php';

if(!isset($_SESSION['user_id'])) { header("Location: account/login.php"); exit(); }
$user_id = $_SESSION['user_id'];

// 1. FETCH DELIVERED ITEMS TO REVIEW
// We get items that are 'Delivered' but NOT yet reviewed by this user
$to_review_sql = "
    SELECT DISTINCT p.id, p.name, p.brand, p.image 
    FROM order_items oi
    JOIN orders o ON oi.order_id = o.id
    JOIN products p ON oi.product_name = p.name
    LEFT JOIN reviews r ON p.id = r.product_id AND r.user_id = $user_id
    WHERE o.user_id = $user_id 
    AND o.status = 'Delivered' 
    AND r.id IS NULL
";
$to_review = $conn->query($to_review_sql);

// 2. FETCH REVIEW HISTORY
$history_sql = "
    SELECT p.name, p.image, r.rating, r.comment, r.created_at 
    FROM reviews r 
    JOIN products p ON r.product_id = p.id 
    WHERE r.user_id = $user_id 
    ORDER BY r.created_at DESC
";
$history = $conn->query($history_sql);
?>

<div class="container my-5">
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'review_saved'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> Review submitted successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <h3 class="fw-bold mb-4">My Reviews</h3>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <button class="nav-link active text-dark" data-bs-toggle="tab" data-bs-target="#to-review">
                To Review <span class="badge bg-danger rounded-pill ms-1"><?php echo $to_review->num_rows; ?></span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link text-dark" data-bs-toggle="tab" data-bs-target="#history">
                History
            </button>
        </li>
    </ul>

    <div class="tab-content">
        
        <div class="tab-pane fade show active" id="to-review">
            <?php if($to_review->num_rows > 0): ?>
                <div class="row g-3">
                    <?php while($row = $to_review->fetch_assoc()): ?>
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100 p-3">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo $row['image']; ?>" class="rounded" width="80" height="80" style="object-fit: cover;">
                                <div class="ms-3 flex-grow-1">
                                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;"><?php echo $row['brand']; ?></small>
                                    <h6 class="fw-bold mb-0"><?php echo $row['name']; ?></h6>
                                </div>
                                <button class="btn btn-outline-dark btn-sm rounded-0" 
                                        onclick="openReviewModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')">
                                    Write Review
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-star display-4"></i>
                    <p class="mt-3">You have no items to review right now.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="history">
            <div class="row g-3">
                <?php while($row = $history->fetch_assoc()): ?>
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm p-3">
                        <div class="d-flex">
                            <img src="<?php echo $row['image']; ?>" class="rounded" width="60" height="60" style="object-fit: cover;">
                            <div class="ms-3">
                                <h6 class="fw-bold mb-1"><?php echo $row['name']; ?></h6>
                                <div class="text-warning mb-1 small">
                                    <?php 
                                    for($i=0; $i<$row['rating']; $i++) echo '<i class="bi bi-star-fill"></i>';
                                    for($i=$row['rating']; $i<5; $i++) echo '<i class="bi bi-star"></i>';
                                    ?>
                                </div>
                                <p class="small text-muted mb-0">"<?php echo $row['comment']; ?>"</p>
                                <small class="text-muted" style="font-size: 0.7rem;"><?php echo date('d M Y', strtotime($row['created_at'])); ?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="reviewModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="action/review_action.php" method="POST">
          <div class="modal-header">
            <h5 class="modal-title">Rate <span id="productNameDisplay" class="fw-bold"></span></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="product_id" id="modalProductId">
            
            <div class="mb-3 text-center">
                <label class="form-label d-block fw-bold mb-2">Your Rating</label>
                <div class="rating-css">
                    <div class="star-icon">
                        <input type="radio" name="rating" value="5" id="rating5" required><label for="rating5" class="bi bi-star-fill"></label>
                        <input type="radio" name="rating" value="4" id="rating4"><label for="rating4" class="bi bi-star-fill"></label>
                        <input type="radio" name="rating" value="3" id="rating3"><label for="rating3" class="bi bi-star-fill"></label>
                        <input type="radio" name="rating" value="2" id="rating2"><label for="rating2" class="bi bi-star-fill"></label>
                        <input type="radio" name="rating" value="1" id="rating1"><label for="rating1" class="bi bi-star-fill"></label>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Review</label>
                <textarea name="comment" class="form-control" rows="3" placeholder="How was the product? Quality, fit, etc." required></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" name="submit_review" class="btn btn-dark w-100">Submit Review</button>
          </div>
      </form>
    </div>
  </div>
</div>

<style>
/* This makes the stars clickable and change color */
.rating-css div { color: #ffe400; font-size: 30px; font-weight: 800; text-align: center; text-transform: uppercase; padding: 10px 0; }
.rating-css input { display: none; }
.rating-css input + label { font-size: 40px; text-shadow: 1px 1px 0 #8f8420; cursor: pointer; }
.rating-css input:checked + label ~ label { color: #b4b4b4; } 
.rating-css label:active { transform: scale(0.8); transition: 0.3s ease; }
.star-icon { direction: rtl; display: inline-block; } /* Right-to-Left ensures filling works correctly */
</style>

<script>
    function openReviewModal(id, name) {
        // Set the hidden ID field so the backend knows which product is being reviewed
        document.getElementById('modalProductId').value = id;
        // Update the title text so the user knows what they are reviewing
        document.getElementById('productNameDisplay').innerText = name;
        // Show the modal
        new bootstrap.Modal(document.getElementById('reviewModal')).show();
    }
</script>