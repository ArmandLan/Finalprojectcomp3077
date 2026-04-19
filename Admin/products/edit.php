<?php
/**
 * SoleMate - Admin Edit Product
 * Form to edit an existing product
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

requireAdmin();

$page_title = 'Edit Product - SoleMate';
$conn = getConnection();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get product data
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: /admin/products/list.php');
    exit;
}

// Get product sizes
$stmt = $conn->prepare("SELECT * FROM product_sizes WHERE product_id = ? ORDER BY size_value");
$stmt->execute([$product_id]);
$product_sizes = $stmt->fetchAll();

// Get categories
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
    
    // Sizes
    $size_ids = $_POST['size_ids'] ?? [];
    $sizes = $_POST['sizes'] ?? [];
    $quantities = $_POST['quantities'] ?? [];
    
    // Validate
    if (empty($sku)) $error = 'SKU is required';
    elseif (empty($name)) $error = 'Product name is required';
    elseif ($price <= 0) $error = 'Valid price is required';
    elseif ($category_id <= 0) $error = 'Category is required';
    
    // Check if SKU exists (excluding current product)
    if (empty($error)) {
        $stmt = $conn->prepare("SELECT product_id FROM products WHERE sku = ? AND product_id != ?");
        $stmt->execute([$sku, $product_id]);
        if ($stmt->fetch()) {
            $error = 'SKU already exists';
        }
    }
    
    if (empty($error)) {
        try {
            // Update product
            $stmt = $conn->prepare("
                UPDATE products SET 
                    sku = ?, name = ?, slug = ?, description = ?, 
                    price = ?, sale_price = ?, category_id = ?, 
                    brand = ?, image_main = ?, featured = ?,
                    updated_at = NOW()
                WHERE product_id = ?
            ");
            $stmt->execute([$sku, $name, $slug, $description, $price, $sale_price, 
                           $category_id, $brand, $image_main, $featured, $product_id]);
            
            // Update sizes - first delete existing size rows that are not in the new list
            $keep_size_ids = array_filter($size_ids, function($id) { return $id > 0; });
            if (!empty($keep_size_ids)) {
                $placeholders = implode(',', array_fill(0, count($keep_size_ids), '?'));
                $stmt = $conn->prepare("DELETE FROM product_sizes WHERE product_id = ? AND size_id NOT IN ($placeholders)");
                $stmt->execute(array_merge([$product_id], $keep_size_ids));
            } else {
                $stmt = $conn->prepare("DELETE FROM product_sizes WHERE product_id = ?");
                $stmt->execute([$product_id]);
            }
            
            // Insert/Update sizes
            foreach ($size_ids as $index => $size_id) {
                if (!empty($sizes[$index])) {
                    if ($size_id > 0) {
                        // Update existing size
                        $stmt = $conn->prepare("UPDATE product_sizes SET size_value = ?, quantity = ? WHERE size_id = ?");
                        $stmt->execute([$sizes[$index], $quantities[$index], $size_id]);
                    } else {
                        // Insert new size
                        $stmt = $conn->prepare("INSERT INTO product_sizes (product_id, size_value, quantity) VALUES (?, ?, ?)");
                        $stmt->execute([$product_id, $sizes[$index], $quantities[$index]]);
                    }
                }
            }
            
            $success = 'Product updated successfully!';
            
            // Refresh product data
            $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            $stmt = $conn->prepare("SELECT * FROM product_sizes WHERE product_id = ? ORDER BY size_value");
            $stmt->execute([$product_id]);
            $product_sizes = $stmt->fetchAll();
            
        } catch (Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="admin-page">
    <div class="admin-page-header">
        <h1>Edit Product: <?php echo htmlspecialchars($product['name']); ?></h1>
        <a href="/admin/products/list.php" class="btn-secondary">← Back to Products</a>
    </div>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" class="product-form">
        <div class="form-grid">
            <div class="form-main">
                <!-- Basic Information -->
                <div class="form-section">
                    <h3>Basic Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>SKU *</label>
                            <input type="text" name="sku" required value="<?php echo htmlspecialchars($product['sku']); ?>">
                            <small>Unique product identifier</small>
                        </div>
                        <div class="form-group">
                            <label>Brand</label>
                            <input type="text" name="brand" value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Price *</label>
                            <input type="number" step="0.01" name="price" required value="<?php echo $product['price']; ?>">
                        </div>
                        <div class="form-group">
                            <label>Sale Price</label>
                            <input type="number" step="0.01" name="sale_price" value="<?php echo $product['sale_price']; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['category_id']; ?>" 
                                        <?php echo $product['category_id'] == $cat['category_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Image Path</label>
                            <input type="text" name="image_main" placeholder="assets/images/products/IMAGE.jpg" 
                                   value="<?php echo htmlspecialchars($product['image_main'] ?? ''); ?>">
                            <small>Current: <?php echo $product['image_main'] ?: 'No image set'; ?></small>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="featured" <?php echo $product['featured'] ? 'checked' : ''; ?>>
                            <span>Featured Product</span>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="form-sidebar">
                <!-- Sizes & Inventory -->
                <div class="form-section">
                    <h3>Sizes & Inventory</h3>
                    <div id="sizesContainer">
                        <?php if (empty($product_sizes)): ?>
                            <div class="size-row">
                                <input type="hidden" name="size_ids[]" value="0">
                                <input type="text" name="sizes[]" placeholder="Size (e.g., 7, 8, 9, S, M, L)">
                                <input type="number" name="quantities[]" placeholder="Quantity" min="0" value="0">
                                <button type="button" class="remove-size" onclick="removeSize(this)">✕</button>
                            </div>
                        <?php else: ?>
                            <?php foreach ($product_sizes as $ps): ?>
                                <div class="size-row">
                                    <input type="hidden" name="size_ids[]" value="<?php echo $ps['size_id']; ?>">
                                    <input type="text" name="sizes[]" value="<?php echo htmlspecialchars($ps['size_value']); ?>" placeholder="Size">
                                    <input type="number" name="quantities[]" value="<?php echo $ps['quantity']; ?>" min="0" placeholder="Qty">
                                    <button type="button" class="remove-size" onclick="removeSize(this)">✕</button>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn-add-size" onclick="addSizeRow()">+ Add Size</button>
                </div>
                
                <!-- Current Image Preview -->
                <?php if ($product['image_main'] && file_exists('../../' . $product['image_main'])): ?>
                    <div class="form-section">
                        <h3>Current Image</h3>
                        <div class="image-preview">
                            <img src="../../<?php echo $product['image_main']; ?>" alt="Product Image">
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="/admin/products/list.php" class="btn-secondary">Cancel</a>
            <button type="button" class="btn-danger" onclick="deleteProduct(<?php echo $product_id; ?>)">Delete Product</button>
        </div>
    </form>
</div>

<style>
/* Same styles as add.php plus: */
.image-preview { text-align: center; }
.image-preview img { max-width: 100%; border-radius: 8px; }
.btn-danger { padding: 10px 20px; background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; cursor: pointer; }
.btn-danger:hover { background: #dc2626; color: white; }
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
    btn.closest('.size-row').remove();
}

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
                window.location.href = '/admin/products/list.php';
            } else {
                alert(data.message || 'Delete failed');
            }
        });
    }
}
</script>

<?php include '../../includes/footer.php'; ?>