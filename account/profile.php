<?php
// Start Session First!
session_start();
include 'config/db_connect.php';


// Security Check
if(!isset($_SESSION['user_id'])) {
    header("Location: account/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Helper to display messages from the action file
$msg = "";
$msg_type = "";
if(isset($_GET['msg'])) {
    $msg_type = isset($_GET['type']) ? $_GET['type'] : 'info';
    switch($_GET['msg']) {
        case 'updated': $msg = "Profile updated successfully!"; break;
        case 'addr_updated': $msg = "Address updated successfully!"; break;
        case 'pass_changed': $msg = "Password changed securely."; break;
        case 'pass_mismatch': $msg = "New passwords do not match."; break;
        case 'pass_wrong': $msg = "Incorrect current password."; break;
        case 'delete_error': $msg = "Could not delete account. Contact support."; break;
        case 'error': $msg = "An error occurred. Please try again."; break;
    }
}

// Fetch Latest User Data
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();


include 'header.php'; 
?>

<div class="container my-5">
    
    <?php if($msg): ?>
        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show">
            <?php echo $msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-dark text-white d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2rem;">
                            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-0"><?php echo $user['name']; ?></h5>
                    <p class="text-muted small"><?php echo $user['email']; ?></p>
                    <hr>
                    
                    <div class="text-start mb-2">
                        <small class="text-muted d-block">Birthdate</small>
                        <strong><?php echo $user['birthdate'] ? date('d M Y', strtotime($user['birthdate'])) : '<span class="text-muted fst-italic">Not set</span>'; ?></strong>
                    </div>

                    <div class="text-start mb-4">
                        <small class="text-muted d-block">Gender</small>
                        <strong><?php echo $user['gender'] ? ucfirst($user['gender']) : '<span class="text-muted fst-italic">Not set</span>'; ?></strong>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-dark btn-sm" data-bs-toggle="modal" data-bs-target="#editPersonalModal">
                            <i class="bi bi-pencil"></i> Edit Profile
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#changePassModal">
                            <i class="bi bi-shield-lock"></i> Change Password
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="card shadow-sm border-0 border-danger">
                <div class="card-body">
                    <h6 class="text-danger fw-bold"><i class="bi bi-exclamation-triangle"></i> Danger Zone</h6>
                    <p class="small text-muted mb-2">Once deleted, your data cannot be recovered.</p>
                    <button class="btn btn-danger w-100 btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3"><h5 class="mb-0 fw-bold">Shipping Address</h5></div>
                <div class="card-body p-4">
                    <form action="action/profile_action.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted small">Address Line</label>
                            <input type="text" name="address" class="form-control" value="<?php echo $user['address']; ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">City</label>
                                <input type="text" name="city" class="form-control" value="<?php echo $user['city']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small">Zip Code</label>
                                <input type="text" name="zip" class="form-control" value="<?php echo $user['zip']; ?>" required>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="submit" name="update_address" class="btn btn-dark">Save Address</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editPersonalModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="action/profile_action.php" method="POST">
          <div class="modal-body">
            <div class="mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
            </div>
            <div class="row">
                <div class="col">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate" class="form-control" value="<?php echo $user['birthdate']; ?>">
                </div>
                <div class="col">
                    <label>Gender</label>
                    <select name="gender" class="form-select">
                        <option value="male" <?php echo ($user['gender']=='male')?'selected':''; ?>>Male</option>
                        <option value="female" <?php echo ($user['gender']=='female')?'selected':''; ?>>Female</option>
                    </select>
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="update_personal" class="btn btn-dark">Save Changes</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="changePassModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Change Password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="action/profile_action.php" method="POST">
          <div class="modal-body">
            <input type="password" name="old_password" class="form-control mb-3" placeholder="Current Password" required>
            <input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>
            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm New Password" required>
          </div>
          <div class="modal-footer">
            <button type="submit" name="update_security" class="btn btn-danger">Update Password</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="deleteAccountModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body"><p>Are you sure you want to delete your account?</p></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form action="action/profile_action.php" method="POST">
            <button type="submit" name="delete_account" class="btn btn-danger">Yes, Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>