<?php
/**
 * SoleMate - Search Results Page
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$page_title = $search_query ? "Search: $search_query - SoleMate" : "Search - SoleMate";

$conn = getConnection();
$products = [];

if (!empty($search_query)) {
    $stmt = $conn->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.category_id 
        WHERE p.name LIKE ? OR p.brand LIKE ? OR p.description LIKE ? OR p.sku LIKE ?
        ORDER BY p.name ASC
    ");
    $search_param = "%{$search_query}%";
    $stmt->execute([$search_param, $search_param, $search_param, $search_param]);
    $products = $stmt->fetchAll();
}
?>

<?php include '../../includes/header.php'; ?>

<div class="search-page">
    <div class="container">
        <div class="search-header">
            <h1>Search Products</h1>
            <form method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search for shoes, brands, or categories..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
        
        <?php if (!empty($search_query)): ?>
            <div class="search-results">
                <p class="results-count">Found <?php echo count($products); ?> result(s) for "<?php echo htmlspecialchars($search_query); ?>"</p>
                
                <?php if (empty($products)): ?>
                    <div class="no-results">
                        <i class="fas fa-search fa-3x"></i>
                        <h3>No products found</h3>
                        <p>Try different keywords or browse our categories</p>
                        <a href="/pages/dynamic/products.php" class="btn-primary">Browse All Products</a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($products as $product): ?>
                            <div class="product-card">
                                <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>">
                                    <div class="product-image">
                                        <?php if ($product['image_main'] && file_exists('../../' . $product['image_main'])): ?>
                                            <img src="../../<?php echo $product['image_main']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php else: ?>
                                            <img src="https://via.placeholder.com/500x500/3b82f6/white?text=<?php echo urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-info">
                                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                                        <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                                        <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.search-page {
    padding: 60px 0;
}

.search-header {
    text-align: center;
    margin-bottom: 40px;
}

.search-header h1 {
    font-size: 32px;
    margin-bottom: 25px;
}

.search-form {
    display: flex;
    max-width: 600px;
    margin: 0 auto;
}

.search-form input {
    flex: 1;
    padding: 15px;
    border: 2px solid #e2e8f0;
    border-radius: 12px 0 0 12px;
    font-size: 16px;
}

.search-form button {
    padding: 15px 30px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 0 12px 12px 0;
    cursor: pointer;
}

.results-count {
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e2e8f0;
    color: #64748b;
}

.no-results {
    text-align: center;
    padding: 60px;
}

.no-results i {
    color: #cbd5e1;
    margin-bottom: 20px;
}

.no-results h3 {
    margin-bottom: 10px;
}
</style>

<?php include '../../includes/footer.php'; ?>