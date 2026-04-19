<?php
/**
 * SoleMate - Homepage
 * Premium Shoe Store E-Commerce Website
 */

// Include required files
require_once 'includes/auth.php';
require_once 'config/database.php';

// Page metadata
$page_title = 'SoleMate - Premium Shoes for Every Step';
$meta_description = 'Discover premium footwear at SoleMate. Shop the latest Nike, Adidas, Puma, New Balance, and more. Free shipping on orders over $50!';

// Get database connection
$conn = getConnection();

if (!$conn) {
    die("Database connection failed. Please check your configuration.");
}

// ============================================
// Get Featured Products (Limit 8)
// ============================================
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name, c.slug as category_slug 
    FROM products p 
    JOIN categories c ON p.category_id = c.category_id 
    WHERE p.featured = 1 
    ORDER BY p.created_at DESC 
    LIMIT 8
");
$stmt->execute();
$featured_products = $stmt->fetchAll();

// ============================================
// Get New Arrivals (Latest 4 products)
// ============================================
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.category_id 
    ORDER BY p.created_at DESC 
    LIMIT 4
");
$stmt->execute();
$new_arrivals = $stmt->fetchAll();

// ============================================
// Get Top Categories (for display)
// ============================================
$stmt = $conn->prepare("
    SELECT c.*, COUNT(p.product_id) as product_count 
    FROM categories c 
    LEFT JOIN products p ON c.category_id = p.category_id 
    GROUP BY c.category_id 
    ORDER BY c.display_order ASC 
    LIMIT 6
");
$stmt->execute();
$categories = $stmt->fetchAll();

// ============================================
// Get Best Sellers (Top rated products)
// ============================================
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.category_id 
    WHERE p.rating_avg >= 4 
    ORDER BY p.rating_avg DESC 
    LIMIT 4
");
$stmt->execute();
$best_sellers = $stmt->fetchAll();

// ============================================
// Get Sale Products (products with sale_price)
// ============================================
$stmt = $conn->prepare("
    SELECT p.*, c.name as category_name 
    FROM products p 
    JOIN categories c ON p.category_id = c.category_id 
    WHERE p.sale_price IS NOT NULL AND p.sale_price < p.price
    ORDER BY (p.price - p.sale_price) / p.price DESC 
    LIMIT 4
");
$stmt->execute();
$sale_products = $stmt->fetchAll();
?>

<?php include 'includes/header.php'; ?>

<!-- ============================================ -->
<!-- HERO SECTION with Background Image -->
<!-- ============================================ -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container">
            <h1>Step Into Comfort</h1>
            <p>Discover premium footwear for every occasion. Shop the latest collections from top brands including Nike, Adidas, Puma, and more.</p>
            <div class="hero-buttons">
                <a href="/pages/dynamic/products.php" class="btn btn-primary btn-large">Shop Now</a>
                <a href="/pages/static/size-guide.php" class="btn btn-outline-light btn-large">Size Guide</a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <span class="stat-number">20+</span>
                    <span class="stat-label">Brands</span>
                </div>
                <div class="stat">
                    <span class="stat-number">200+</span>
                    <span class="stat-label">Products</span>
                </div>
                <div class="stat">
                    <span class="stat-number">5000+</span>
                    <span class="stat-label">Happy Customers</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- FEATURES SECTION (Benefits) -->
<!-- ============================================ -->
<section class="features-section">
    <div class="container">
        <div class="features-grid">
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3>Free Shipping</h3>
                <p>On all orders over $50</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <h3>Easy Returns</h3>
                <p>30-day return policy</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h3>Secure Payment</h3>
                <p>100% secure transactions</p>
            </div>
            <div class="feature">
                <div class="feature-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>24/7 Support</h3>
                <p>Dedicated customer service</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- FEATURED PRODUCTS SECTION -->
<!-- ============================================ -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Featured Products</h2>
                <p>Our most popular styles, curated just for you</p>
            </div>
            <a href="/pages/dynamic/products.php?featured=1" class="view-all">View All →</a>
        </div>
        
        <div class="products-grid">
            <?php if (empty($featured_products)): ?>
                <div class="no-products">No featured products found. Please add products to your database.</div>
            <?php else: ?>
                <?php foreach ($featured_products as $product): ?>
                    <div class="product-card">
                        <div class="product-badge-wrapper">
                            <?php if ($product['sale_price']): ?>
                                <span class="product-badge sale-badge">SALE</span>
                            <?php endif; ?>
                            <?php if ($product['featured']): ?>
                                <span class="product-badge featured-badge">FEATURED</span>
                            <?php endif; ?>
                        </div>
                        <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>">
                            <div class="product-image">
                                <?php 
                                $image_path = $product['image_main'];
                                if ($image_path && file_exists($image_path)): ?>
                                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php else: ?>
                                    <img src="https://via.placeholder.com/500x500/3b82f6/white?text=<?php echo urlencode($product['name']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-category"><?php echo htmlspecialchars($product['brand'] ?? 'SoleMate'); ?></div>
                                <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <div class="product-price">
                                    <?php if ($product['sale_price']): ?>
                                        <span class="sale-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                        <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    <?php else: ?>
                                        <span>$<?php echo number_format($product['price'], 2); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-rating">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star<?php echo $i <= round($product['rating_avg']) ? '' : '-o'; ?>"></i>
                                    <?php endfor; ?>
                                    <span>(<?php echo $product['rating_count'] ?: 0; ?>)</span>
                                </div>
                            </div>
                        </a>
                        <button class="btn-add-to-cart" onclick="addToCart(<?php echo $product['product_id']; ?>, '9', 1)">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- CATEGORY BANNERS SECTION -->
<!-- ============================================ -->
<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>Shop by Category</h2>
                <p>Find the perfect pair for every occasion</p>
            </div>
        </div>
        <div class="categories-grid">
            <?php foreach ($categories as $category): ?>
                <a href="/pages/dynamic/products.php?category=<?php echo $category['slug']; ?>" class="category-card">
                    <div class="category-image">
                        <?php if ($category['image'] && file_exists($category['image'])): ?>
                            <img src="<?php echo $category['image']; ?>" alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/400x300/1e293b/white?text=<?php echo urlencode($category['name']); ?>" alt="<?php echo htmlspecialchars($category['name']); ?>">
                        <?php endif; ?>
                    </div>
                    <div class="category-overlay">
                        <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                        <span><?php echo $category['product_count']; ?> Products</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- SALE PRODUCTS SECTION -->
<!-- ============================================ -->
<?php if (!empty($sale_products)): ?>
<section class="section sale-section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>🔥 Flash Sale</h2>
                <p>Limited time offers - Up to 50% off</p>
            </div>
            <a href="/pages/dynamic/products.php?sale=1" class="view-all">View All →</a>
        </div>
        <div class="products-grid">
            <?php foreach ($sale_products as $product): ?>
                <div class="product-card sale-card">
                    <div class="product-badge-wrapper">
                        <span class="product-badge sale-badge">-<?php echo round((1 - $product['sale_price']/$product['price']) * 100); ?>%</span>
                    </div>
                    <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>">
                        <div class="product-image">
                            <?php if ($product['image_main'] && file_exists($product['image_main'])): ?>
                                <img src="<?php echo $product['image_main']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/500x500/ef4444/white?text=SALE" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">
                                <span class="sale-price">$<?php echo number_format($product['sale_price'], 2); ?></span>
                                <span class="original-price">$<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                        </div>
                    </a>
                    <button class="btn-add-to-cart" onclick="addToCart(<?php echo $product['product_id']; ?>, '9', 1)">Add to Cart</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================ -->
<!-- NEW ARRIVALS SECTION -->
<!-- ============================================ -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <div>
                <h2>New Arrivals</h2>
                <p>Fresh styles just dropped</p>
            </div>
            <a href="/pages/dynamic/products.php?sort=newest" class="view-all">View All →</a>
        </div>
        <div class="products-grid">
            <?php foreach ($new_arrivals as $product): ?>
                <div class="product-card">
                    <div class="product-badge-wrapper">
                        <span class="product-badge new-badge">NEW</span>
                    </div>
                    <a href="/pages/dynamic/product-detail.php?id=<?php echo $product['product_id']; ?>">
                        <div class="product-image">
                            <?php if ($product['image_main'] && file_exists($product['image_main'])): ?>
                                <img src="<?php echo $product['image_main']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/500x500/10b981/white?text=NEW" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['brand'] ?? 'SoleMate'); ?></div>
                            <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                        </div>
                    </a>
                    <button class="btn-add-to-cart" onclick="addToCart(<?php echo $product['product_id']; ?>, '9', 1)">Add to Cart</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- TESTIMONIALS SECTION -->
<!-- ============================================ -->
<section class="testimonials-section">
    <div class="container">
        <div class="section-header">
            <h2>What Our Customers Say</h2>
            <p>Join thousands of satisfied customers</p>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Amazing quality shoes! The Nike Air Max 270 are incredibly comfortable. Fast shipping too!"</p>
                <div class="testimonial-author">
                    <strong>- John D.</strong>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p>"Best online shoe store in Canada. Great prices and excellent customer service."</p>
                <div class="testimonial-author">
                    <strong>- Sarah M.</strong>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p>"The Timberland boots are perfect for Canadian winters. Will definitely buy again!"</p>
                <div class="testimonial-author">
                    <strong>- Mike R.</strong>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================ -->
<!-- NEWSLETTER SECTION -->
<!-- ============================================ -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-content">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get exclusive offers, new arrivals, and style tips straight to your inbox</p>
            <form class="newsletter-form" method="POST" action="/subscribe.php">
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button type="submit">Subscribe <i class="fas fa-paper-plane"></i></button>
            </form>
            <p class="newsletter-note">No spam. Unsubscribe anytime.</p>
        </div>
    </div>
</section>

<style>
/* ============================================ */
/* HERO SECTION STYLES */
/* ============================================ */
.hero {
    position: relative;
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    min-height: 550px;
    display: flex;
    align-items: center;
    color: white;
    margin-bottom: 0;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=1920') center/cover no-repeat;
    opacity: 0.2;
}

.hero-content {
    position: relative;
    z-index: 1;
    width: 100%;
    padding: 80px 0;
}

.hero h1 {
    font-size: 56px;
    margin-bottom: 20px;
    font-weight: 700;
}

.hero p {
    font-size: 20px;
    max-width: 600px;
    margin-bottom: 30px;
    opacity: 0.9;
}

.hero-buttons {
    display: flex;
    gap: 15px;
    margin-bottom: 50px;
}

.btn-large {
    padding: 15px 35px;
    font-size: 16px;
}

.btn-outline-light {
    background: transparent;
    border: 2px solid white;
    color: white;
}

.btn-outline-light:hover {
    background: white;
    color: #1e293b;
}

.hero-stats {
    display: flex;
    gap: 50px;
}

.stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 32px;
    font-weight: bold;
}

.stat-label {
    font-size: 14px;
    opacity: 0.8;
}

/* ============================================ */
/* FEATURES SECTION */
/* ============================================ */
.features-section {
    background: white;
    padding: 60px 0;
    border-bottom: 1px solid #e2e8f0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    text-align: center;
}

.feature-icon {
    width: 70px;
    height: 70px;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
}

.feature-icon i {
    font-size: 28px;
    color: #3b82f6;
}

.feature h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

.feature p {
    font-size: 14px;
    color: #64748b;
}

/* ============================================ */
/* SECTION COMMON STYLES */
/* ============================================ */
.section {
    padding: 70px 0;
}

.bg-light {
    background: #f8fafc;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 40px;
}

.section-header h2 {
    font-size: 32px;
    color: #1e293b;
    margin-bottom: 10px;
}

.section-header p {
    color: #64748b;
}

.view-all {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.view-all:hover {
    text-decoration: underline;
}

/* ============================================ */
/* PRODUCTS GRID */
/* ============================================ */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 30px;
}

.product-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
}

.product-badge-wrapper {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 2;
    display: flex;
    gap: 5px;
}

.product-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: bold;
}

.sale-badge {
    background: #ef4444;
    color: white;
}

.featured-badge {
    background: #3b82f6;
    color: white;
}

.new-badge {
    background: #10b981;
    color: white;
}

.product-image {
    position: relative;
    padding-top: 100%;
    overflow: hidden;
}

.product-image img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-info {
    padding: 15px;
}

.product-category {
    font-size: 12px;
    color: #3b82f6;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.product-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #1e293b;
    text-decoration: none;
}

.product-title:hover {
    color: #3b82f6;
}

.product-price {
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

.product-rating {
    margin-top: 8px;
    color: #f59e0b;
    font-size: 12px;
}

.product-rating span {
    color: #64748b;
    margin-left: 5px;
}

.btn-add-to-cart {
    width: calc(100% - 30px);
    margin: 0 15px 15px 15px;
    padding: 10px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s;
    font-weight: 500;
}

.btn-add-to-cart:hover {
    background: #2563eb;
}

/* ============================================ */
/* CATEGORIES SECTION */
/* ============================================ */
.categories-section {
    padding: 70px 0;
    background: #f1f5f9;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.category-card {
    position: relative;
    overflow: hidden;
    border-radius: 12px;
    text-decoration: none;
    height: 200px;
    display: block;
}

.category-image {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

.category-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.category-card:hover .category-image img {
    transform: scale(1.05);
}

.category-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.8));
    padding: 20px;
    text-align: center;
    color: white;
}

.category-overlay h3 {
    font-size: 20px;
    margin-bottom: 5px;
}

.category-overlay span {
    font-size: 13px;
    opacity: 0.9;
}

/* ============================================ */
/* SALE SECTION */
/* ============================================ */
.sale-section {
    background: linear-gradient(135deg, #fff5f5 0%, #ffffff 100%);
}

.sale-card {
    border: 2px solid #fee2e2;
}

/* ============================================ */
/* TESTIMONIALS SECTION */
/* ============================================ */
.testimonials-section {
    padding: 70px 0;
    background: white;
}

.testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    margin-top: 40px;
}

.testimonial-card {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
}

.testimonial-stars {
    color: #f59e0b;
    margin-bottom: 15px;
}

.testimonial-card p {
    color: #334155;
    line-height: 1.6;
    margin-bottom: 15px;
}

/* ============================================ */
/* NEWSLETTER SECTION */
/* ============================================ */
.newsletter-section {
    background: #1e293b;
    color: white;
    padding: 60px 0;
    text-align: center;
}

.newsletter-content h2 {
    font-size: 28px;
    margin-bottom: 15px;
}

.newsletter-content p {
    margin-bottom: 25px;
    opacity: 0.9;
}

.newsletter-form {
    display: flex;
    justify-content: center;
    max-width: 500px;
    margin: 0 auto;
}

.newsletter-form input {
    flex: 1;
    padding: 15px 20px;
    border: none;
    border-radius: 8px 0 0 8px;
    font-size: 16px;
    outline: none;
}

.newsletter-form button {
    padding: 15px 25px;
    background: #3b82f6;
    border: none;
    border-radius: 0 8px 8px 0;
    color: white;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.3s;
}

.newsletter-form button:hover {
    background: #2563eb;
}

.newsletter-note {
    font-size: 12px;
    margin-top: 15px;
    opacity: 0.7;
}

.no-products {
    text-align: center;
    padding: 60px;
    color: #64748b;
    grid-column: 1 / -1;
}

/* ============================================ */
/* RESPONSIVE DESIGN */
/* ============================================ */
@media (max-width: 1024px) {
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .testimonials-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .hero h1 {
        font-size: 36px;
    }
    
    .hero p {
        font-size: 16px;
    }
    
    .hero-stats {
        gap: 25px;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .section-header h2 {
        font-size: 24px;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 20px;
    }
    
    .categories-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .testimonials-grid {
        grid-template-columns: 1fr;
    }
    
    .hero-buttons {
        flex-direction: column;
    }
    
    .newsletter-form {
        flex-direction: column;
    }
    
    .newsletter-form input {
        border-radius: 8px;
        margin-bottom: 10px;
    }
    
    .newsletter-form button {
        border-radius: 8px;
    }
}

@media (max-width: 480px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .categories-grid {
        grid-template-columns: 1fr;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 15px;
    }
}
</style>

<script>
// Add to cart function
function addToCart(productId, size, quantity) {
    if (!size) {
        showNotification('Please select a size', 'error');
        return;
    }
    
    fetch('/api/cart-api.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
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
            updateCartCount(data.cart_count);
            showNotification('Product added to cart!', 'success');
        } else {
            showNotification(data.message || 'Error adding to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

// Update cart count display
function updateCartCount(count) {
    const cartBadge = document.getElementById('cartCount');
    if (cartBadge) {
        cartBadge.textContent = count;
        if (count === 0) {
            cartBadge.style.display = 'none';
        } else {
            cartBadge.style.display = 'inline-block';
        }
    }
}

// Show notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Notification styles
const notificationStyle = document.createElement('style');
notificationStyle.textContent = `
    .notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: white;
        display: flex;
        align-items: center;
        gap: 10px;
        transform: translateX(400px);
        transition: transform 0.3s ease;
        z-index: 1000;
        font-size: 14px;
    }
    .notification.show {
        transform: translateX(0);
    }
    .notification-success {
        background: #22c55e;
    }
    .notification-error {
        background: #ef4444;
    }
`;
document.head.appendChild(notificationStyle);
</script>

<?php include 'includes/footer.php'; ?>