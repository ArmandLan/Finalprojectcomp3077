<?php
/**
 * SoleMate - Order Detail Page
 * Displays detailed information for a single order
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

requireLogin();

$page_title = 'Order Details - SoleMate';
$conn = getConnection();

$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Get order details
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE order_id = ? AND user_id = ?
");
$stmt->execute([$order_id, $user_id]);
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

<?php include '../includes/header.php'; ?>

<div class="order-detail-page">
    <div class="container">
        <div class="back-link">
            <a href="/user/orders.php">&larr; Back to Orders</a>
        </div>

        <div class="order-detail-card">
            <div class="order-header">
                <div>
                    <h1>Order #<?php echo $order['order_number']; ?></h1>
                    <p>Placed on <?php echo date('F j, Y \a\t g:i A', strtotime($order['created_at'])); ?></p>
                </div>
                <div class="order-status-large">
                    <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                </div>
            </div>

            <!-- Tracking Info -->
            <?php if ($order['tracking_number']): ?>
                <div class="tracking-section">
                    <h3>Tracking Information</h3>
                    <div class="tracking-card">
                        <div class="tracking-number">
                            <span>Tracking Number:</span>
                            <strong><?php echo $order['tracking_number']; ?></strong>
                        </div>
                        <button class="btn-track" onclick="trackOrder('<?php echo $order['tracking_number']; ?>')">
                            <i class="fas fa-map-marker-alt"></i> Track Order
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Order Progress -->
            <div class="order-progress">
                <h3>Order Progress</h3>
                <div class="progress-steps">
                    <div class="step <?php echo in_array($order['status'], ['pending', 'processing', 'shipped', 'delivered']) ? 'completed' : ''; ?>">
                        <div class="step-icon"><i class="fas fa-check"></i></div>
                        <span>Order Placed</span>
                    </div>
                    <div class="step <?php echo in_array($order['status'], ['processing', 'shipped', 'delivered']) ? 'completed' : ($order['status'] == 'pending' ? 'active' : ''); ?>">
                        <div class="step-icon"><i class="fas fa-cog"></i></div>
                        <span>Processing</span>
                    </div>
                    <div class="step <?php echo in_array($order['status'], ['shipped', 'delivered']) ? 'completed' : ($order['status'] == 'processing' ? 'active' : ''); ?>">
                        <div class="step-icon"><i class="fas fa-truck"></i></div>
                        <span>Shipped</span>
                    </div>
                    <div class="step <?php echo $order['status'] == 'delivered' ? 'completed' : ($order['status'] == 'shipped' ? 'active' : ''); ?>">
                        <div class="step-icon"><i class="fas fa-home"></i></div>
                        <span>Delivered</span>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="order-items-section">
                <h3>Order Items</h3>
                <div class="order-items">
                    <?php foreach ($items as $item): ?>
                        <div class="order-item">
                            <div class="item-image">
                                <img src="<?php echo $item['product_image'] ?: 'https://via.placeholder.com/80x80'; ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                            </div>
                            <div class="item-details">
                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                <div class="item-meta">Size: <?php echo $item['size']; ?> | Quantity: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div class="item-price">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="order-summary-section">
                <div class="summary-grid">
                    <div class="shipping-info">
                        <h3>Shipping Address</h3>
                        <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                        <p><?php echo $order['shipping_city']; ?>, <?php echo $order['shipping_postal_code']; ?></p>
                    </div>
                    
                    <div class="payment-info">
                        <h3>Payment Information</h3>
                        <p><strong>Method:</strong> <?php echo ucfirst($order['payment_method']); ?></p>
                        <p><strong>Status:</strong> <span class="payment-status">Paid</span></p>
                    </div>
                </div>

                <div class="order-totals">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>$<?php echo number_format($order['subtotal'], 2); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Shipping:</span>
                        <span>$<?php echo number_format($order['shipping_cost'], 2); ?></span>
                    </div>
                    <div class="total-row">
                        <span>Tax:</span>
                        <span>$<?php echo number_format($order['tax_amount'], 2); ?></span>
                    </div>
                    <div class="total-row grand-total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
            </div>

            <!-- Order Actions -->
            <div class="order-actions-section">
                <?php if ($order['status'] == 'delivered'): ?>
                    <button class="btn-primary" onclick="reorder(<?php echo $order['order_id']; ?>)">
                        <i class="fas fa-redo"></i> Reorder Items
                    </button>
                <?php endif; ?>
                
                <?php if ($order['status'] == 'pending'): ?>
                    <button class="btn-outline" onclick="cancelOrder(<?php echo $order['order_id']; ?>)">
                        <i class="fas fa-times"></i> Cancel Order
                    </button>
                <?php endif; ?>
                
                <button class="btn-outline" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Order
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.order-detail-page {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.back-link {
    margin-bottom: 20px;
}

.back-link a {
    color: #3b82f6;
    text-decoration: none;
}

.order-detail-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 25px;
}

.order-header h1 {
    font-size: 24px;
    margin-bottom: 5px;
}

.order-header p {
    color: #64748b;
}

.tracking-section {
    margin-bottom: 25px;
}

.tracking-section h3,
.order-progress h3,
.order-items-section h3,
.order-summary-section h3 {
    font-size: 18px;
    margin-bottom: 15px;
}

.tracking-card {
    background: #f8fafc;
    padding: 15px;
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
}

.btn-track {
    padding: 8px 16px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* Progress Steps */
.progress-steps {
    display: flex;
    justify-content: space-between;
    margin-bottom: 30px;
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
}

.step {
    text-align: center;
    flex: 1;
    position: relative;
}

.step-icon {
    width: 40px;
    height: 40px;
    background: #e2e8f0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: #94a3b8;
}

.step.completed .step-icon {
    background: #22c55e;
    color: white;
}

.step.active .step-icon {
    background: #3b82f6;
    color: white;
}

.step span {
    font-size: 12px;
    color: #64748b;
}

/* Order Items */
.order-items {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    overflow: hidden;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 15px;
    border-bottom: 1px solid #e2e8f0;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details {
    flex: 1;
}

.item-details h4 {
    margin-bottom: 5px;
}

.item-meta {
    font-size: 12px;
    color: #64748b;
}

.item-price {
    font-weight: 600;
}

/* Summary */
.summary-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 25px;
    padding-bottom: 25px;
    border-bottom: 1px solid #e2e8f0;
}

.order-totals {
    max-width: 300px;
    margin-left: auto;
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
    margin-top: 8px;
    padding-top: 12px;
}

.order-actions-section {
    display: flex;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #e2e8f0;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    .progress-steps {
        flex-wrap: wrap;
        gap: 15px;
    }
    .step {
        flex: none;
        width: calc(50% - 15px);
    }
    .summary-grid {
        grid-template-columns: 1fr;
    }
    .order-item {
        flex-wrap: wrap;
    }
}
</style>

<script>
function reorder(orderId) {
    fetch('/api/reorder-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: orderId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.href = '/pages/dynamic/cart.php';
        } else {
            alert('Failed to reorder. Please try again.');
        }
    });
}

function cancelOrder(orderId) {
    if (confirm('Are you sure you want to cancel this order?')) {
        fetch('/api/cancel-order.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ order_id: orderId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Failed to cancel order');
            }
        });
    }
}

function trackOrder(trackingNumber) {
    window.open(`https://www.canadapost.ca/trackweb/en#/details/${trackingNumber}`, '_blank');
}
</script>

<?php include '../includes/footer.php'; ?>