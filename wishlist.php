<?php
include 'config/db_connect.php';
include 'header.php';

// --- 1. SEARCH & FILTER LOGIC ---
$search = isset($_GET['q']) ? $_GET['q'] : '';
$brand_filter = isset($_GET['brand']) ? $_GET['brand'] : '';

// Helper Function to Preserve Filters in URL
function getFilterUrl($key, $value) {
    $params = $_GET; 
    if ($value === null) unset($params[$key]); 
    else $params[$key] = $value; 
    return "index.php?" . http_build_query($params);
}

// --- 2. REUSABLE FUNCTION TO DISPLAY A PRODUCT ROW ---
function renderProductSection($conn, $title, $category, $limit = 4) {
    $sql = "SELECT * FROM products WHERE category = ? ORDER BY id DESC LIMIT ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $category, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo '<div class="d-flex justify-content-between align-items-center mb-3 mt-5">';
        echo '<h4 class="fw-bold text-uppercase" style="letter-spacing: 1px;">' . $title . '</h4>';
        echo '<a href="index.php?q=' . $category . '" class="btn btn-outline-dark btn-sm rounded-0">View All</a>';
        echo '</div>';
        
        echo '<div class="row g-4">';
        while ($row = $result->fetch_assoc()) {
            // Generate Card HTML
            $sku = str_pad($row['id'], 8, "0", STR_PAD_LEFT);
            echo '
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 shadow-sm position-relative">
                    <button class="btn position-absolute top-0 start-0 text-dark bg-white border-0 m-2 rounded-circle shadow-sm" 
                            style="width: 40px; height: 40px; z-index: 10;"
                            onclick="interact('.$row['id'].', \'cart\')">
                        <i class="bi bi-bag-plus"></i>
                    </button>
                    <button class="btn position-absolute top-0 end-0 text-danger bg-white border-0 m-2 rounded-circle shadow-sm" 
                            style="width: 40px; height: 40px; z-index: 10;"
                            onclick="interact('.$row['id'].', \'wishlist_add\')">
                        <i class="bi bi-heart"></i>
                    </button>
                    <img src="'.htmlspecialchars($row['image']).'" class="card-img-top" alt="...">
                    <div class="card-body">
                        <small class="text-muted text-uppercase fw-bold">'.htmlspecialchars($row['brand']).'</small>
                        <h5 class="card-title fs-6 fw-bold mb-3">'.htmlspecialchars($row['name']).'</h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-danger fw-bold">$'.number_format($row['price'], 2).'</span>
                        </div>
                        <a href="product_details.php?id='.$row['id'].'" class="btn btn-outline-dark w-100 mt-3 rounded-0 btn-sm">View Details</a>
                    </div>
                </div>
            </div>';
        }
        echo '</div>';
    }
}
?>

<style>
    .brand-logo { height: 50px; width: auto; filter: grayscale(100%); opacity: 0.6; transition: all 0.3s ease; cursor: pointer; }
    .brand-logo:hover, .brand-logo.active { filter: grayscale(0%); opacity: 1; transform: scale(1.1); }
    .category-nav a { text-decoration: none; color: #6c757d; font-weight: 600; letter-spacing: 1px; padding: 10px 15px; font-size: 0.9rem; border-bottom: 2px solid transparent; transition: all 0.2s; }
    .category-nav a:hover, .category-nav a.active { color: #000; border-bottom: 2px solid #000; }
</style>

<div class="container mt-4">
    
    <div class="category-nav d-flex justify-content-center flex-wrap gap-3 border-bottom pb-3 mb-4 text-uppercase">
        <a href="index.php" class="<?php echo empty($search) ? 'active' : ''; ?>">All</a>
        <a href="index.php?q=Men" class="<?php echo ($search == 'Men') ? 'active' : ''; ?>">Men</a>
        <a href="index.php?q=Women" class="<?php echo ($search == 'Women') ? 'active' : ''; ?>">Women</a>
        <a href="index.php?q=Kids" class="<?php echo ($search == 'Kids') ? 'active' : ''; ?>">Kids</a>
        <a href="index.php?q=Sports" class="<?php echo ($search == 'Sports') ? 'active' : ''; ?>">Sports</a>
    </div>

    <div class="text-center mb-5">
        <h6 class="text-muted fw-bold mb-4" style="letter-spacing: 2px;">
            FILTER <?php echo !empty($search) ? "UNDER " . strtoupper($search) : "BY BRAND"; ?>
        </h6>
        <div class="d-flex justify-content-center align-items-center gap-5 flex-wrap">
            <a href="<?php echo getFilterUrl('brand', 'Nike'); ?>">
                <img src="images/sponsor-1.png" class="brand-logo <?php echo ($brand_filter == 'Nike') ? 'active' : ''; ?>">
            </a>
            <a href="<?php echo getFilterUrl('brand', 'Adidas'); ?>">
                <img src="images/sponsor-4.png" class="brand-logo <?php echo ($brand_filter == 'Adidas') ? 'active' : ''; ?>">
            </a>
            <a href="<?php echo getFilterUrl('brand', 'Puma'); ?>">
                <img src="images/sponsor-3.png" class="brand-logo <?php echo ($brand_filter == 'Puma') ? 'active' : ''; ?>">
            </a>
            <?php if(!empty($brand_filter)): ?>
                <a href="<?php echo getFilterUrl('brand', null); ?>" class="btn btn-sm btn-outline-danger rounded-0 ms-3"><i class="bi bi-x-lg"></i> Clear Brand</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($search) && empty($brand_filter)): ?>
        
        <div class="p-5 mb-5 bg-light rounded-3 text-center" style="background: url('image_11.png'); background-size: cover; background-position: center;">
            <h1 class="display-5 fw-bold text-white">New Season Arrivals</h1>
            <p class="fs-5 text-white">Check out the latest trends in sports and casual wear.</p>
            <a href="#men-section" class="btn btn-light btn-lg rounded-0 px-4">Shop Now</a>
        </div>

        <div id="men-section">
            <?php renderProductSection($conn, "Men's Collection", "Men", 4); ?>
        </div>

        <div id="women-section">
            <?php renderProductSection($conn, "Women's Collection", "Women", 4); ?>
        </div>

        <div id="sports-section">
            <?php renderProductSection($conn, "Sports Performance", "Sports", 4); ?>
        </div>

    <?php else: ?>

        <?php
        // Build Dynamic Query for Search Mode
        $sql = "SELECT * FROM products WHERE 1=1";
        $types = "";
        $params = [];

        if (!empty($search)) {
            if(in_array($search, ['Men', 'Women', 'Kids', 'Sports'])) {
                $sql .= " AND category = ?"; $types .= "s"; $params[] = $search;
            } else {
                $sql .= " AND (name LIKE ? OR brand LIKE ?)";
                $search_param = "%$search%"; $types .= "ss"; $params[] = $search_param; $params[] = $search_param;
            }
        }
        if (!empty($brand_filter)) {
            $sql .= " AND brand = ?"; $types .= "s"; $params[] = $brand_filter;
        }

        $stmt = $conn->prepare($sql);
        if (!empty($params)) { $stmt->bind_param($types, ...$params); }
        $stmt->execute();
        $result = $stmt->get_result();
        ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">
                <?php echo !empty($search) ? "$search Collection" : "Filtered Results"; ?>
            </h3>
            <span class="text-muted small"><?php echo $result->num_rows; ?> Items found</span>
        </div>

        <div class="row g-4">
            <?php if($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-6 col-md-3">
                        <div class="card h-100 border-0 shadow-sm position-relative">
                            <button class="btn position-absolute top-0 start-0 text-dark bg-white border-0 m-2 rounded-circle shadow-sm" style="width: 40px; height: 40px; z-index: 10;" onclick="interact(<?php echo $row['id']; ?>, 'cart')"><i class="bi bi-bag-plus"></i></button>
                            <button class="btn position-absolute top-0 end-0 text-danger bg-white border-0 m-2 rounded-circle shadow-sm" style="width: 40px; height: 40px; z-index: 10;" onclick="interact(<?php echo $row['id']; ?>, 'wishlist_add')"><i class="bi bi-heart"></i></button>
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <small class="text-muted text-uppercase fw-bold"><?php echo htmlspecialchars($row['brand']); ?></small>
                                <h5 class="card-title fs-6 fw-bold mb-3"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-danger fw-bold">$<?php echo number_format($row['price'], 2); ?></span>
                                </div>
                                <a href="product_details.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-dark w-100 mt-3 rounded-0 btn-sm">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search" style="font-size: 3rem; color: #eee;"></i>
                    <p class="text-muted mt-3">No products found.</p>
                    <a href="index.php" class="btn btn-dark mt-2">View All</a>
                </div>
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>

<div class="modal fade" id="loginGateModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Please Login</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">You must be logged in to shop.</div>
      <div class="modal-footer"><a href="account/login.php" class="btn btn-dark w-100">Login / Sign Up</a></div>
    </div>
  </div>
</div>

<script>
  const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
  function interact(id, action) {
    if (!isLoggedIn) {
      new bootstrap.Modal(document.getElementById('loginGateModal')).show();
    } else {
      window.location.href = `action/cart_action.php?id=${id}&action=${action}&redirect=index.php`;
    }
  }
</script>

</body>
</html>