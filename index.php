<?php
session_start();
require_once 'config/database.php';

// Get products from database
$query = "SELECT * FROM products ORDER BY id LIMIT 8";
$result = mysqli_query($conn, $query);
$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

// Get cart count if user is logged in
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $cart_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id";
    $cart_result = mysqli_query($conn, $cart_query);
    if ($cart_result) {
        $cart_data = mysqli_fetch_assoc($cart_result);
        $cart_count = $cart_data['total'] ?? 0;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SoleMate | Premium Footwear E-Commerce</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        🚚 Free shipping on orders over $100 | 30-Day Return Policy
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">Sole<span>Mate</span> 👟</div>
        
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Search for shoes, brands...">
            <button onclick="searchProducts()">🔍 Search</button>
        </div>
        
        <div class="nav-icons">
            <a href="wishlist.php">❤️</a>
            <a href="cart.php">🛒 <span id="cartCount" class="cart-count"><?php echo $cart_count; ?></span></a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="account.php">👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Account'); ?></a>
                <a href="logout.php">🚪</a>
            <?php else: ?>
                <a href="login.php">👤 Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Categories -->
    <div class="categories">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop All</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>

    <!-- Hero Banner -->
    <div class="hero">
        <h1>Step Into Style</h1>
        <p>Discover the latest collection of premium footwear</p>
        <a href="shop.php" class="btn">Shop Now →</a>
    </div>

    <!-- Featured Products -->
    <div class="featured" id="products">
        <h2 class="section-title">🔥 Featured Products</h2>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if ($product['sale']): ?>
                        <div class="sale-badge">SALE</div>
                    <?php endif; ?>
                    <img src="assets/images/products/<?php echo $product['image']; ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         onerror="this.src='https://via.placeholder.com/300x250?text=<?php echo urlencode($product['name']); ?>'">
                </div>
                <div class="product-info">
                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                    <div class="product-name"><?php echo htmlspecialchars($product['name']); ?></div>
                    <div class="product-rating">
                        <?php echo str_repeat('⭐', floor($product['rating'])); ?> <?php echo $product['rating']; ?> (<?php echo $product['reviews']; ?>)
                    </div>
                    <div class="product-price">
                        $<?php echo number_format($product['price'], 2); ?>
                        <?php if ($product['original_price']): ?>
                            <span class="original-price">$<?php echo number_format($product['original_price'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    <form action="add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-to-cart">🛒 Add to Cart</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Promo Banner -->
    <div class="promo-banner">
        <h2>Summer Sale!</h2>
        <p>Get up to 40% off on selected items</p>
        <a href="shop.php?filter=sale" class="btn">Shop Sale →</a>
    </div>

    <!-- Newsletter -->
    <div class="newsletter">
        <h2>Subscribe to Our Newsletter</h2>
        <p>Get exclusive offers and new arrivals straight to your inbox</p>
        <form class="newsletter-form" method="POST" action="subscribe.php">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" class="btn">Subscribe</button>
        </form>
        <div id="newsletterMessage"></div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>SoleMate</h3>
                <p>Your premium destination for quality footwear.</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="about.php">About Us</a>
                <a href="contact.php">Contact</a>
                <a href="size-guide.php">Size Guide</a>
                <a href="shipping.php">Shipping Info</a>
            </div>
            <div class="footer-section">
                <h3>Customer Service</h3>
                <a href="faq.php">FAQs</a>
                <a href="returns.php">Returns</a>
                <a href="privacy.php">Privacy Policy</a>
                <a href="terms.php">Terms & Conditions</a>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p>📧 support@solemate.com</p>
                <p>📞 (519) 555-0123</p>
                <p>📍 Windsor, ON, Canada</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 SoleMate E-Commerce. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>