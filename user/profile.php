<?php
/**
 * SoleMate - Edit Profile Page
 * Allows users to update their account information
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

requireLogin();

$page_title = 'Edit Profile - SoleMate';
$conn = getConnection();

$user_id = $_SESSION['user_id'];
$user = getCurrentUser();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($full_name)) {
        $error = 'Full name is required';
    } else {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, address = ?, phone = ? WHERE user_id = ?");
        if ($stmt->execute([$full_name, $address, $phone, $user_id])) {
            $_SESSION['user_name'] = $full_name;
            $success = 'Profile updated successfully!';
            // Refresh user data
            $user = getCurrentUser();
        } else {
            $error = 'Failed to update profile';
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="profile-page">
    <div class="container">
        <div class="profile-layout">
            <!-- Sidebar -->
            <aside class="profile-sidebar">
                <div class="user-avatar">
                    <i class="fas fa-user-circle fa-4x"></i>
                    <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <nav class="profile-nav">
                    <a href="/user/dashboard.php">Dashboard</a>
                    <a href="/user/profile.php" class="active">Profile Settings</a>
                    <a href="/user/change-password.php">Change Password</a>
                    <a href="/user/orders.php">My Orders</a>
                    <a href="/user/wishlist.php">Wishlist</a>
                </nav>
            </aside>

            <!-- Profile Form -->
            <div class="profile-content">
                <div class="profile-card">
                    <h2>Edit Profile</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="profile-form">
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="full_name" required value="<?php echo htmlspecialchars($user['full_name']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <small>Email cannot be changed</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" rows="3"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-save">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.profile-page {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.profile-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
}

.profile-sidebar {
    background: white;
    border-radius: 16px;
    padding: 25px;
    height: fit-content;
}

.user-avatar {
    text-align: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 20px;
}

.user-avatar i {
    color: #3b82f6;
    margin-bottom: 10px;
}

.user-avatar h3 {
    font-size: 18px;
    margin-bottom: 5px;
}

.profile-nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.profile-nav a {
    padding: 10px 15px;
    color: #64748b;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s;
}

.profile-nav a:hover,
.profile-nav a.active {
    background: #eff6ff;
    color: #3b82f6;
}

.profile-content {
    background: white;
    border-radius: 16px;
    padding: 30px;
}

.profile-card h2 {
    font-size: 24px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
}

.profile-form .form-group {
    margin-bottom: 20px;
}

.profile-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.profile-form input,
.profile-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.profile-form input:disabled {
    background: #f1f5f9;
    color: #64748b;
}

.profile-form small {
    display: block;
    font-size: 11px;
    color: #64748b;
    margin-top: 5px;
}

.btn-save {
    padding: 12px 30px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
}

.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.alert-success {
    background: #d1fae5;
    color: #059669;
}

.alert-error {
    background: #fee2e2;
    color: #dc2626;
}

@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>