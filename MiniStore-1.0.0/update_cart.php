<?php
session_start();
include 'dashboard/server/connection.php';

header('Content-Type: application/json');

if (isset($_POST['action']) && isset($_POST['cart_id'])) {
    $cart_id = intval($_POST['cart_id']);
    $action = $_POST['action'];
    
    if ($action == 'update' && isset($_POST['quantity'])) {
        $quantity = intval($_POST['quantity']);
        
        if ($quantity > 0) {
            $update_query = "UPDATE tbl_cart SET quantity = $quantity WHERE id = $cart_id";
            
            if (mysqli_query($conn, $update_query)) {
                echo json_encode(['success' => true, 'message' => 'Quantity updated']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update quantity']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
        }
    } elseif ($action == 'remove') {
        $delete_query = "DELETE FROM tbl_cart WHERE id = $cart_id";
        
        if (mysqli_query($conn, $delete_query)) {
            echo json_encode(['success' => true, 'message' => 'Item removed']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to remove item']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Missing parameters']);
}
?>