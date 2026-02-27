<?php
session_start();
include 'dashboard/server/connection.php';
// Add this for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set content type for JSON response
header('Content-Type: application/json');

// Debug: Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Only POST requests allowed']);
    exit;
}

// Debug: Check if required parameters exist
if (!isset($_POST['action']) || !isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters: ' . print_r($_POST, true)]);
    exit;
}
// Set content type for JSON response
header('Content-Type: application/json');

if ($_POST['action'] == 'add' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Get session ID for guest users
    $session_id = session_id();
    
    // You can add user_id here if you have user authentication
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    // Check if product exists
    $product_check = mysqli_query($conn, "SELECT * FROM tbl_products WHERE id = $product_id AND sta = 1");
    
    if (mysqli_num_rows($product_check) == 0) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if item already exists in cart
    $cart_check_query = "SELECT * FROM tbl_cart WHERE product_id = $product_id AND ";
    
    if ($user_id) {
        $cart_check_query .= "user_id = $user_id";
    } else {
        $cart_check_query .= "session_id = '$session_id'";
    }
    
    $cart_check = mysqli_query($conn, $cart_check_query);
    
    if (mysqli_num_rows($cart_check) > 0) {
        // Update quantity if item exists
        $existing_item = mysqli_fetch_assoc($cart_check);
        $new_quantity = $existing_item['quantity'] + $quantity;
        
        $update_query = "UPDATE tbl_cart SET quantity = $new_quantity WHERE id = " . $existing_item['id'];
        
        if (mysqli_query($conn, $update_query)) {
            echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
        }
    } else {
        // Add new item to cart
        $insert_query = "INSERT INTO tbl_cart (product_id, user_id, session_id, quantity) VALUES ($product_id, ";
        
        if ($user_id) {
            $insert_query .= "$user_id, NULL, $quantity)";
        } else {
            $insert_query .= "NULL, '$session_id', $quantity)";
        }
        
        if (mysqli_query($conn, $insert_query)) {
            echo json_encode(['success' => true, 'message' => 'Product added to cart successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>