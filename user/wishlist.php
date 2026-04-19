<?php
/**
 * SoleMate - Wishlist Page
 * Displays user's saved products
 */

require_once '../includes/auth.php';
require_once '../config/database.php';

requireLogin();

$page_title = 'My Wishlist - SoleMate';
$conn = getConnection();

$user_id = $_SESSION['user_id'];

// Get wishlist items
$stmt = $conn->prepare("
    SELECT w.*, p.name, p.sku, p.price, p.sale_price, p.image_main, p.brand
    FROM wishlist w
    JOIN products p ON w.product_id = p.product_id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$stmt->execute([$user_id]);
$wishlist_items = $stmt->fetchAll();
?>

<?php include '../includes/header.php'; ?>

<div class="wishlist-page">
    <div class="container">
        <div class="page-header">
            <h1>My Wishlist</h1>
            <p>Products you've saved for later</p>
        </div>

        <?php if (empty($wishlist_items)): ?>
            <div class="empty-wishlist">
                <i class="far fa-heart fa-4x"></i>
                <h3>Your wishlist is empty</h3>
                <p>Save your favorite items to find them easily later.</p>
                <a href="/pages/dynamic/products.php" class="btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="wishlist-card">
                        <button class="remove-wishlist" onclick="removeFromWishlist(<?php echo $item['product_id']; ?>)">
                            <i class="fas fa-times"></i>
                        </button>
                        <a href="/pages/dynamic/product-detail.php?id=<?php echo $item['product_id']; ?>">
                            <div class="wishlist-image">
                                <?php if ($item['image_main'] && file_exists('../' . $item['image_main'])): ?>
                                    <img src="../<?php echo $item['image_main']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/300x300/3b82f6/white?text=<?php echo urlencode($item['name']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                <?php endif; ?>
                                <?php if ($item['sale_price']): ?>
                                    <span class="sale-badge">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="wishlist-info">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <div class="brand"><?php echo htmlspecialchars($item['brand']); ?></div>
                                <div class="price">
                                    <?php if ($item['sale_price']): ?>
                                        <span class="sale-price">$<?php echo number_format($item['sale_price'], 2); ?></span>
                                        <span class="original-price">$<?php echo number_format($item['price'], 2); ?></span>
                                    <?php else: ?>
                                        <span>$<?php echo number_format($item['price'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                        <button class="btn-add-cart" onclick="addToCart(<?php echo $item['product_id']; ?>, '9', 1)">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.wishlist-page {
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

.empty-wishlist {
    text-align: center;
    padding: 60px;
    background: white;
    border-radius: 20px;
}

.empty-wishlist i {
    color: #cbd5e1;
    margin-bottom: 20px;
}

.empty-wishlist h3 {
    margin-bottom: 10px;
}

.wishlist-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
}

.wishlist-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    position: relative;
    transition: transform 0.3s, box-shadow 0.3s;
}

.wishlist-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
}

.remove-wishlist {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 30px;
    height: 30px;
    background: white;
    border: none;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}

.remove-wishlist:hover {
    background: #fee2e2;
    color: #dc2626;
}

.wishlist-image {
    position: relative;
    padding-top: 100%;
}

.wishlist-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.sale-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ef4444;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}

.wishlist-info {
    padding: 15px;
}

.wishlist-info h3 {
    font-size: 16px;
    margin-bottom: 5px;
}

.wishlist-info .brand {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
}

.wishlist-info .price {
    font-size: 18px;
    font-weight: bold;
    color: #3b82f6;
}

.sale-price {
    color: #ef4444;
}

.original-price {
    font-size: 14px;
    color: #94a3b8;
    text-decoration: line-through;
    margin-left: 8px;
    font-weight: normal;
}

.btn-add-cart {
    width: calc(100% - 30px);
    margin: 0 15px 15px 15px;
    padding: 10px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

@media (max-width: 768px) {
    .wishlist-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    }
}
</style>

<script>
function removeFromWishlist(productId) {
    fetch('/api/wishlist-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Failed to remove from wishlist');
        }
    });
}

function addToCart(productId, size, quantity) {
    fetch('/api/cart-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'add',
            product_id: productId,
            size: size,
            quantity: quantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to cart!', 'success');
        } else {
            showNotification(data.message || 'Error adding to cart', 'error');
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

<?php include '../includes/footer.php'; ?>