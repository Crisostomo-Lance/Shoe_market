<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($conn)) {
include 'config/db_connect.php';
}

$cart_count = 0;
$wishlist_count = 0;

if (isset($_SESSION['user_id'])) {
  $uid = $_SESSION['user_id'];
  $c_query = $conn->query("SELECT SUM(quantity) FROM cart WHERE user_id = $uid");
  if ($c_row = $c_query->fetch_row()) {
    $cart_count = $c_row[0] ?? 0;
  }
  $w_query = $conn->query("SELECT COUNT(*) FROM wishlist WHERE user_id = $uid");
  if ($w_row = $w_query->fetch_row()) {
    $wishlist_count = $w_row[0] ?? 0;
  }
}

$current_q = isset($_GET['q']) ? $_GET['q'] : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zalora Clone</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* Navbar Styling */
    .navbar-brand {
      letter-spacing: 2px;
      font-weight: 800;
      font-size: 1.5rem;
    }

    .card-img-top {
      object-fit: cover;
      height: 250px;
    }

    /* FIX: Tier 1 Navbar Z-Index (Must be higher than Tier 2) */
    .tier-1-nav {
      position: relative;
      z-index: 1030;
      /* High z-index to stay on top */
    }

    /* FIX: Tier 2 Subheader Z-Index */
    .subheader {
      border-bottom: 1px solid #eee;
      background: #fff;
      position: sticky;
      top: 0;
      z-index: 1020;
      /* Lower than navbar so dropdowns flow over it */
    }

    .nav-category {
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.85rem;
      color: #555 !important;
      margin: 0 15px;
      padding: 12px 0;
      position: relative;
      text-decoration: none;
      transition: color 0.2s;
    }

    .nav-category:hover,
    .nav-category.active {
      color: #000 !important;
    }

    /* Underline animation */
    .nav-category::after {
      content: '';
      position: absolute;
      width: 0;
      height: 2px;
      bottom: 8px;
      left: 0;
      background-color: #000;
      transition: width 0.3s;
    }

    .nav-category:hover::after,
    .nav-category.active::after {
      width: 100%;
    }

    /* BADGE UI */
    .nav-icon-container {
      position: relative;
      display: inline-block;
      padding: 5px;
    }

    .badge-notification {
      position: absolute;
      top: 0;
      right: 0;
      font-size: 0.65rem;
      padding: 0.25em 0.5em;
      border-radius: 50rem;
      transform: translate(30%, -20%);
      min-width: 18px;
      text-align: center;
      z-index: 10;
      border: 2px solid white;
    }

    .dropdown-item:active {
      background-color: #212529;
    }
  </style>
</head>

<body class="bg-light">

  <nav class="navbar navbar-expand-lg navbar-light bg-white pt-3 pb-2 tier-1-nav">
    <div class="container-fluid px-4 px-lg-5 d-flex justify-content-between align-items-center">

      <a class="navbar-brand" href="index.php">SHOE STORE</a>

      <form class="d-none d-lg-flex w-50" action="index.php" method="GET">
        <div class="input-group">
          <input class="form-control rounded-0 bg-light border-0" type="search" name="q" placeholder="Search for products, brands and more">
          <button class="btn btn-light border-0 rounded-0" type="submit"><i class="bi bi-search"></i></button>
        </div>
      </form>

      <div class="d-flex align-items-center">

        <button class="btn btn-link text-dark d-lg-none me-2" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch">
          <i class="bi bi-search fs-5"></i>
        </button>

        <?php if (isset($_SESSION['user_id'])): ?>
          <a class="nav-link text-dark me-3" href="wishlist.php" title="My Wishlist">
            <div class="nav-icon-container">
              <i class="bi bi-heart fs-5"></i>
              <?php if ($wishlist_count > 0): ?>
                <span class="badge bg-danger badge-notification"><?php echo $wishlist_count; ?></span>
              <?php endif; ?>
            </div>
          </a>

          <a class="nav-link text-dark me-3" href="cart.php" title="Shopping Cart">
            <div class="nav-icon-container">
              <i class="bi bi-bag fs-5"></i>
              <?php if ($cart_count > 0): ?>
                <span class="badge bg-dark badge-notification"><?php echo $cart_count; ?></span>
              <?php endif; ?>
            </div>
          </a>

          <div class="dropdown">
            <a class="nav-link dropdown-toggle fw-bold text-uppercase" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 0.9rem;">
              <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-0 mt-2" style="z-index: 1050;">
              <li><a class="dropdown-item py-2" href="account/profile.php"><i class="bi bi-person me-2"></i> My Profile</a></li>
              <li><a class="dropdown-item py-2" href="my_orders.php"><i class="bi bi-box-seam me-2"></i> My Orders</a></li>
              <li><a class="dropdown-item py-2" href="my_reviews.php"><i class="bi bi-star me-2"></i> My Reviews</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger py-2" href="account/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
            </ul>
          </div>

        <?php else: ?>
          <a href="account/login.php" class="btn btn-dark rounded-0 px-4 ms-2 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.8rem;">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <div class="collapse bg-white border-bottom p-3 d-lg-none tier-1-nav" id="mobileSearch">
    <form class="d-flex" action="index.php" method="GET">
      <input class="form-control me-2 rounded-0" type="search" name="q" placeholder="Search...">
      <button class="btn btn-dark rounded-0" type="submit">GO</button>
    </form>
  </div>

  <div class="subheader d-none d-lg-block shadow-sm">
    <div class="container d-flex justify-content-center">
      <a class="nav-category <?php echo ($current_q == '') ? 'active' : ''; ?>" href="index.php">All</a>
      <a class="nav-category <?php echo ($current_q == 'Men') ? 'active' : ''; ?>" href="index.php?q=Men">Men</a>
      <a class="nav-category <?php echo ($current_q == 'Women') ? 'active' : ''; ?>" href="index.php?q=Women">Women</a>
      <a class="nav-category <?php echo ($current_q == 'Kids') ? 'active' : ''; ?>" href="index.php?q=Kids">Kids</a>
      <a class="nav-category <?php echo ($current_q == 'Sports') ? 'active' : ''; ?>" href="index.php?q=Sports">Sports</a>
    </div>
  </div>

  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="liveToast" class="toast align-items-center text-white bg-dark border-0" role="alert">
      <div class="d-flex">
        <div class="toast-body" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const urlParams = new URLSearchParams(window.location.search);
    const msg = urlParams.get('msg');
    if (msg) {
      const toastElement = document.getElementById('liveToast');
      const toastBody = document.getElementById('toastMessage');
      const toast = new bootstrap.Toast(toastElement);

      if (msg === 'wishlist_added') {
        toastElement.className = 'toast align-items-center text-white bg-danger border-0';
        toastBody.innerHTML = '<i class="bi bi-heart-fill me-2"></i> Added to Wishlist';
        toast.show();
      } else if (msg === 'cart_added') {
        toastElement.className = 'toast align-items-center text-white bg-dark border-0';
        toastBody.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Added to Cart';
        toast.show();
      } else if (msg === 'order_cancelled') {
        toastElement.className = 'toast align-items-center text-white bg-danger border-0';
        toastBody.innerHTML = '<i class="bi bi-x-circle-fill me-2"></i> Order Cancelled Successfully';
        toast.show();
      } else if (msg === 'cannot_cancel') {
        toastElement.className = 'toast align-items-center text-dark bg-warning border-0';
        toastBody.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i> Cannot cancel order';
        toast.show();
      }
      window.history.replaceState({}, document.title, window.location.pathname);
    }
  </script>
</body>

</html>