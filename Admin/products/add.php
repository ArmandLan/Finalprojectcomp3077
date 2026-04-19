<?php
/**
 * SoleMate - Admin Add Product
 * Form to add a new product to the database
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Add Product - SoleMate';
$conn = getConnection();

// Get categories for dropdown
$categories = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sku = trim($_POST['sku'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9-]/', '-', $name)));
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $sale_price = !empty($_POST['sale_price']) ? floatval($_POST['sale_price']) : null;
    $category_id = intval($_POST['category_id'] ?? 0);
    $brand = trim($_POST['brand'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $image_main = trim($_POST['image_main'] ?? '');
    
    // Sizes and quantities
    $size_ids = $_POST['size_ids'] ?? [];
    $sizes = $_POST['sizes'] ?? [];
    $quantities = $_POST['quantities'] ?? [];
    
    // Validate
    if (empty($sku)) $error = 'SKU is required';
    elseif (empty($name)) $error = 'Product name is required';
    elseif ($price <= 0) $error = 'Valid price is required';
    elseif ($category_id <= 0) $error = 'Category is required';
    
    // Check if SKU exists
    if (empty($error)) {
        $stmt = $conn->prepare("SELECT product_id FROM products WHERE sku = ?");
        $stmt->execute([$sku]);
        if ($stmt->fetch()) {
            $error = 'SKU already exists';
        }
    }
    
    if (empty($error)) {
        try {
            // Insert product
            $stmt = $conn->prepare("
                INSERT INTO products (sku, name, slug, description, price, sale_price, category_id, brand, image_main, featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$sku, $name, $slug, $description, $price, $sale_price, $category_id, $brand, $image_main, $featured]);
            $product_id = $conn->lastInsertId();
            
            // Insert sizes
            foreach ($sizes as $index => $size) {
                if (!empty($size) && isset($quantities[$index]) && $quantities[$index] >= 0) {
                    $stmt = $conn->prepare("INSERT INTO product_sizes (product_id, size_value, quantity) VALUES (?, ?, ?)");
                    $stmt->execute([$product_id, $size, $quantities[$index]]);
                }
            }
            
            $success = 'Product added successfully!';
            
            // Clear form data after successful submission
            $_POST = [];
            
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Add New Product</h1>
        <a href="/admin/products/list.php" class="btn-secondary">← Back to Products</a>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
            <a href="/admin/products/list.php">Go to Products</a> or 
            <a href="/admin/products/add.php">Add Another Product</a>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" class="product-form" id="productForm">
        <div class="form-grid">
            <div class="form-main">
                <!-- Basic Information -->
                <div class="form-section">
                    <h3>Basic Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>SKU *</label>
                            <input type="text" name="sku" required value="<?php echo htmlspecialchars($_POST['sku'] ?? ''); ?>">
                            <small>Unique product identifier (e.g., NK-AIRMAX-001)</small>
                        </div>
                        <div class="form-group">
                            <label>Brand</label>
                            <input type="text" name="brand" value="<?php echo htmlspecialchars($_POST['brand'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" step="0.01" name="price" required value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label>Sale Price</label>
                            <input type="number" step="0.01" name="sale_price" value="<?php echo htmlspecialchars($_POST['sale_price'] ?? ''); ?>">
                            <small>Leave empty if not on sale</small>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>" 
                                        <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $cat['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Image Path</label>
                            <input type="text" name="image_main" placeholder="assets/images/products/IMAGE.jpg" 
                                   value="<?php echo htmlspecialchars($_POST['image_main'] ?? ''); ?>">
                            <small>Relative path to product image</small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="featured" <?php echo isset($_POST['featured']) ? 'checked' : ''; ?>>
                            <span>Featured Product</span>
                        </label>
                        <small>Featured products appear on the homepage</small>
                    </div>
                </div>
            </div>
            
            <div class="form-sidebar">
                <!-- Sizes & Inventory -->
                <div class="form-section">
                    <h3>Sizes & Inventory</h3>
                    <p>Add sizes and stock quantities for this product</p>
                    
                    <div id="sizesContainer">
                        <div class="size-row">
                            <input type="hidden" name="size_ids[]" value="0">
                            <input type="text" name="sizes[]" placeholder="Size (e.g., 7, 8, 9, S, M, L)">
                            <input type="number" name="quantities[]" placeholder="Quantity" min="0" value="0">
                            <button type="button" class="remove-size" onclick="removeSize(this)">✕</button>
                        </div>
                    </div>
                    
                    <button type="button" class="btn-add-size" onclick="addSizeRow()">+ Add Size</button>
                    
                    <div class="size-hint">
                        <small>Tip: Add all available sizes. Set quantity to 0 for out of stock sizes.</small>
                    </div>
                </div>
                
                <!-- Quick Tips -->
                <div class="form-section tips-section">
                    <h3>Quick Tips</h3>
                    <ul>
                        <li><strong>SKU Format:</strong> BRAND-MODEL-SIZE (e.g., NK-AIRMAX-001)</li>
                        <li><strong>Images:</strong> Upload images to assets/images/products/</li>
                        <li><strong>Sale Price:</strong> Must be less than regular price</li>
                        <li><strong>Featured:</strong> Featured products show on homepage</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Product</button>
            <a href="/admin/products/list.php" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<style>
.admin-page { padding: 20px; background: #f1f5f9; min-height: 100vh; }
.admin-page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
.admin-page-header h1 { font-size: 28px; color: #1e293b; }
.btn-primary { padding: 10px 20px; background: #3b82f6; color: white; text-decoration: none; border-radius: 8px; border: none; cursor: pointer; }
.btn-secondary { padding: 10px 20px; background: #f1f5f9; color: #1e293b; text-decoration: none; border-radius: 8px; }
.form-grid { display: grid; grid-template-columns: 1fr 350px; gap: 25px; }
.form-section { background: white; border-radius: 12px; padding: 25px; margin-bottom: 25px; }
.form-section h3 { font-size: 18px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 15px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
.form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; }
.form-group small { display: block; font-size: 11px; color: #64748b; margin-top: 5px; }
.checkbox-label { display: flex; align-items: center; gap: 8px; cursor: pointer; }
.checkbox-label input { width: auto; }
.size-row { display: flex; gap: 10px; margin-bottom: 10px; align-items: center; }
.size-row input:first-child { flex: 1; }
.size-row input:nth-child(2) { width: 100px; }
.remove-size { background: #fee2e2; color: #dc2626; border: none; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; }
.btn-add-size { margin-top: 10px; padding: 8px 16px; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; }
.size-hint { margin-top: 10px; }
.tips-section ul { margin-left: 20px; line-height: 1.8; color: #64748b; }
.form-actions { display: flex; gap: 15px; margin-top: 20px; }
.alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; }
.alert-success { background: #d1fae5; color: #059669; }
.alert-success a { color: #059669; }
.alert-error { background: #fee2e2; color: #dc2626; }
@media (max-width: 1024px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-row { grid-template-columns: 1fr; }
}
</style>

<script>
function addSizeRow() {
    const container = document.getElementById('sizesContainer');
    const newRow = document.createElement('div');
    newRow.className = 'size-row';
    newRow.innerHTML = `
        <input type="hidden" name="size_ids[]" value="0">
        <input type="text" name="sizes[]" placeholder="Size (e.g., 7, 8, 9, S, M, L)">
        <input type="number" name="quantities[]" placeholder="Quantity" min="0" value="0">
        <button type="button" class="remove-size" onclick="removeSize(this)">✕</button>
    `;
    container.appendChild(newRow);
}

function removeSize(btn) {
    const row = btn.closest('.size-row');
    if (document.querySelectorAll('.size-row').length > 1) {
        row.remove();
    } else {
        alert('You need at least one size row');
    }
}
</script>

<?php include '../../includes/footer.php'; ?>