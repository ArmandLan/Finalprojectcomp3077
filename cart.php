<?php
session_start();
require_once 'config/database.php';

$cart_items = [];
$total = 0;

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    
    $query = "SELECT c.*, p.name, p.brand, p.price, p.image 
              FROM cart c 
              JOIN products p ON c.product_id = p.id 
              WHERE c.user_id = $user_id";
    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
} elseif (isset($_SESSION['temp_cart']) && !empty($_SESSION['temp_cart'])) {
    // Handle session cart
    $product_ids = implode(',', array_keys($_SESSION['temp_cart']));
    $query = "SELECT * FROM products WHERE id IN ($product_ids)";
    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $row['quantity'] = $_SESSION['temp_cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | SoleMate</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .cart-container { max-width: 1200px; margin: 3rem auto; padding: 0 2rem; }
        .cart-header { display: grid; grid-template-columns: 3fr 1fr 1fr 1fr; background: #f8f9fa; padding: 1rem; font-weight: bold; border-radius: 5px; margin-bottom: 1rem; }
        .cart-item { display: grid; grid-template-columns: 3fr 1fr 1fr 1fr; align-items: center; padding: 1rem; border-bottom: 1px solid #eee; }
        .cart-item-product { display: flex; gap: 1rem; align-items: center; }
        .cart-item-product img { width: 80px; height: 80px; object-fit: cover; border-radius: 5px; }
        .quantity-input { width: 60px; padding: 5px; text-align: center; border: 1px solid #ddd; border-radius: 5px; }
        .remove-btn { background: #ff6b6b; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        .cart-summary { background: #f8f9fa; padding: 1.5rem; border-radius: 10px; margin-top: 2rem; text-align: right; }
        .cart-total { font-size: 1.5rem; font-weight: bold; color: #e94560; }
        .empty-cart { text-align: center; padding: 3rem; }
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
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="account.php">👤 <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Account'); ?></a>
            <?php else: ?>
                <a href="login.php">👤 Login</a>
            <?php endif; ?>
        </div>
    </nav>
    
    <div class="categories">
        <a href="index.php">Home</a>
        <a href="shop.php">Shop All</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>
    
    <div class="cart-container">
        <h1>Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Add some shoes to your cart!</p>
                <a href="shop.php" class="btn">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-header">
                <div>Product</div>
                <div>Price</div>
                <div>Quantity</div>
                <div>Total</div>
            </div>
            
            <?php foreach ($cart_items as $item): ?>
            <div class="cart-item">
                <div class="cart-item-product">
                    <img src="assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div>
                        <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                        <small><?php echo htmlspecialchars($item['brand']); ?></small>
                    </div>
                </div>
                <div>$<?php echo number_format($item['price'], 2); ?></div>
                <div>
                    <form action="update_cart.php" method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <input type="number" name="quantity" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" onchange="this.form.submit()">
                    </form>
                </div>
                <div>
                    $<?php echo number_format($item['subtotal'], 2); ?>
                    <form action="remove_from_cart.php" method="POST" style="display: inline;">
                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                        <button type="submit" class="remove-btn">Remove</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
            
            <div class="cart-summary">
                <h3>Order Summary</h3>
                <p>Subtotal: <strong>$<?php echo number_format($total, 2); ?></strong></p>
                <p>Shipping: <strong>Free</strong></p>
                <p class="cart-total">Total: $<?php echo number_format($total, 2); ?></p>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
                <a href="shop.php" class="btn" style="background: #4CAF50; margin-left: 1rem;">Continue Shopping</a>
            </div>
        <?php endif; ?>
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