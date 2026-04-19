<?php
/**
 * SoleMate - Admin Delete Product API
 * Handles single and bulk product deletion via AJAX
 */

require_once '../../includes/auth.php';
require_once '../../config/database.php';

// Require admin access
requireAdmin();

header('Content-Type: application/json');

$conn = getConnection();
$response = ['success' => false, 'message' => ''];

// Get request data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $response['message'] = 'Invalid request';
    echo json_encode($response);
    exit;
}

// Single delete
if (isset($input['product_id'])) {
    $product_id = (int)$input['product_id'];
    
    try {
        // Start transaction
        $conn->beginTransaction();
        
        // Delete related records (foreign key cascade should handle, but explicit for safety)
        $conn->prepare("DELETE FROM product_sizes WHERE product_id = ?")->execute([$product_id]);
        $conn->prepare("DELETE FROM cart_items WHERE product_id = ?")->execute([$product_id]);
        $conn->prepare("DELETE FROM wishlist WHERE product_id = ?")->execute([$product_id]);
        $conn->prepare("DELETE FROM reviews WHERE product_id = ?")->execute([$product_id]);
        $conn->prepare("DELETE FROM order_items WHERE product_id = ?")->execute([$product_id]);
        
        // Delete product
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$product_id]);
        
        if ($stmt->rowCount() > 0) {
            $conn->commit();
            $response['success'] = true;
            $response['message'] = 'Product deleted successfully';
        } else {
            $conn->rollBack();
            $response['message'] = 'Product not found';
        }
    } catch (Exception $e) {
        $conn->rollBack();
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
}
// Bulk delete
elseif (isset($input['bulk']) && isset($input['product_ids']) && is_array($input['product_ids'])) {
    $product_ids = array_map('intval', $input['product_ids']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $deleted_count = 0;
    
    try {
        $conn->beginTransaction();
        
        // Delete related records
        $conn->prepare("DELETE FROM product_sizes WHERE product_id IN ($placeholders)")->execute($product_ids);
        $conn->prepare("DELETE FROM cart_items WHERE product_id IN ($placeholders)")->execute($product_ids);
        $conn->prepare("DELETE FROM wishlist WHERE product_id IN ($placeholders)")->execute($product_ids);
        $conn->prepare("DELETE FROM reviews WHERE product_id IN ($placeholders)")->execute($product_ids);
        $conn->prepare("DELETE FROM order_items WHERE product_id IN ($placeholders)")->execute($product_ids);
        
        // Delete products
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id IN ($placeholders)");
        $stmt->execute($product_ids);
        $deleted_count = $stmt->rowCount();
        
        $conn->commit();
        
        $response['success'] = true;
        $response['message'] = $deleted_count . ' product(s) deleted successfully';
        $response['deleted_count'] = $deleted_count;
        
    } catch (Exception $e) {
        $conn->rollBack();
        $response['message'] = 'Database error: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Invalid request parameters';
}

echo json_encode($response);
?>