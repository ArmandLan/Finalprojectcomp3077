<?php
/**
 * SoleMate - Change Password Page
 * Allows users to update their password
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

requireLogin();

$page_title = 'Change Password - SoleMate';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($current_password)) {
        $error = 'Current password is required';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } else {
        $result = changePassword($_SESSION['user_id'], $current_password, $new_password);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="password-page">
    <div class="container">
        <div class="password-layout">
            <!-- Sidebar -->
            <aside class="password-sidebar">
                <div class="user-avatar">
                    <i class="fas fa-lock fa-4x"></i>
                    <h3>Security Settings</h3>
                    <p>Keep your account secure</p>
                </div>
                <nav class="password-nav">
                    <a href="/user/dashboard.php">Dashboard</a>
                    <a href="/user/profile.php">Profile Settings</a>
                    <a href="/user/change-password.php" class="active">Change Password</a>
                    <a href="/user/orders.php">My Orders</a>
                    <a href="/user/wishlist.php">Wishlist</a>
                </nav>
            </aside>

            <!-- Password Form -->
            <div class="password-content">
                <div class="password-card">
                    <h2>Change Password</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="password-form">
                        <div class="form-group">
                            <label>Current Password *</label>
                            <input type="password" name="current_password" required>
                        </div>
                        
                        <div class="form-group">
                            <label>New Password *</label>
                            <input type="password" name="new_password" required>
                            <small>Minimum 6 characters</small>
                        </div>
                        
                        <div class="form-group">
                            <label>Confirm New Password *</label>
                            <input type="password" name="confirm_password" required>
                        </div>
                        
                        <button type="submit" class="btn-save">Update Password</button>
                    </form>
                    
                    <div class="password-tips">
                        <h4>Password Tips:</h4>
                        <ul>
                            <li>Use at least 6 characters</li>
                            <li>Mix letters, numbers, and symbols</li>
                            <li>Avoid common words or personal information</li>
                            <li>Don't reuse passwords from other sites</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.password-page {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.password-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
}

.password-sidebar {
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

.password-nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.password-nav a {
    padding: 10px 15px;
    color: #64748b;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s;
}

.password-nav a:hover,
.password-nav a.active {
    background: #eff6ff;
    color: #3b82f6;
}

.password-content {
    background: white;
    border-radius: 16px;
    padding: 30px;
}

.password-card h2 {
    font-size: 24px;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
}

.password-form .form-group {
    margin-bottom: 20px;
}

.password-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.password-form input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.password-form small {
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

.password-tips {
    margin-top: 30px;
    padding: 20px;
    background: #f8fafc;
    border-radius: 12px;
}

.password-tips h4 {
    margin-bottom: 10px;
    color: #1e293b;
}

.password-tips ul {
    margin-left: 20px;
    color: #64748b;
    line-height: 1.8;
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
    .password-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>