<?php
/**
 * SoleMate - Order Confirmation Page
 * Displays order details after successful checkout
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireLogin();

$page_title = 'Order Confirmation - SoleMate';
$conn = getConnection();

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

// Get order details
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE order_id = ? AND user_id = ?
");
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: /user/orders.php');
    exit;
}

// Get order items
$stmt = $conn->prepare("
    SELECT * FROM order_items WHERE order_id = ?
");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="confirmation-page">
    <div class="container">
        <div class="confirmation-card">
            <div class="confirmation-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Thank You for Your Order!</h1>
            <p>Your order has been received and is being processed.</p>
            
            <div class="order-info">
                <div class="info-box">
                    <span>Order Number:</span>
                    <strong><?php echo $order['order_number']; ?></strong>
                </div>
                <div class="info-box">
                    <span>Order Date:</span>
                    <strong><?php echo date('F j, Y', strtotime($order['created_at'])); ?></strong>
                </div>
                <div class="info-box">
                    <span>Total Amount:</span>
                    <strong>$<?php echo number_format($order['total_amount'], 2); ?></strong>
                </div>
                <div class="info-box">
                    <span>Status:</span>
                    <strong class="status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></strong>
                </div>
            </div>
            
            <h2>Order Summary</h2>
            <div class="order-items">
                <?php foreach ($items as $item): ?>
                    <div class="order-item">
                        <div class="item-details">
                            <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                            <div class="item-meta">Size: <?php echo $item['size']; ?> | Quantity: <?php echo $item['quantity']; ?></div>
                        </div>
                        <div class="item-price">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="shipping-info">
                <h3>Shipping Address</h3>
                <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                <p><?php echo $order['shipping_city']; ?>, <?php echo $order['shipping_postal_code']; ?></p>
            </div>
            
            <div class="confirmation-actions">
                <a href="/user/orders.php" class="btn-primary">View All Orders</a>
                <a href="/pages/dynamic/products.php" class="btn-outline">Continue Shopping</a>
            </div>
            
            <div class="confirmation-note">
                <p>A confirmation email has been sent to your email address.</p>
                <p>You will receive tracking information once your order ships.</p>
            </div>
        </div>
    </div>
</div>

<style>
.confirmation-page {
    padding: 60px 0;
    min-height: 70vh;
}

.confirmation-card {
    max-width: 800px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
}

.confirmation-icon i {
    font-size: 80px;
    color: #22c55e;
    margin-bottom: 20px;
}

.confirmation-card h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

.order-info {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin: 30px 0;
    padding: 20px;
    background: #f8fafc;
    border-radius: 12px;
}

.info-box {
    text-align: center;
}

.info-box span {
    display: block;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 5px;
}

.order-items {
    margin: 20px 0;
    border-top: 1px solid #e2e8f0;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #e2e8f0;
}

.shipping-info {
    text-align: left;
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
    margin: 20px 0;
}

.confirmation-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin: 30px 0;
}

.confirmation-note {
    font-size: 14px;
    color: #64748b;
}

.status-pending { color: #f59e0b; }
.status-processing { color: #3b82f6; }
.status-shipped { color: #8b5cf6; }
.status-delivered { color: #22c55e; }

@media (max-width: 768px) {
    .order-info {
        grid-template-columns: repeat(2, 1fr);
    }
    .confirmation-actions {
        flex-direction: column;
    }
}
</style>

<?php include '../../includes/footer.php'; ?>