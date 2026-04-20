<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if (!isset($_SESSION['user_id'])) {
        // User not logged in - store in session cart
        if (!isset($_SESSION['temp_cart'])) {
            $_SESSION['temp_cart'] = [];
        }
        
        if (isset($_SESSION['temp_cart'][$product_id])) {
            $_SESSION['temp_cart'][$product_id] += $quantity;
        } else {
            $_SESSION['temp_cart'][$product_id] = $quantity;
        }
    } else {
        // User logged in - store in database
        $user_id = $_SESSION['user_id'];
        
        // Check if product already in cart
        $check_query = "SELECT id, quantity FROM cart WHERE user_id = $user_id AND product_id = $product_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $cart_item = mysqli_fetch_assoc($check_result);
            $new_quantity = $cart_item['quantity'] + $quantity;
            $update_query = "UPDATE cart SET quantity = $new_quantity WHERE id = {$cart_item['id']}";
            mysqli_query($conn, $update_query);
        } else {
            $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
            mysqli_query($conn, $insert_query);
        }
    }
    
    // Redirect back to previous page
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}
?>