<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$page_title = 'Shopping Cart - SoleMate';
$conn = getConnection();

// Get cart ID
$cart_id = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT cart_id FROM carts WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart = $stmt->fetch();
    if ($cart) $cart_id = $cart['cart_id'];
} elseif (isset($_COOKIE['session_id'])) {
    $stmt = $conn->prepare("SELECT cart_id FROM carts WHERE session_id = ?");
    $stmt->execute([$_COOKIE['session_id']]);
    $cart = $stmt->fetch();
    if ($cart) $cart_id = $cart['cart_id'];
}

// Get cart items
$cart_items = [];
$subtotal = 0;
if ($cart_id) {
    $stmt = $conn->prepare("
        SELECT ci.*, p.name, p.image_main, p.price, p.sale_price
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.product_id
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cart_id]);
    $cart_items = $stmt->fetchAll();
    
    foreach ($cart_items as $item) {
        $price = $item['sale_price'] ?: $item['price'];
        $subtotal += $price * $item['quantity'];
    }
}

$shipping = $subtotal > 50 ? 0 : 9.99;
$tax = $subtotal * 0.13;
$total = $subtotal + $shipping + $tax;
?>

<?php include '../../includes/header.php'; ?>

<div class="cart-page">
    <div class="container">
        <h1>Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart fa-4x"></i>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added anything to your cart yet.</p>
                <a href="/pages/dynamic/products.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="cart-layout">
                <div class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): 
                                $price = $item['sale_price'] ?: $item['price'];
                                $item_subtotal = $price * $item['quantity'];
                            ?>
                            <tr>
                                <td class="cart-product">
                                    <div class="cart-product-image">
                                        <img src="<?php echo $item['image_main'] ?: 'https://via.placeholder.com/80x80'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    </div>
                                    <div class="cart-product-info">
                                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                        <div class="cart-product-size">Size: <?php echo $item['size']; ?></div>
                                    </div>
                                </td>
                                <td>$<?php echo number_format($price, 2); ?></td>
                                <td>
                                    <input type="number" class="cart-qty" value="<?php echo $item['quantity']; ?>" 
                                           min="1" max="10" data-item-id="<?php echo $item['cart_item_id']; ?>"
                                           onchange="updateQuantity(this)">
                                </td>
                                <td>$<?php echo number_format($item_subtotal, 2); ?></td>
                                <td><button class="remove-item" onclick="removeItem(<?php echo $item['cart_item_id']; ?>)"><i class="fas fa-trash"></i></button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div class="cart-actions">
                        <a href="/pages/dynamic/products.php" class="btn-outline">Continue Shopping</a>
                        <button class="btn-outline" onclick="clearCart()">Clear Cart</button>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo $shipping == 0 ? 'Free' : '$' . number_format($shipping, 2); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (13%):</span>
                        <span>$<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    <a href="/pages/dynamic/checkout.php" class="btn-checkout">Proceed to Checkout</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.cart-page {
    padding: 40px 0;
}
.cart-page h1 {
    margin-bottom: 30px;
}
.empty-cart {
    text-align: center;
    padding: 60px;
}
.empty-cart i {
    color: #cbd5e1;
    margin-bottom: 20px;
}
.empty-cart h2 {
    margin-bottom: 10px;
}
.empty-cart p {
    margin-bottom: 20px;
    color: #64748b;
}
.cart-layout {
    display: grid;
    grid-template-columns: 1fr 350px;
    gap: 40px;
}
.cart-table {
    width: 100%;
    border-collapse: collapse;
}
.cart-table th,
.cart-table td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.cart-product {
    display: flex;
    gap: 15px;
    align-items: center;
}
.cart-product-image img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}
.cart-product-info h4 {
    margin-bottom: 5