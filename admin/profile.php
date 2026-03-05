<?php 
require_once 'includes/admin_header.php'; 

$success = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $user = sanitize($_POST['username']);
    
    $stmt = $pdo->prepare("UPDATE users SET full_name=?, email=?, username=? WHERE id=?");
    if($stmt->execute([$name, $email, $user, $_SESSION['admin_id']])) {
        $success = "Profile updated successfully!";
        $_SESSION['admin_user'] = $user;
    }
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_pass'])) {
    $new = $_POST['new_pass'];
    $confirm = $_POST['confirm_pass'];

    if($new === $confirm) {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->execute([$hashed, $_SESSION['admin_id']]);
        $success = "Password changed successfully!";
    } else {
        $error = "Passwords do not match!";
    }
}

// Fetch current info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['admin_id']]);
$u = $stmt->fetch();
?>

<div class="mb-5">
    <h2 class="fw-bold">Settings</h2>
    <p class="text-muted">Manage your account and profile info.</p>
</div>

<?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>
<?php if($error): ?> <div class="alert alert-danger"><?php echo $error; ?></div> <?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Edit Profile</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $u->full_name; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $u->email; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $u->username; ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary px-4 mt-2">Save Changes</button>
            </form>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Change Password</h5>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" name="new_pass" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Confirm New Password</label>
                    <input type="password" name="confirm_pass" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" name="update_pass" class="btn btn-dark px-4 mt-2">Update Password</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/admin_footer.php'; ?>
