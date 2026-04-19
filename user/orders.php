<?php
/**
 * SoleMate - Order History Page
 * Displays all user orders with filtering options
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

requireLogin();

$page_title = 'My Orders - SoleMate';
$conn = getConnection();

$user_id = $_SESSION['user_id'];
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build query
$sql = "SELECT * FROM orders WHERE user_id = ?";
$params = [$user_id];

if ($status_filter !== 'all') {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="orders-page">
    <div class="container">
        <div class="page-header">
            <h1>My Orders</h1>
            <p>View and track all your orders</p>
        </div>

        <div class="orders-layout">
            <!-- Sidebar -->
            <aside class="orders-sidebar">
                <div class="filter-section">
                    <h3>Filter by Status</h3>
                    <ul>
                        <li><a href="?status=all" class="<?php echo $status_filter == 'all' ? 'active' : ''; ?>">All Orders</a></li>
                        <li><a href="?status=pending" class="<?php echo $status_filter == 'pending' ? 'active' : ''; ?>">Pending</a></li>
                        <li><a href="?status=processing" class="<?php echo $status_filter == 'processing' ? 'active' : ''; ?>">Processing</a></li>
                        <li><a href="?status=shipped" class="<?php echo $status_filter == 'shipped' ? 'active' : ''; ?>">Shipped</a></li>
                        <li><a href="?status=delivered" class="<?php echo $status_filter == 'delivered' ? 'active' : ''; ?>">Delivered</a></li>
                        <li><a href="?status=cancelled" class="<?php echo $status_filter == 'cancelled' ? 'active' : ''; ?>">Cancelled</a></li>
                    </ul>
                </div>
            </aside>

            <!-- Orders List -->
            <div class="orders-content">
                <?php if (empty($orders)): ?>
                    <div class="empty-state">
                        <i class="fas fa-shopping-bag fa-4x"></i>
                        <h3>No orders found</h3>
                        <p>You haven't placed any orders yet.</p>
                        <a href="/pages/dynamic/products.php" class="btn-primary">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div class="order-info">
                                        <span class="order-number">Order #<?php echo $order['order_number']; ?></span>
                                        <span class="order-date">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></span>
                                    </div>
                                    <div class="order-status">
                                        <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
                                    </div>
                                </div>
                                
                                <div class="order-body">
                                    <div class="order-details">
                                        <div class="detail-item">
                                            <span class="label">Total Amount:</span>
                                            <span class="value">$<?php echo number_format($order['total_amount'], 2); ?></span>
                                        </div>
                                        <div class="detail-item">
                                            <span class="label">Payment Method:</span>
                                            <span class="value"><?php echo ucfirst($order['payment_method']); ?></span>
                                        </div>
                                        <?php if ($order['tracking_number']): ?>
                                            <div class="detail-item">
                                                <span class="label">Tracking Number:</span>
                                                <span class="value"><?php echo $order['tracking_number']; ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="order-actions">
                                        <a href="/user/order-detail.php?id=<?php echo $order['order_id']; ?>" class="btn-outline-sm">View Details</a>
                                        <?php if ($order['status'] == 'delivered'): ?>
                                            <button class="btn-outline-sm" onclick="reorder(<?php echo $order['order_id']; ?>)">Reorder</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.orders-page {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.page-header {
    margin-bottom: 30px;
}

.page-header h1 {
    font-size: 32px;
    color: #1e293b;
}

.page-header p {
    color: #64748b;
}

.orders-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 30px;
}

/* Sidebar */
.orders-sidebar {
    background: white;
    border-radius: 16px;
    padding: 20px;
    height: fit-content;
}

.filter-section h3 {
    font-size: 16px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}

.filter-section ul {
    list-style: none;
}

.filter-section li {
    margin-bottom: 10px;
}

.filter-section a {
    display: block;
    padding: 8px 12px;
    color: #64748b;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.3s;
}

.filter-section a:hover,
.filter-section a.active {
    background: #eff6ff;
    color: #3b82f6;
}

/* Orders List */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.order-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
    margin-bottom: 15px;
}

.order-number {
    font-weight: 600;
    color: #1e293b;
}

.order-date {
    font-size: 14px;
    color: #64748b;
    margin-left: 15px;
}

.order-body {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.order-details {
    display: flex;
    gap: 30px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-item .label {
    font-size: 12px;
    color: #64748b;
}

.detail-item .value {
    font-weight: 500;
    color: #1e293b;
}

.order-actions {
    display: flex;
    gap: 10px;
}

.btn-outline-sm {
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    background: white;
    color: #1e293b;
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
}

.btn-outline-sm:hover {
    border-color: #3b82f6;
    color: #3b82f6;
}

.empty-state {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 16px;
}

.empty-state i {
    color: #cbd5e1;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .orders-layout {
        grid-template-columns: 1fr;
    }
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .order-body {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-details {
        flex-wrap: wrap;
        gap: 15px;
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
</script>

<?php include '../includes/footer.php'; ?>