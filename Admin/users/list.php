<?php
/**
 * SoleMate - Admin User List
 * View and manage all registered users
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Manage Users - SoleMate';
$conn = getConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$where_clause = "";
$params = [];

if (!empty($search)) {
    $where_clause = "WHERE email LIKE ? OR full_name LIKE ?";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
}

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM users WHERE role = 'user' $where_clause";
$stmt = $conn->prepare($count_sql);
$stmt->execute($params);
$total_users = $stmt->fetch()['total'];
$total_pages = ceil($total_users / $per_page);

// Get users
$sql = "
    SELECT * FROM users 
    WHERE role = 'user' $where_clause
    ORDER BY created_at DESC
    LIMIT $offset, $per_page
";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Manage Users</h1>
    </div>
    
    <!-- Search Bar -->
    <div class="filters-bar">
        <form method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-search">Search</button>
            <?php if ($search): ?>
                <a href="/admin/users/list.php" class="btn-reset">Clear</a>
            <?php endif; ?>
        </form>
    </div>
    
    <!-- Users Table -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="7" class="text-center">No users found</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['user_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $user['status']; ?>">
                                    <?php echo ucfirst($user['status']); ?>
                                </span>
                            </td>
                            <td class="actions">
                                <button onclick="toggleUserStatus(<?php echo $user['user_id']; ?>, '<?php echo $user['status']; ?>')" class="btn-icon" title="<?php echo $user['status'] == 'active' ? 'Disable' : 'Enable'; ?>">
                                    <i class="fas <?php echo $user['status'] == 'active' ? 'fa-ban' : 'fa-check-circle'; ?>"></i>
                                </button>
                                <a href="/admin/users/edit.php?id=<?php echo $user['user_id']; ?>" class="btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="viewUserOrders(<?php echo $user['user_id']; ?>)" class="btn-icon" title="View Orders">
                                    <i class="fas fa-shopping-cart"></i>
                                </button>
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
                <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">&laquo; Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= min($total_pages, 10); $i++): ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- Stats Summary -->
    <div class="stats-summary">
        <div class="stat-item">
            <span class="stat-label">Total Users:</span>
            <span class="stat-value"><?php echo $total_users; ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Active:</span>
            <span class="stat-value"><?php echo count(array_filter($users, fn($u) => $u['status'] == 'active')); ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Disabled:</span>
            <span class="stat-value"><?php echo count(array_filter($users, fn($u) => $u['status'] == 'disabled')); ?></span>
        </div>
    </div>
</div>

<style>
.admin-page { padding: 20px; background: #f1f5f9; min-height: 100vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.admin-page-header h1 { font-size: 28px; color: #1e293b; }
.filters-bar { background: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
.search-form { display: flex; gap: 10px; max-width: 500px; }
.search-form input { flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; }
.btn-search { padding: 10px 20px; background: #3b82f6; color: white; border: none; border-radius: 8px; cursor: pointer; }
.btn-reset { padding: 10px 20px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 8px; }
.admin-table-container { background: white; border-radius: 12px; overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table th, .admin-table td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.admin-table th { background: #f8fafc; font-weight: 600; }
.status-badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 500; }
.status-active { background: #d1fae5; color: #059669; }
.status-disabled { background: #fee2e2; color: #dc2626; }
.actions { display: flex; gap: 8px; }
.btn-icon { background: none; border: none; cursor: pointer; color: #64748b; font-size: 16px; }
.btn-icon:hover { color: #3b82f6; }
.pagination { display: flex; justify-content: center; gap: 8px; margin-top: 20px; }
.pagination a { padding: 8px 12px; border: 1px solid #e2e8f0; background: white; text-decoration: none; color: #1e293b; border-radius: 6px; }
.pagination a.active { background: #3b82f6; color: white; border-color: #3b82f6; }
.stats-summary { display: flex; gap: 30px; margin-top: 20px; padding: 15px 20px; background: white; border-radius: 12px; }
.stat-item { display: flex; gap: 8px; }
.stat-label { color: #64748b; }
.stat-value { font-weight: 600; color: #1e293b; }
.text-center { text-align: center; padding: 40px; }
</style>

<script>
function toggleUserStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'disabled' : 'active';
    const action = newStatus === 'active' ? 'enable' : 'disable';
    
    if (confirm(`Are you sure you want to ${action} this user?`)) {
        fetch('/admin/users/toggle-status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ user_id: userId, status: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Action failed');
            }
        });
    }
}

function viewUserOrders(userId) {
    window.location.href = `/admin/orders/list.php?user_id=${userId}`;
}
</script>

<?php include '../../includes/footer.php'; ?>