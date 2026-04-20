<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate
    if ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        // Check if email exists
        $check_query = "SELECT id FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Email already registered';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_query = "INSERT INTO users (fullname, email, password) VALUES ('$fullname', '$email', '$hashed_password')";
            
            if (mysqli_query($conn, $insert_query)) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SoleMate</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .auth-container { max-width: 500px; margin: 3rem auto; padding: 2rem; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-block { width: 100%; }
        .error { color: red; margin-bottom: 1rem; padding: 10px; background: #ffe0e0; border-radius: 5px; }
        .success { color: green; margin-bottom: 1rem; padding: 10px; background: #e0ffe0; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="top-bar">🚚 Free shipping on orders over $100 | 30-Day Return Policy</div>
    
    <nav class="navbar">
        <div class="logo">Sole<span>Mate</span> 👟</div>
        <div class="search-bar"><input type="text" placeholder="Search..."><button>🔍</button></div>
        <div class="nav-icons">
            <a href="wishlist.php">❤️</a>
            <a href="cart.php">🛒 <span id="cartCount" class="cart-count">0</span></a>
            <a href="login.php">👤 Login</a>
        </div>
    </nav>
    
    <div class="auth-container">
        <h2>Create an Account</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label>Full Name *</label>
                <input type="text" name="fullname" required>
            </div>
            <div class="form-group">
                <label>Email Address *</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirm Password *</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-block">Register</button>
        </form>
        
        <p style="text-align: center; margin-top: 1rem;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
    
    <footer>
        <div class="footer-content">
            <div class="footer-section"><h3>SoleMate</h3><p>Premium footwear destination.</p></div>
            <div class="footer-section"><h3>Quick Links</h3><a href="about.php">About</a><a href="contact.php">Contact</a></div>
            <div class="footer-section"><h3>Customer Service</h3><a href="faq.php">FAQs</a><a href="returns.php">Returns</a></div>
            <div class="footer-section"><h3>Contact</h3><p>📧 support@solemate.com</p><p>📞 (519) 555-0123</p></div>
        </div>
        <div class="footer-bottom"><p>&copy; 2026 SoleMate. All rights reserved.</p></div>
    </footer>
</body>
</html>