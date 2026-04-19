<?php
/**
 * SoleMate - Checkout Page
 * Collects shipping info and processes order
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

// Require login for checkout
requireLogin();

$page_title = 'Checkout - SoleMate';
$conn = getConnection();

// Get cart items
$cart_id = null;
$stmt = $conn->prepare("SELECT cart_id FROM carts WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$cart = $stmt->fetch();
if ($cart) $cart_id = $cart['cart_id'];

$cart_items = [];
$subtotal = 0;
if ($cart_id) {
    $stmt = $conn->prepare("
        SELECT ci.*, p.name, p.sku, p.image_main, p.price, p.sale_price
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

if (empty($cart_items)) {
    header('Location: /pages/dynamic/cart.php');
    exit;
}

$shipping = $subtotal > 50 ? 0 : 9.99;
$tax = $subtotal * 0.13;
$total = $subtotal + $shipping + $tax;

// Get user info for pre-fill
$user = getCurrentUser();
?>

<?php include '../../includes/header.php'; ?>

<div class="checkout-page">
    <div class="container">
        <h1>Checkout</h1>
        
        <div class="checkout-layout">
            <!-- Checkout Form -->
            <div class="checkout-form">
                <form id="checkoutForm" method="POST" action="/api/checkout-api.php">
                    <div class="form-section">
                        <h2>Shipping Information</h2>
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name *</label>
                                <input type="text" name="first_name" id="first_name" required value="<?php echo htmlspecialchars(explode(' ', $user['full_name'])[0] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label>Last Name *</label>
                                <input type="text" name="last_name" id="last_name" required value="<?php echo htmlspecialchars(explode(' ', $user['full_name'])[1] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" id="phone" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Street Address *</label>
                            <input type="text" name="address" id="address" required value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>City *</label>
                                <input type="text" name="city" id="city" required>
                            </div>
                            <div class="form-group">
                                <label>Postal Code *</label>
                                <input type="text" name="postal_code" id="postal_code" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Province *</label>
                            <select name="province" id="province" required>
                                <option value="">Select Province</option>
                                <option value="ON">Ontario</option>
                                <option value="QC">Quebec</option>
                                <option value="BC">British Columbia</option>
                                <option value="AB">Alberta</option>
                                <option value="MB">Manitoba</option>
                                <option value="SK">Saskatchewan</option>
                                <option value="NS">Nova Scotia</option>
                                <option value="NB">New Brunswick</option>
                                <option value="NL">Newfoundland</option>
                                <option value="PE">Prince Edward Island</option>
                                <option value="NT">Northwest Territories</option>
                                <option value="YT">Yukon</option>
                                <option value="NU">Nunavut</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2>Payment Method</h2>
                        <div class="payment-methods">
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="credit_card" checked>
                                <i class="fab fa-cc-visa"></i> Credit Card
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="paypal">
                                <i class="fab fa-paypal"></i> PayPal
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="interac">
                                <i class="fas fa-university"></i> Interac e-Transfer
                            </label>
                        </div>
                        
                        <div id="creditCardFields" class="credit-card-fields">
                            <div class="form-group">
                                <label>Card Number</label>
                                <input type="text" name="card_number" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Expiry Date</label>
                                    <input type="text" name="expiry" placeholder="MM/YY">
                                </div>
                                <div class="form-group">
                                    <label>CVV</label>
                                    <input type="text" name="cvv" placeholder="123">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h2>Order Notes (Optional)</h2>
                        <textarea name="notes" rows="3" placeholder="Special instructions or notes about your order..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-place-order">Place Order</button>
                </form>
            </div>
            
            <!-- Order Summary -->
            <div class="order-summary">
                <h2>Your Order</h2>
                <?php foreach ($cart_items as $item): 
                    $price = $item['sale_price'] ?: $item['price'];
                ?>
                    <div class="order-item">
                        <div class="order-item-image">
                            <img src="<?php echo $item['image_main'] ?: 'https://via.placeholder.com/60x60'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="order-item-details">
                            <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                            <div class="order-item-meta">Size: <?php echo $item['size']; ?> | Qty: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div class="order-item-price">$<?php echo number_format($price * $item['quantity'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
                
                <div class="order-totals">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Shipping:</span>
                        <span><?php echo $shipping == 0 ? 'Free' : '$' . number_format($shipping, 2); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Tax (13%):</span>
                        <span>$<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.checkout-page {
    padding: 60px 0;
}

.checkout-page h1 {
    font-size: 32px;
    margin-bottom: 30px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 40px;
}

.form-section {
    background: #f8fafc;
    padding: 25px;
    border-radius: 16px;
    margin-bottom: 25px;
}

.form-section h2 {
    font-size: 20px;
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group input,
.form-group select,
textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.payment-methods {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.payment-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}

.credit-card-fields {
    display: block;
}

.btn-place-order {
    width: 100%;
    padding: 15px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.order-summary {
    background: #f8fafc;
    padding: 25px;
    border-radius: 16px;
    position: sticky;
    top: 100px;
}

.order-item {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #e2e8f0;
}

.order-item-image img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.order-item-details {
    flex: 1;
}

.order-item-details h4 {
    font-size: 14px;
    margin-bottom: 5px;
}

.order-item-meta {
    font-size: 12px;
    color: #64748b;
}

.order-totals {
    margin-top: 20px;
    padding-top: 20px;
}

.total-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
}

.grand-total {
    font-size: 18px;
    font-weight: bold;
    border-top: 1px solid #e2e8f0;
    margin-top: 10px;
    padding-top: 15px;
}

@media (max-width: 768px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        first_name: document.getElementById('first_name').value,
        last_name: document.getElementById('last_name').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        city: document.getElementById('city').value,
        postal_code: document.getElementById('postal_code').value,
        province: document.getElementById('province').value,
        payment_method: document.querySelector('input[name="payment_method"]:checked').value,
        notes: document.querySelector('textarea[name="notes"]').value
    };
    
    fetch('/api/checkout-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/pages/dynamic/order-confirm.php?order_id=' + data.order_id;
        } else {
            alert(data.message || 'Checkout failed. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    });
});
</script>

<?php include '../../includes/footer.php'; ?>