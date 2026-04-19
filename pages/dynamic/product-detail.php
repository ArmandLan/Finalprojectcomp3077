<?php
require_once '../../includes/auth.php';
require_once '../../config/database.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$conn = getConnection();

// Get product details
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    JOIN categories c ON p.category_id = c.category_id 
    WHERE p.product_id = ?
");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: /pages/dynamic/products.php');
    exit;
}

$page_title = $product['name'] . ' - SoleMate';

// Get product sizes
$stmt = $conn->prepare("SELECT * FROM product_sizes WHERE product_id = ? AND quantity > 0 ORDER BY size_value");
$stmt->execute([$product_id]);
$sizes = $stmt->fetchAll();

// Get related products (same category)
$stmt = $conn->prepare("
    SELECT * FROM products 
    WHERE category_id = ? AND product_id != ? 
    LIMIT 4
");
$stmt->execute([$product['category_id'], $product_id]);
$related_products = $stmt->fetchAll();
?>

<?php include '../../includes/header.php'; ?>

<div class="product-detail-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="/">Home</a> / 
            <a href="/pages/dynamic/products.php?category=<?php echo $product['category_slug']; ?>"><?php echo $product['category_name']; ?></a> / 
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
        
        <div class="product-detail-layout">
            <!-- Product Images -->
            <div class="product-images">
                <div class="main-image">
                    <?php if ($product['image_main'] && file_exists('../../' . $product['image_main'])): ?>
                        <img src="../../<?php echo $product['image_main']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="mainImage">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/600x600/3b82f6/white?text=<?php echo urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="mainImage">
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="product-info-detail">
                <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="product-rating">
                    <div class="stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star<?php echo $i <= round($product['rating_avg']) ? '' : '-o'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <span>(<?php echo $product['rating_count'] ?: 0; ?> reviews)</span>
                </div>
                
                <div class="product-price-detail">
                    <?php if ($product['sale_price']): ?>
                        <span class="sale-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                        <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                        <span class="save-badge">Save <?php echo round((1 - $product['sale_price']/$product['price']) * 100); ?>%</span>
                    <?php else: ?>
                        <span class="regular-price">$<?php echo number_format($product['price'], 2); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="product-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="product-options">
                    <div class="size-selector">
                        <label>Size: <span id="selectedSize">Select size</span></label>
                        <div class="size-buttons">
                            <?php foreach ($sizes as $size): ?>
                                <button class="size-btn" data-size="<?php echo $size['size_value']; ?>" data-stock="<?php echo $size['quantity']; ?>">
                                    <?php echo $size['size_value']; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <div id="stockInfo" class="stock-info"></div>
                    </div>
                    
                    <div class="quantity-selector">
                        <label>Quantity:</label>
                        <div class="quantity-control">
                            <button onclick="decrementQty()">-</button>
                            <input type="number" id="quantity" value="1" min="1" max="10">
                            <button onclick="incrementQty()">+</button>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn-add-to-cart-large" id="addToCartBtn" onclick="addToCartFromDetail()">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                        <button class="btn-wishlist" onclick="addToWishlist(<?php echo $product['product_id']; ?>)">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </div>
                
                <div class="product-meta">
                    <div class="meta-item">
                        <i class="fas fa-truck"></i>
                        <span>Free shipping on orders over $50</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-undo-alt"></i>
                        <span>30-day easy returns</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure checkout</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
            <div class="related-products">
                <h2>You May Also Like</h2>
                <div class="products-grid">
                    <?php foreach ($related_products as $related): ?>
                        <div class="product-card">
                            <a href="/pages/dynamic/product-detail.php?id=<?php echo $related['product_id']; ?>">
                                <div class="product-image">
                                    <?php if ($related['image_main'] && file_exists('../../' . $related['image_main'])): ?>
                                        <img src="../../<?php echo $related['image_main']; ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php else: ?>
                                        <img src="https://via.placeholder.com/500x500/3b82f6/white?text=<?php echo urlencode($related['name']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                                    <div class="product-price">$<?php echo number_format($related['price'], 2); ?></div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.product-detail-page {
    padding: 40px 0;
}
.breadcrumb {
    margin-bottom: 30px;
    color: #64748b;
}
.breadcrumb a {
    color: #64748b;
    text-decoration: none;
}
.breadcrumb a:hover {
    color: #3b82f6;
}
.product-detail-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    margin-bottom: 60px;
}
.main-image img {
    width: 100%;
    border-radius: 12px;
}
.product-brand {
    color: #3b82f6;
    font-weight: 600;
    margin-bottom: 10px;
}
.product-title {
    font-size: 28px;
    margin-bottom: 15px;
}
.product-rating {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}
.stars {
    color: #f59e0b;
}
.product-price-detail {
    margin-bottom: 20px;
}
.sale-price {
    font-size: 32px;
    font-weight: bold;
    color: #3b82f6;
}
.original-price {
    font-size: 20px;
    color: #94a3b8;
    text-decoration: line-through;
    margin-left: 10px;
}
.save-badge {
    background: #22c55e;
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 14px;
    margin-left: 10px;
}
.product-description {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}
.product-description h3 {
    margin-bottom: 10px;
}
.size-selector {
    margin-bottom: 20px;
}
.size-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.size-btn {
    width: 50px;
    padding: 10px;
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
}
.size-btn:hover,
.size-btn.selected {
    border-color: #3b82f6;
    background: #3b82f6;
    color: white;
}
.quantity-selector {
    margin-bottom: 20px;
}
.quantity-control {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 10px;
}
.quantity-control button {
    width: 36px;
    height: 36px;
    border: 1px solid #e2e8f0;
    background: white;
    border-radius: 8px;
    cursor: pointer;
}
.quantity-control input {
    width: 60px;
    height: 36px;
    text-align: center;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
}
.action-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
}
.btn-add-to-cart-large {
    flex: 1;
    padding: 15px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}
.btn-wishlist {
    padding: 15px 20px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
}
.product-meta {
    background: #f8fafc;
    padding: 20px;
    border-radius: 12px;
}
.meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}
.meta-item i {
    color: #3b82f6;
    width: 24px;
}
.related-products {
    margin-top: 60px;
}
.related-products h2 {
    margin-bottom: 30px;
}
@media (max-width: 768px) {
    .product-detail-layout {
        grid-template-columns: 1fr;
        gap: 30px;
    }
}
</style>

<script>
let selectedSize = null;
let selectedStock = 0;

document.querySelectorAll('.size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
        this.classList.add('selected');
        selectedSize = this.dataset.size;
        selectedStock = parseInt(this.dataset.stock);
        document.getElementById('selectedSize').textContent = selectedSize;
        document.getElementById('stockInfo').innerHTML = selectedStock > 0 ? `${selectedStock} in stock` : 'Out of stock';
        document.getElementById('quantity').max = Math.min(selectedStock, 10);
    });
});

function decrementQty() {
    let qty = parseInt(document.getElementById('quantity').value);
    if (qty > 1) {
        document.getElementById('quantity').value = qty - 1;
    }
}

function incrementQty() {
    let qty = parseInt(document.getElementById('quantity').value);
    let max = parseInt(document.getElementById('quantity').max);
    if (qty < max) {
        document.getElementById('quantity').value = qty + 1;
    }
}

function addToCartFromDetail() {
    if (!selectedSize) {
        showNotification('Please select a size', 'error');
        return;
    }
    const quantity = parseInt(document.getElementById('quantity').value);
    addToCart(<?php echo $product['product_id']; ?>, selectedSize, quantity);
}

function addToWishlist(productId) {
    fetch('/api/wishlist-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to wishlist!', 'success');
        } else {
            showNotification(data.message || 'Please login first', 'error');
        }
    });
}
</script>

<?php include '../../includes/footer.php'; ?>