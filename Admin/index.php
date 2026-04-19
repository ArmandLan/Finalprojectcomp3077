<?php
/**
 * SoleMate - Admin Dashboard
 * Overview of store statistics, recent orders, and low stock alerts
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

// Require admin privileges
requireAdmin();

$page_title = 'Admin Dashboard - SoleMate';
$conn = getConnection();

// Get dashboard statistics
$stats = [];

// Total products
$stmt = $conn->query("SELECT COUNT(*) as count FROM products");
$stats['products'] = $stmt->fetch()['count'];

// Total orders
$stmt = $conn->query("SELECT COUNT(*) as count FROM orders");
$stats['orders'] = $stmt->fetch()['count'];

// Total users
$stmt = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['users'] = $stmt->fetch()['count'];

// Total revenue (paid orders)
$stmt = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'paid'");
$stats['revenue'] = $stmt->fetch()['total'] ?? 0;

// Pending orders
$stmt = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'");
$stats['pending_orders'] = $stmt->fetch()['count'];

// Low stock products (quantity < 10)
$stmt = $conn->query("
    SELECT COUNT(DISTINCT p.product_id) as count 
    FROM products p 
    JOIN product_sizes ps ON p.product_id = ps.product_id 
    WHERE ps.quantity < 10
");
$stats['low_stock'] = $stmt->fetch()['count'];

// Recent orders (last 5)
$stmt = $conn->query("
    SELECT o.*, u.full_name as customer_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.user_id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");
$recent_orders = $stmt->fetchAll();

// Low stock products list
$stmt = $conn->query("
    SELECT p.product_id, p.name, p.sku, ps.size_value, ps.quantity 
    FROM product_sizes ps 
    JOIN products p ON ps.product_id = p.product_id 
    WHERE ps.quantity < 10 
    ORDER BY ps.quantity ASC 
    LIMIT 10
");
$low_stock_products = $stmt->fetchAll();

// Get monthly sales for chart
$stmt = $conn->query("
    SELECT 
        DATE_FORMAT(created_at, '%Y-%m') as month,
        SUM(total_amount) as total
    FROM orders 
    WHERE payment_status = 'paid' 
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month DESC
    LIMIT 6
");
$monthly_sales = $stmt->fetchAll();
$months = array_reverse(array_column($monthly_sales, 'month'));
$sales_data = array_reverse(array_column($monthly_sales, 'total'));
?>

<?php include '../includes/header.php'; ?>

<div class="admin-container">
    <div class="admin-sidebar">
        <div class="admin-logo">
            <h2>SoleMate Admin</h2>
        </div>
        <nav class="admin-nav">
            <a href="/admin/" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="/admin/products/list.php"><i class="fas fa-shoe-prints"></i> Products</a>
            <a href="/admin/orders/list.php"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="/admin/users/list.php"><i class="fas fa-users"></i> Users</a>
            <a href="/admin/categories/list.php"><i class="fas fa-tags"></i> Categories</a>
            <a href="/admin/reviews/moderate.php"><i class="fas fa-star"></i> Reviews</a>
            <a href="/admin/templates/settings.php"><i class="fas fa-palette"></i> Templates</a>
            <a href="/admin/monitor/status.php"><i class="fas fa-chart-line"></i> Monitor</a>
        </nav>
    </div>
    
    <div class="admin-content">
        <div class="admin-header">
            <h1>Dashboard</h1>
            <div class="admin-user">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="/pages/dynamic/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shoe-prints"></i></div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['products']); ?></h3>
                    <p>Total Products</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['orders']); ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <h3><?php echo number_format($stats['users']); ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <h3>$<?php echo number_format($stats['revenue'], 2); ?></h3>
                    <p>Total Revenue</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['pending_orders']; ?></h3>
                    <p>Pending Orders</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-info">
                    <h3><?php echo $stats['low_stock']; ?></h3>
                    <p>Low Stock Items</p>
                </div>
            </div>
        </div>
        
        <!-- Charts Row -->
        <div class="charts-row">
            <div class="chart-card">
                <div class="card-header">
                    <h3>Monthly Sales</h3>
                </div>
                <canvas id="salesChart" height="250"></canvas>
            </div>
        </div>
        
        <div class="admin-grid">
            <!-- Recent Orders -->
            <div class="admin-card">
                <div class="card-header">
                    <h3>Recent Orders</h3>
                    <a href="/admin/orders/list.php" class="btn-sm">View All</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr><th>Order #</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td><?php echo $order['order_number']; ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></td>
                            <td><a href="/admin/orders/view.php?id=<?php echo $order['order_id']; ?>" class="btn-icon"><i class="fas fa-eye"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recent_orders)): ?>
                            <tr><td colspan="6" class="text-center">No orders found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Low Stock Alerts -->
            <div class="admin-card">
                <div class="card-header">
                    <h3>Low Stock Alerts</h3>
                    <a href="/admin/products/list.php?filter=lowstock" class="btn-sm">View All</a>
                </div>
                <table class="admin-table">
                    <thead>
                        <tr><th>Product</th><th>SKU</th><th>Size</th><th>Stock</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($low_stock_products as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['sku']; ?></td>
                            <td><?php echo $item['size_value']; ?></td>
                            <td class="stock-low"><?php echo $item['quantity']; ?></td>
                            <td><a href="/admin/products/edit.php?id=<?php echo $item['product_id']; ?>" class="btn-icon"><i class="fas fa-edit"></i></a></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($low_stock_products)): ?>
                            <tr><td colspan="5" class="text-center">All products have sufficient stock</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.admin-container {
    display: flex;
    min-height: 100vh;
    background: #f1f5f9;
}
.admin-sidebar {
    width: 260px;
    background: #1e293b;
    color: white;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}
.admin-logo {
    padding: 25px;
    border-bottom: 1px solid #334155;
    margin-bottom: 20px;
}
.admin-logo h2 {
    font-size: 20px;
    text-align: center;
}
.admin-nav {
    display: flex;
    flex-direction: column;
}
.admin-nav a {
    padding: 12px 25px;
    color: #94a3b8;
    text-decoration: none;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 12px;
}
.admin-nav a:hover,
.admin-nav a.active {
    background: #334155;
    color: white;
}
.admin-content {
    flex: 1;
    margin-left: 260px;
    padding: 20px;
}
.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}
.admin-header h1 {
    font-size: 28px;
    color: #1e293b;
}
.admin-user {
    display: flex;
    align-items: center;
    gap: 15px;
}
.btn-logout {
    background: #ef4444;
    color: white;
    padding: 8px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
}
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}
.stat-card {
    background: white;
    border-radius: 12px;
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
.charts-row {
    margin-bottom: 30px;
}
.chart-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
}
.admin-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
}
.admin-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.admin-table {
    width: 100%;
    border-collapse: collapse;
}
.admin-table th,
.admin-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.admin-table th {
    background: #f8fafc;
    font-weight: 600;
}
.btn-sm {
    padding: 5px 12px;
    background: #f1f5f9;
    color: #1e293b;
    text-decoration: none;
    border-radius: 6px;
    font-size: 12px;
}
.btn-icon {
    background: none;
    border: none;
    cursor: pointer;
    color: #64748b;
}
.btn-icon:hover {
    color: #3b82f6;
}
.status-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
}
.status-pending { background: #fef3c7; color: #d97706; }
.status-processing { background: #dbeafe; color: #2563eb; }
.status-shipped { background: #e0e7ff; color: #4338ca; }
.status-delivered { background: #d1fae5; color: #059669; }
.status-cancelled { background: #fee2e2; color: #dc2626; }
.stock-low { color: #dc2626; font-weight: bold; }
.text-center { text-align: center; padding: 40px; }
@media (max-width: 1024px) {
    .admin-grid { grid-template-columns: 1fr; }
}
@media (max-width: 768px) {
    .admin-sidebar { width: 200px; }
    .admin-content { margin-left: 200px; }
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($months); ?>,
        datasets: [{
            label: 'Sales ($)',
            data: <?php echo json_encode($sales_data); ?>,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, maintainAspectRatio: true }
});
</script>

<?php include '../includes/footer.php'; ?>