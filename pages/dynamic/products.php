<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$page_title = 'All Products - SoleMate';
$conn = getConnection();

// Build query with filters
$where_conditions = [];
$params = [];

// Category filter
if (isset($_GET['category']) && !empty($_GET['category'])) {
    $where_conditions[] = "c.slug = ?";
    $params[] = $_GET['category'];
}

// Brand filter
if (isset($_GET['brand']) && !empty($_GET['brand'])) {
    $where_conditions[] = "p.brand = ?";
    $params[] = $_GET['brand'];
}

// Price filter
if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $where_conditions[] = "COALESCE(p.sale_price, p.price) >= ?";
    $params[] = $_GET['min_price'];
}
if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $where_conditions[] = "COALESCE(p.sale_price, p.price) <= ?";
    $params[] = $_GET['max_price'];
}

// Search filter
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $where_conditions[] = "(p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ?)";
    $params[] = "%{$_GET['search']}%";
    $params[] = "%{$_GET['search']}%";
    $params[] = "%{$_GET['search']}%";
}

$where_clause = empty($where_conditions) ? "" : "WHERE " . implode(" AND ", $where_conditions);

// Sorting
$sort = $_GET['sort'] ?? 'newest';
switch ($sort) {
    case 'price_low':
        $order_by = "ORDER BY COALESCE(p.sale_price, p.price) ASC";
        break;
    case 'price_high':
        $order_by = "ORDER BY COALESCE(p.sale_price, p.price) DESC";
        break;
    case 'name_asc':
        $order_by = "ORDER BY p.name ASC";
        break;
    case 'name_desc':
        $order_by = "ORDER BY p.name DESC";
        break;
    case 'newest':
    default:
        $order_by = "ORDER BY p.created_at DESC";
        break;
}

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Get total count
$count_sql = "SELECT COUNT(*) as total FROM products p JOIN categories c ON p.category_id = c.category_id $where_clause";
$stmt = $conn->prepare($count_sql);
$stmt->execute($params);
$total_products = $stmt->fetch()['total'];
$total_pages = ceil($total_products / $per_page);

// Get products
$sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
        FROM products p 
        JOIN categories c ON p.category_id = c.category_id 
        $where_clause 
        $order_by 
        LIMIT $offset, $per_page";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get all brands for filter
$brands = $conn->query("SELECT DISTINCT brand FROM products WHERE brand IS NOT NULL ORDER BY brand")->fetchAll();

// Get all categories for filter
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="products-page">
    <div class="container">
        <div class="products-layout">
            <!-- Sidebar Filters -->
            <aside class="products-sidebar">
                <div class="filter-section">
                    <h3>Categories</h3>
                    <ul>
                        <li><a href="/pages/dynamic/products.php" class="<?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All Products</a></li>
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="/pages/dynamic/products.php?category=<?php echo $cat['slug']; ?>" 
                                   class="<?php echo (isset($_GET['category']) && $_GET['category'] == $cat['slug']) ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="filter-section">
                    <h3>Brands</h3>
                    <ul>
                        <?php foreach ($brands as $brand): ?>
                            <li>
                                <a href="/pages/dynamic/products.php?brand=<?php echo urlencode($brand['brand']); ?>">
                                    <?php echo htmlspecialchars($brand['brand']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="filter-section">
                    <h3>Price Range</h3>
                    <div class="price-filters">
                        <input type="number" id="min_price" placeholder="Min" value="<?php echo $_GET['min_price'] ?? ''; ?>">
                        <span>-</span>
                        <input type="number" id="max_price" placeholder="Max" value="<?php echo $_GET['max_price'] ?? ''; ?>">
                        <button onclick="applyPriceFilter()" class="btn-sm">Apply</button>
                    </div>
                </div>
            </aside>
            
            <!-- Products Grid -->
            <div class="products-main">
                <div class="products-header">
                    <h2><?php echo isset($_GET['category']) ? ucfirst($_GET['category']) : 'All Products'; ?></h2>
                    <div class="products-sort">
                        <label>Sort by:</label>
                        <select id="sort_by" onchange="applySort()">
                            <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name: A to Z</option>
                            <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name: Z to A</option>
                        </select>
                    </div>
                </div>
                
                <div class="products-count">Showing <?php echo count($products); ?> of <?php echo $total_products; ?> products</div>
                
                <div class="products-grid">
                    <?php if (empty($products)): ?>
                        <div class="no-products">No products found. Try adjusting your filters.</div>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>">
                                    <div class="product-image">
                                        <?php if ($product['image_main'] && file_exists('../../' . $product['image_main'])): ?>
                                            <img src="../../<?php echo $product['image_main']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/500x500/3b82f6/white?text=<?php echo urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php endif; ?>
                                        <?php if ($product['sale_price']): ?>
                                            <span class="product-badge">Sale</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                                        <div class="product-price">
                                            <?php if ($product['sale_price']): ?>
                                                <span class="sale-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                                <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                                            <?php else: ?>
                                                <span>$<?php echo number_format($product['price'], 2); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </a>
                                <button class="btn-add-to-cart" onclick="addToCart(<?php echo $product['product_id']; ?>, '9', 1)">Add to Cart</button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page-1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>1])); ?>">&laquo; Previous</a>
                        <?php endif; ?>
                        
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>1])); ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                        <?php endfor; ?>
                        
                        <?php if ($page < $total_pages): ?>
                            <a href="?page=<?php echo $page+1; ?>&<?php echo http_build_query(array_diff_key($_GET, ['page'=>1])); ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.products-page {
    padding: 40px 0;
}
.products-layout {
    display: flex;
    gap: 40px;
}
.products-sidebar {
    width: 250px;
    flex-shrink: 0;
}
.filter-section {
    margin-bottom: 30px;
}
.filter-section h3 {
    font-size: 18px;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e2e8f0;
}
.filter-section ul {
    list-style: none;
}
.filter-section li {
    margin-bottom: 10px;
}
.filter-section a {
    color: #64748b;
    text-decoration: none;
    transition: color 0.3s;
}
.filter-section a:hover,
.filter-section a.active {
    color: #3b82f6;
}
.price-filters {
    display: flex;
    align-items: center;
    gap: 10px;
}
.price-filters input {
    width: 80px;
    padding: 8px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
}
.btn-sm {
    padding: 8px 12px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.products-main {
    flex: 1;
}
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}
.products-header h2 {
    font-size: 24px;
    color: #1e293b;
}
.products-sort select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
}
.products-count {
    margin-bottom: 20px;
    color: #64748b;
    font-size: 14px;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}
.pagination {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 30px;
}
.pagination a {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    text-decoration: none;
    color: #64748b;
}
.pagination a.active {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}
.no-products {
    text-align: center;
    padding: 60px;
    color: #64748b;
}
@media (max-width: 768px) {
    .products-layout {
        flex-direction: column;
    }
    .products-sidebar {
        width: 100%;
    }
}
</style>

<script>
function applyPriceFilter() {
    const min = document.getElementById('min_price').value;
    const max = document.getElementById('max_price').value;
    let url = new URL(window.location.href);
    if (min) url.searchParams.set('min_price', min);
    else url.searchParams.delete('min_price');
    if (max) url.searchParams.set('max_price', max);
    else url.searchParams.delete('max_price');
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}
function applySort() {
    const sort = document.getElementById('sort_by').value;
    let url = new URL(window.location.href);
    url.searchParams.set('sort', sort);
    url.searchParams.set('page', '1');
    window.location.href = url.toString();
}
</script>

<?php include '../../includes/footer.php'; ?>