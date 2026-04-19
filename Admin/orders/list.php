<?php
/**
 * SoleMate - Admin Order List
 * View and manage all customer orders
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Manage Orders - SoleMate';
$conn = getConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Status filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build query
$where_clause = "";
$params = [];

if ($status_filter !== 'all') {
    $where_clause = "WHERE o.status = ?";
    $params[] = $status_filter;
}

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM orders o $where_clause";
$stmt = $conn->prepare($count_sql);
$stmt->execute($params);
$total_orders = $stmt->fetch()['total'];
$total_pages = ceil($total_orders / $per_page);

// Get orders
$sql = "
    SELECT o.*, u.full_name as customer_name, u.email as customer_email
    FROM orders o
    JOIN users u ON o.user_id = u.user_id
    $where_clause
    ORDER BY o.created_at DESC
    LIMIT $offset, $per_page
";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$orders = $stmt->fetchAll();

// Get status counts for filters
$status_counts = [];
$statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
foreach ($statuses as $status) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM orders WHERE status = ?");
    $stmt->execute([$status]);
    $status_counts[$status] = $stmt->fetch()['count'];
}
$total_count = array_sum($status_counts);
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Manage Orders</h1>
    </div>
    
    <!-- Status Filters -->
    <div class="filters-bar">
        <div class="status-filters">
            <a href="?status=all" class="status-filter <?php echo $status_filter == 'all' ? 'active' : ''; ?>">
                All Orders <span class="count"><?php echo $total_count; ?></span>
            </a>
            <?php foreach ($statuses as $status): ?>
                <a href="?status=<?php echo $status; ?>" class="status-filter status-<?php echo $status; ?> <?php echo $status_filter == $status ? 'active' : ''; ?>">
                    <?php echo ucfirst($status); ?> <span class="count"><?php echo $status_counts[$status]; ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Orders Table -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="7" class="text-center">No orders found</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong><?php echo $order['order_number']; ?></strong></td>
                            <td>
                                <?php echo htmlspecialchars($order['customer_name']); ?>
                                <br><small><?php echo $order['customer_email']; ?></small>
                            </td>
                            <td><?php echo date('M d, Y g:i A', strtotime($order['created_at'])); ?></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <select class="order-status-select" data-order-id="<?php echo $order['order_id']; ?>" onchange="updateOrderStatus(this)">
                                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                </select>
                            </td>
                            <td>
                                <span class="payment-status <?php echo $order['payment_status']; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="/admin/orders/view.php?id=<?php echo $order['order_id']; ?>" class="btn-icon" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="/admin/orders/invoice.php?id=<?php echo $order['order_id']; ?>" class="btn-icon" title="Download Invoice">
                                    <i class="fas fa-download"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page-1; ?>&status=<?php echo $status_filter; ?>">&laquo; Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= min($total_pages, 10); $i++): ?>
                <a href="?page=<?php echo $i; ?>&status=<?php echo $status_filter; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page+1; ?>&status=<?php echo $status_filter; ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.admin-page { padding: 20px; background: #f1f5f9; min-height: 100vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.admin-page-header h1 { font-size: 28px; color: #1e293b; }
.filters-bar { background: white; padding: 15px 20px; border-radius: 12px; margin-bottom: 20px; }
.status-filters { display: flex; gap: 10px; flex-wrap: wrap; }
.status-filter { padding: 8px 16px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 20px; font-size: 14px; }
.status-filter .count { background: #e2e8f0; padding: 2px 6px; border-radius: 10px; margin-left: 5px; font-size: 11px; }
.status-filter.active { background: #3b82f6; color: white; }
.status-filter.active .count { background: rgba(255,255,255,0.3); color: white; }
.admin-table-container { background: white; border-radius: 12px; overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table th, .admin-table td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.admin-table th { background: #f8fafc; font-weight: 600; }
.order-status-select { padding: 5px 10px; border-radius: 6px; border: 1px solid #e2e8f0; background: white; cursor: pointer; }
.payment-status { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 500; }
.payment-status.paid { background: #d1fae5; color: #059669; }
.payment-status.pending { background: #fef3c7; color: #d97706; }
.payment-status.failed { background: #fee2e2; color: #dc2626; }
.actions { display: flex; gap: 8px; }
.btn-icon { background: none; border: none; cursor: pointer; color: #64748b; font-size: 16px; }
.btn-icon:hover { color: #3b82f6; }
.pagination { display: flex; justify-content: center; gap: 8px; margin-top: 20px; }
.pagination a { padding: 8px 12px; border: 1px solid #e2e8f0; background: white; text-decoration: none; color: #1e293b; border-radius: 6px; }
.pagination a.active { background: #3b82f6; color: white; border-color: #3b82f6; }
.text-center { text-align: center; padding: 40px; }
</style>

<script>
function updateOrderStatus(select) {
    const orderId = select.dataset.orderId;
    const newStatus = select.value;
    
    fetch('/admin/orders/update-status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ order_id: orderId, status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Order status updated!', 'success');
            location.reload();
        } else {
            showNotification(data.message || 'Update failed', 'error');
        }
    });
}

function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i><span>${message}</span>`;
    document.body.appendChild(notification);
    setTimeout(() => notification.classList.add('show'), 100);
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}
</script>

<?php include '../../includes/footer.php'; ?>