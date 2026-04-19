<?php
/**
 * SoleMate - User Dashboard
 * Displays user account overview, recent orders, and quick actions
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

// Require user to be logged in
requireLogin();

$page_title = 'My Dashboard - SoleMate';
$conn = getConnection();

$user_id = $_SESSION['user_id'];

// Get user info
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get recent orders (last 5)
$stmt = $conn->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$recent_orders = $stmt->fetchAll();

// Get wishlist count
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM wishlist WHERE user_id = ?");
$stmt->execute([$user_id]);
$wishlist_count = $stmt->fetch()['count'];

// Get cart count
$stmt = $conn->prepare("
    SELECT SUM(ci.quantity) as count 
    FROM cart_items ci 
    JOIN carts c ON ci.cart_id = c.cart_id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_count = $stmt->fetch()['count'] ?? 0;

// Get total orders and spent amount
$stmt = $conn->prepare("
    SELECT 
        COUNT(*) as total_orders,
        SUM(total_amount) as total_spent
    FROM orders 
    WHERE user_id = ? AND status != 'cancelled'
");
$stmt->execute([$user_id]);
$order_stats = $stmt->fetch();
?>

<?php include '../includes/header.php'; ?>

<div class="user-dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>My Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($user['full_name']); ?>!</p>
        </div>

        <div class="dashboard-layout">
            <!-- Sidebar -->
            <aside class="dashboard-sidebar">
                <div class="user-avatar">
                    <i class="fas fa-user-circle fa-3x"></i>
                    <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <nav class="dashboard-nav">
                    <a href="/user/dashboard.php" class="active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="/user/orders.php">
                        <i class="fas fa-shopping-bag"></i> My Orders
                    </a>
                    <a href="/user/wishlist.php">
                        <i class="fas fa-heart"></i> Wishlist
                        <?php if ($wishlist_count > 0): ?>
                            <span class="badge"><?php echo $wishlist_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="/user/profile.php">
                        <i class="fas fa-user-edit"></i> Profile Settings
                    </a>
                    <a href="/user/change-password.php">
                        <i class="fas fa-lock"></i> Change Password
                    </a>
                    <a href="/pages/dynamic/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="dashboard-content">
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $cart_count; ?></h3>
                            <p>Items in Cart</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-truck"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $order_stats['total_orders'] ?? 0; ?></h3>
                            <p>Orders Placed</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="stat-info">
                            <h3>$<?php echo number_format($order_stats['total_spent'] ?? 0, 2); ?></h3>
                            <p>Total Spent</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $wishlist_count; ?></h3>
                            <p>Wishlist Items</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="recent-orders">
                    <div class="section-header">
                        <h2>Recent Orders</h2>
                        <a href="/user/orders.php" class="view-all">View All →</a>
                    </div>
                    
                    <?php if (empty($recent_orders)): ?>
                        <div class="empty-state">
                            <i class="fas fa-shopping-bag fa-3x"></i>
                            <p>You haven't placed any orders yet.</p>
                            <a href="/pages/dynamic/products.php" class="btn-primary">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <table class="orders-table">
                            <thead>
                                <tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><?php echo $order['order_number']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                        <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                                        <td><a href="/user/order-detail.php?id=<?php echo $order['order_id']; ?>" class="btn-sm">View</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <!-- Quick Links -->
                <div class="quick-links">
                    <div class="section-header">
                        <h2>Quick Actions</h2>
                    </div>
                    <div class="quick-grid">
                        <a href="/pages/dynamic/products.php" class="quick-card">
                            <i class="fas fa-search"></i>
                            <span>Continue Shopping</span>
                        </a>
                        <a href="/user/wishlist.php" class="quick-card">
                            <i class="fas fa-heart"></i>
                            <span>View Wishlist</span>
                        </a>
                        <a href="/pages/dynamic/cart.php" class="quick-card">
                            <i class="fas fa-shopping-cart"></i>
                            <span>View Cart</span>
                        </a>
                        <a href="/user/profile.php" class="quick-card">
                            <i class="fas fa-user-edit"></i>
                            <span>Update Profile</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.user-dashboard {
    padding: 40px 0;
    background: #f8fafc;
    min-height: 80vh;
}

.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-header h1 {
    font-size: 32px;
    color: #1e293b;
}

.dashboard-header p {
    color: #64748b;
}

.dashboard-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
}

/* Sidebar */
.dashboard-sidebar {
    background: white;
    border-radius: 16px;
    padding: 25px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    height: fit-content;
    position: sticky;
    top: 100px;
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

.user-avatar p {
    font-size: 14px;
    color: #64748b;
}

.dashboard-nav {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.dashboard-nav a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    color: #64748b;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s;
}

.dashboard-nav a:hover,
.dashboard-nav a.active {
    background: #eff6ff;
    color: #3b82f6;
}

.dashboard-nav a .badge {
    background: #3b82f6;
    color: white;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 12px;
    margin-left: auto;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.stat-icon {
    width: 50px;
    height: 50px;
    background: #eff6ff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon i {
    font-size: 24px;
    color: #3b82f6;
}

.stat-info h3 {
    font-size: 24px;
    font-weight: bold;
    color: #1e293b;
}

.stat-info p {
    font-size: 14px;
    color: #64748b;
}

/* Recent Orders */
.recent-orders {
    background: white;
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.section-header h2 {
    font-size: 20px;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th,
.orders-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}

.orders-table th {
    background: #f8fafc;
    font-weight: 600;
}

.status-badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
}

.status-pending { background: #fef3c7; color: #d97706; }
.status-processing { background: #dbeafe; color: #2563eb; }
.status-shipped { background: #e0e7ff; color: #4338ca; }
.status-delivered { background: #d1fae5; color: #059669; }
.status-cancelled { background: #fee2e2; color: #dc2626; }

.btn-sm {
    padding: 5px 12px;
    background: #f1f5f9;
    color: #1e293b;
    text-decoration: none;
    border-radius: 6px;
    font-size: 12px;
}

/* Quick Links */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
}

.quick-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    text-decoration: none;
    color: #1e293b;
    transition: all 0.3s;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.quick-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
}

.quick-card i {
    font-size: 24px;
    color: #3b82f6;
    margin-bottom: 10px;
    display: block;
}

.empty-state {
    text-align: center;
    padding: 40px;
}

.empty-state i {
    color: #cbd5e1;
    margin-bottom: 15px;
}

/* Responsive */
@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .quick-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .dashboard-layout {
        grid-template-columns: 1fr;
    }
    .dashboard-sidebar {
        position: static;
    }
    .orders-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<?php include '../includes/footer.php'; ?>