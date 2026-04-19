<?php
/**
 * SoleMate - Admin Product List
 * Displays all products with search, filter, and bulk delete options
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Manage Products - SoleMate';
$conn = getConnection();

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Search and filters
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$stock_filter = isset($_GET['stock']) ? $_GET['stock'] : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id_desc';

// Build query
$where_conditions = [];
$params = [];

if (!empty($search)) {
    $where_conditions[] = "(p.name LIKE ? OR p.sku LIKE ? OR p.brand LIKE ?)";
    $search_param = "%{$search}%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

if ($category_filter > 0) {
    $where_conditions[] = "p.category_id = ?";
    $params[] = $category_filter;
}

if ($stock_filter == 'low') {
    $where_conditions[] = "EXISTS (SELECT 1 FROM product_sizes ps WHERE ps.product_id = p.product_id AND ps.quantity < 10)";
} elseif ($stock_filter == 'out') {
    $where_conditions[] = "NOT EXISTS (SELECT 1 FROM product_sizes ps WHERE ps.product_id = p.product_id AND ps.quantity > 0)";
}

$where_clause = empty($where_conditions) ? "" : "WHERE " . implode(" AND ", $where_conditions);

// Sorting
switch ($sort) {
    case 'name_asc':
        $order_by = "ORDER BY p.name ASC";
        break;
    case 'name_desc':
        $order_by = "ORDER BY p.name DESC";
        break;
    case 'price_asc':
        $order_by = "ORDER BY p.price ASC";
        break;
    case 'price_desc':
        $order_by = "ORDER BY p.price DESC";
        break;
    case 'id_asc':
        $order_by = "ORDER BY p.product_id ASC";
        break;
    case 'id_desc':
    default:
        $order_by = "ORDER BY p.product_id DESC";
        break;
}

// Get total count
$count_sql = "SELECT COUNT(DISTINCT p.product_id) as total FROM products p $where_clause";
$stmt = $conn->prepare($count_sql);
$stmt->execute($params);
$total_products = $stmt->fetch()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "
    SELECT p.*, c.name as category_name,
           (SELECT SUM(ps.quantity) FROM product_sizes ps WHERE ps.product_id = p.product_id) as total_stock
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    $where_clause
    $order_by
    LIMIT $offset, $per_page
";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories for filter
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Manage Products</h1>
        <a href="/admin/products/add.php" class="btn-primary">+ Add New Product</a>
    </div>
    
    <!-- Filters Bar -->
    <div class="filters-bar">
        <form method="GET" class="filters-form" id="filterForm">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search by name, SKU, or brand..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="filter-group">
                <select name="category">
                    <option value="0">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['category_id']; ?>" 
                            <?php echo $category_filter == $cat['category_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <select name="stock">
                    <option value="">All Stock</option>
                    <option value="low" <?php echo $stock_filter == 'low' ? 'selected' : ''; ?>>Low Stock (&lt;10)</option>
                    <option value="out" <?php echo $stock_filter == 'out' ? 'selected' : ''; ?>>Out of Stock</option>
                </select>
            </div>
            <div class="filter-group">
                <select name="sort">
                    <option value="id_desc" <?php echo $sort == 'id_desc' ? 'selected' : ''; ?>>Newest First</option>
                    <option value="id_asc" <?php echo $sort == 'id_asc' ? 'selected' : ''; ?>>Oldest First</option>
                    <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                    <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                    <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price (Low to High)</option>
                    <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price (High to Low)</option>
                </select>
            </div>
            <button type="submit" class="btn-filter">Apply</button>
            <a href="/admin/products/list.php" class="btn-reset">Reset</a>
        </form>
    </div>
    
    <!-- Bulk Actions Bar -->
    <div class="bulk-bar">
        <button class="btn-bulk" onclick="selectAll()">Select All</button>
        <button class="btn-bulk" onclick="deselectAll()">Deselect All</button>
        <button class="btn-bulk-delete" onclick="bulkDelete()">Delete Selected</button>
        <span class="selected-count" id="selectedCount">0 items selected</span>
    </div>
    
    <!-- Products Table -->
    <div class="admin-table-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th width="30"><input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this)"></th>
                    <th width="50">ID</th>
                    <th width="80">Image</th>
                    <th>Name / SKU</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Sale</th>
                    <th>Stock</th>
                    <th width="120">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($products)): ?>
                    <tr class="text-center">
                        <td colspan="9">No products found. <a href="/admin/products/add.php">Add your first product</a></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><input type="checkbox" class="product-checkbox" value="<?php echo $product['product_id']; ?>"></td>
                            <td><?php echo $product['product_id']; ?></td>
                            <td>
                                <?php if ($product['image_main'] && file_exists('../../' . $product['image_main'])): ?>
                                    <img src="../../<?php echo $product['image_main']; ?>" class="product-thumb" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <div class="no-image"><i class="fas fa-image"></i></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                                <br><small class="sku">SKU: <?php echo $product['sku']; ?></small>
                                <br><small class="brand">Brand: <?php echo htmlspecialchars($product['brand']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <?php if ($product['sale_price']): ?>
                                    $<?php echo number_format($product['sale_price'], 2); ?>
                                <?php else: ?>
                                    <span class="no-sale">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="<?php echo ($product['total_stock'] ?? 0) < 10 ? 'stock-low' : ''; ?>">
                                <?php echo $product['total_stock'] ?? 0; ?> units
                            </td>
                            <td class="actions">
                                <a href="/admin/products/edit.php?id=<?php echo $product['product_id']; ?>" class="btn-icon" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteProduct(<?php echo $product['product_id']; ?>)" class="btn-icon delete-btn" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>" class="btn-icon" title="View" target="_blank">
                                    <i class="fas fa-eye"></i>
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
                <a href="?page=<?php echo $page-1; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">&laquo; Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= min($total_pages, 10); $i++): ?>
                <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>" 
                   class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?php echo $page+1; ?>&<?php echo http_build_query(array_filter($_GET, function($k) { return $k != 'page'; }, ARRAY_FILTER_USE_KEY)); ?>">Next &raquo;</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- Stats Summary -->
    <div class="stats-summary">
        <div class="stat-item">
            <span class="stat-label">Total Products:</span>
            <span class="stat-value"><?php echo $total_products; ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Low Stock:</span>
            <span class="stat-value"><?php echo count(array_filter($products, fn($p) => ($p['total_stock'] ?? 0) < 10)); ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">On Sale:</span>
            <span class="stat-value"><?php echo count(array_filter($products, fn($p) => $p['sale_price'])); ?></span>
        </div>
    </div>
</div>

<style>
.admin-page { padding: 20px; background: #f1f5f9; min-height: 100vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.admin-page-header h1 { font-size: 28px; color: #1e293b; }
.btn-primary { padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 8px; }
.filters-bar { background: white; padding: 20px; border-radius: 12px; margin-bottom: 15px; }
.filters-form { display: flex; gap: 15px; flex-wrap: wrap; align-items: center; }
.filter-group input, .filter-group select { padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; min-width: 180px; }
.btn-filter, .btn-reset { padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; }
.btn-filter { background: #3b82f6; color: white; }
.btn-reset { background: #f1f5f9; color: #1e293b; text-decoration: none; }
.bulk-bar { background: white; padding: 12px 20px; border-radius: 12px; margin-bottom: 15px; display: flex; gap: 15px; align-items: center; }
.btn-bulk { padding: 6px 12px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; cursor: pointer; }
.btn-bulk-delete { padding: 6px 12px; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 6px; cursor: pointer; }
.selected-count { margin-left: auto; font-size: 14px; color: #64748b; }
.admin-table-container { background: white; border-radius: 12px; overflow-x: auto; }
.admin-table { width: 100%; border-collapse: collapse; }
.admin-table th, .admin-table td { padding: 12px; text-align: left; border-bottom: 1px solid #e2e8f0; }
.admin-table th { background: #f8fafc; font-weight: 600; }
.product-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
.no-image { width: 50px; height: 50px; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #cbd5e1; }
.sku, .brand { font-size: 11px; color: #64748b; }
.no-sale { color: #94a3b8; }
.stock-low { color: #dc2626; font-weight: bold; }
.actions { display: flex; gap: 8px; }
.btn-icon { background: none; border: none; cursor: pointer; color: #64748b; font-size: 16px; padding: 5px; }
.btn-icon:hover { color: #3b82f6; }
.delete-btn:hover { color: #dc2626; }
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
// Select/Deselect all checkboxes
function toggleSelectAll(checkbox) {
    document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = checkbox.checked);
    updateSelectedCount();
}

function selectAll() {
    document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = true);
    document.getElementById('selectAllCheckbox').checked = true;
    updateSelectedCount();
}

function deselectAll() {
    document.querySelectorAll('.product-checkbox').forEach(cb => cb.checked = false);
    document.getElementById('selectAllCheckbox').checked = false;
    updateSelectedCount();
}

function updateSelectedCount() {
    const count = document.querySelectorAll('.product-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = `${count} item${count !== 1 ? 's' : ''} selected`;
}

document.querySelectorAll('.product-checkbox').forEach(cb => {
    cb.addEventListener('change', updateSelectedCount);
});

// Delete single product
function deleteProduct(productId) {
    if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        fetch('/admin/products/delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Product deleted successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(data.message || 'Delete failed', 'error');
            }
        });
    }
}

// Bulk delete
function bulkDelete() {
    const selected = [];
    document.querySelectorAll('.product-checkbox:checked').forEach(cb => {
        if (cb.value) selected.push(parseInt(cb.value));
    });
    
    if (selected.length === 0) {
        showNotification('Please select products to delete', 'error');
        return;
    }
    
    if (confirm(`Delete ${selected.length} product(s)? This action cannot be undone.`)) {
        fetch('/admin/products/delete.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ bulk: true, product_ids: selected })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification(`${data.deleted_count || selected.length} products deleted`, 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showNotification(data.message || 'Delete failed', 'error');
            }
        });
    }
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