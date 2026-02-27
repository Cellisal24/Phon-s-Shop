<?php
session_start();
include 'dashboard/server/connection.php';

$session_id = session_id();
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Get cart items
$cart_query = "SELECT c.*, p.name, p.price, p.img 
               FROM tbl_cart c 
               JOIN tbl_products p ON c.product_id = p.id 
               WHERE ";

if ($user_id) {
    $cart_query .= "c.user_id = $user_id";
} else {
    $cart_query .= "c.session_id = '$session_id'";
}

$cart_result = mysqli_query($conn, $cart_query);

// ── Calculate total first so QR can use it ────────────────────────────────────
$total = 0;
$tempItems = [];
if ($cart_result && mysqli_num_rows($cart_result) > 0) {
    while ($item = mysqli_fetch_assoc($cart_result)) {
        $item['subtotal'] = $item['price'] * $item['quantity'];
        $total += $item['subtotal'];
        $tempItems[] = $item;
    }
}
$totalFormatted = number_format($total, 2);

// ── Your real static ABA QR image (already saved in your project) ─────────────
$abaQrImage = "images/qrcode1.png";

// ── Telegram Bot Settings ─────────────────────────────────────────────────────
// ⚠️ RESET YOUR TOKEN AT @BotFather FIRST, then paste new token below
$telegramToken  = "8534570497:AAHKCumDR9qJYOPWIret11swwmEtR0sY-jU"; // 👈 paste new token after reset
$telegramChatId = "-1005199301810";

// ── Send Telegram notification ────────────────────────────────────────────────
function sendTelegramNotification($token, $chatId, $items, $total) {
    // Build item list
    $itemLines = "";
    foreach ($items as $item) {
        $itemLines .= "• " . $item['name'] . " × " . $item['quantity'] . " — $" . number_format($item['subtotal'], 2) . "\n";
    }

    $message = "🛒 *New Order Received!*\n";
    $message .= "──────────────────\n";
    $message .= $itemLines;
    $message .= "──────────────────\n";
    $message .= "💰 *Total: $" . number_format($total, 2) . "*\n";
    $message .= "🕐 Time: " . date('Y-m-d H:i:s') . "\n";
    $message .= "📌 *Waiting for payment via ABA QR*";

    $url     = "https://api.telegram.org/bot{$token}/sendMessage";
    $payload = [
        'chat_id'    => $chatId,
        'text'       => $message,
        'parse_mode' => 'Markdown'
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_exec($ch);
    curl_close($ch);
}

// ── Trigger notification when customer clicks Proceed to Checkout ─────────────
if (isset($_POST['action']) && $_POST['action'] === 'checkout' && !empty($tempItems)) {
    sendTelegramNotification($telegramToken, $telegramChatId, $tempItems, $total);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .qr-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
        }
        .qr-modal-content {
            background-color: whitesmoke;
            margin: auto;
            padding: 30px 40px;
            margin-top: 100px;
            border: 1px solid #ddd;
            width: 90%;
            max-width: 420px;
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: popIn .25s ease;
        }
        @keyframes popIn {
            from { transform: scale(.88); opacity: 0; }
            to   { transform: scale(1);  opacity: 1; }
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 1;
        }
        .close:hover { color: black; }

        /* QR image frame */
        .qr-frame {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            display: inline-block;
            padding: 12px;
            margin: 16px 0;
            background: #fff;
        }
        .qr-frame img {
            display: block;
            width: 240px;
            height: 240px;
        }
        .total-label {
            font-size: 1.8rem;
            font-weight: 800;
            color: #0d6efd;
            margin-bottom: 6px;
        }
        .amount-box {
            background: #f0f7ff;
            border: 2px dashed #0d6efd;
            border-radius: 10px;
            padding: 12px 20px;
            margin: 12px 0;
        }
        .amount-label {
            font-size: .85rem;
            color: #666;
            margin-bottom: 4px;
        }
        .qr-hint {
            font-size: .85rem;
            color: #666;
            line-height: 1.8;
            background: #f9f9f9;
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>Shopping Cart</h1>
        
        <?php if (!empty($tempItems)): ?>
            <div class="row">
                <div class="col-md-8">
                    <?php foreach ($tempItems as $item): ?>
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="images/<?php echo htmlspecialchars($item['img']); ?>" 
                                         class="img-fluid rounded-start" 
                                         alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                        <p class="card-text">Price: $<?php echo number_format($item['price'], 2); ?></p>
                                        <div class="d-flex align-items-center">
                                            <label>Quantity:</label>
                                            <input type="number" 
                                                   class="form-control ms-2" 
                                                   style="width: 80px;" 
                                                   value="<?php echo $item['quantity']; ?>" 
                                                   min="1" 
                                                   onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                            <button class="btn btn-danger ms-2" 
                                                    onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                                Remove
                                            </button>
                                        </div>
                                        <p class="card-text mt-2">
                                            <strong>Subtotal: $<?php echo number_format($item['subtotal'], 2); ?></strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Order Summary</h5>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <span>Total:</span>
                                <strong>$<?php echo $totalFormatted; ?></strong>
                            </div>
                            <hr>
                            <!-- Sends Telegram notification + opens QR modal -->
                            <form method="post" style="margin:0">
                                <input type="hidden" name="action" value="checkout">
                                <button type="submit" class="btn btn-primary w-100" onclick="showQrCode()">
                                    Proceed to Checkout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="index.php">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- ── QR Code Modal ─────────────────────────────────────────────────────── -->
    <div id="qrModal" class="qr-modal">
        <div class="qr-modal-content">
            <span class="close" onclick="closeQrModal()">&times;</span>
            <h5>📲 Scan to Pay</h5>

            <!-- Your real ABA QR image -->
            <div class="qr-frame">
                <img src="<?php echo $abaQrImage; ?>" alt="ABA QR Code">
            </div>

            <!-- Amount shown clearly so customer can enter it in ABA app -->
            <div class="amount-box">
                <div class="amount-label">Please pay this amount:</div>
                <div class="total-label">💰 $<?php echo $totalFormatted; ?></div>
            </div>

            <div class="qr-hint">
                1️⃣ Scan QR with ABA Mobile<br>
                2️⃣ Enter the amount: <strong>$<?php echo $totalFormatted; ?></strong><br>
                3️⃣ Confirm payment
            </div>
        </div>
    </div>

    <script>
    function updateQuantity(cartId, quantity) {
        fetch('update_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `cart_id=${cartId}&quantity=${quantity}&action=update`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error updating quantity');
            }
        });
    }

    function removeFromCart(cartId) {
        if (confirm('Are you sure you want to remove this item?')) {
            fetch('update_cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `cart_id=${cartId}&action=remove`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error removing item');
                }
            });
        }
    }

    function showQrCode() {
        document.getElementById('qrModal').style.display = 'block';
    }

    // Auto-open modal if coming back from checkout POST
    <?php if (isset($_POST['action']) && $_POST['action'] === 'checkout'): ?>
    window.onload = function() { showQrCode(); };
    <?php endif; ?>

    function closeQrModal() {
        document.getElementById('qrModal').style.display = 'none';
    }

    window.onclick = function(event) {
        var modal = document.getElementById('qrModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
    </script>
</body>
</html>