<?php
session_start();
include 'dashboard/server/connection.php';

$session_id = session_id();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$cart_query = "SELECT c.*, p.price 
               FROM tbl_cart c 
               JOIN tbl_products p ON c.product_id = p.id 
               WHERE ";
if ($user_id) {
    $cart_query .= "c.user_id = $user_id";
} else {
    $cart_query .= "c.session_id = '$session_id'";
}

$cart_result = mysqli_query($conn, $cart_query);
$total = 0;
while($item = mysqli_fetch_assoc($cart_result)) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
}

require_once 'dashboard/phpqrcode/qrlib.php';
$qrCodeFile = "qrcode_" . ($user_id ?: $session_id) . ".png";
$qrCodePath = "images/qrcode.png" . $qrCodeFile;
$qrData = "https://yourpaymentprovider.com/pay?amount=$" . number_format($total, 2);
generateQRCode($qrData, $qrCodePath);

echo json_encode(['success' => true, 'qrPath' => $qrCodePath]);
?>