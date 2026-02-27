<?php
// ── Product catalogue ──────────────────────────────────────────────────────────
$products = [
    1 => ['name' => 'iPhone 16 Pro',    'price' => 999.00,  'image' => 'https://store.storeimages.cdn-apple.com/4668/as-images.apple.com/is/iphone-16-pro-finish-select-202409-6-9inch-deserttitanium?wid=400&hei=400&fmt=jpeg&qlt=90'],
    2 => ['name' => 'iPhone 16',        'price' => 799.00,  'image' => 'https://store.storeimages.cdn-apple.com/4668/as-images.apple.com/is/iphone-16-finish-select-202409-6-1inch-ultramarine?wid=400&hei=400&fmt=jpeg&qlt=90'],
    3 => ['name' => 'AirPods Pro 2',    'price' => 249.00,  'image' => 'https://store.storeimages.cdn-apple.com/4668/as-images.apple.com/is/MXK73?wid=400&hei=400&fmt=jpeg&qlt=90'],
    4 => ['name' => 'Apple Watch S10',  'price' => 399.00,  'image' => 'https://store.storeimages.cdn-apple.com/4668/as-images.apple.com/is/watch-s10-case-unselect-gallery-1-202409?wid=400&hei=400&fmt=jpeg&qlt=90'],
];

// ── Cart logic (session-based) ─────────────────────────────────────────────────
session_start();
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

$action = $_POST['action'] ?? '';
$pid    = (int)($_POST['product_id'] ?? 0);

if ($action === 'add' && isset($products[$pid])) {
    $_SESSION['cart'][$pid] = ($_SESSION['cart'][$pid] ?? 0) + 1;
}
if ($action === 'remove' && isset($_SESSION['cart'][$pid])) {
    $_SESSION['cart'][$pid]--;
    if ($_SESSION['cart'][$pid] <= 0) unset($_SESSION['cart'][$pid]);
}
if ($action === 'clear') $_SESSION['cart'] = [];

// ── Calculate total ────────────────────────────────────────────────────────────
$total = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    $total += $products[$id]['price'] * $qty;
}
$totalFormatted = number_format($total, 2);

// ── QR code URL (encodes payment info into QR) ─────────────────────────────────
// Replace YOUR_PAYMENT_LINK with your real payment URL / ABA / KHQR endpoint
$paymentData  = urlencode("PAY|Total:$" . $totalFormatted . "|Ref:" . time());
$qrSize       = 280;
$qrUrl        = "https://api.qrserver.com/v1/create-qr-code/?size={$qrSize}x{$qrSize}&data={$paymentData}&margin=10";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Shop – Scan to Pay</title>
<style>
  /* ── Reset & base ──────────────────────────────────────────────────────────── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
         background: #f0f2f5; color: #1a1a2e; min-height: 100vh; }

  /* ── Layout ────────────────────────────────────────────────────────────────── */
  .page { max-width: 1100px; margin: 0 auto; padding: 32px 20px; }
  h1   { font-size: 2rem; font-weight: 700; margin-bottom: 8px; color: #0d1117; }
  .subtitle { color: #6e7681; margin-bottom: 32px; }

  .grid { display: grid; grid-template-columns: 1fr 360px; gap: 28px; }
  @media(max-width:760px){ .grid { grid-template-columns: 1fr; } }

  /* ── Product cards ─────────────────────────────────────────────────────────── */
  .products { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
  .card {
    background: #fff; border-radius: 16px; overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,.08); transition: transform .2s, box-shadow .2s;
  }
  .card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12); }
  .card img  { width: 100%; height: 160px; object-fit: contain; background: #f8f9fa; padding: 12px; }
  .card-body { padding: 14px; }
  .card-name  { font-weight: 600; font-size: .95rem; margin-bottom: 4px; }
  .card-price { color: #2563eb; font-weight: 700; margin-bottom: 12px; }
  .btn-add {
    width: 100%; padding: 9px; border: none; border-radius: 8px;
    background: #2563eb; color: #fff; font-weight: 600; cursor: pointer;
    transition: background .2s;
  }
  .btn-add:hover { background: #1d4ed8; }

  /* ── Cart panel ────────────────────────────────────────────────────────────── */
  .cart-panel {
    background: #fff; border-radius: 16px; padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,.08); height: fit-content; position: sticky; top: 20px;
  }
  .cart-panel h2 { font-size: 1.25rem; margin-bottom: 18px; border-bottom: 1px solid #e5e7eb; padding-bottom: 12px; }
  .cart-item { display: flex; align-items: center; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f3f4f6; }
  .cart-item img { width: 48px; height: 48px; object-fit: contain; border-radius: 8px; background: #f8f9fa; }
  .cart-item-info { flex: 1; }
  .cart-item-name  { font-size: .85rem; font-weight: 600; }
  .cart-item-price { font-size: .8rem; color: #6e7681; }
  .qty-controls { display: flex; align-items: center; gap: 6px; }
  .qty-btn {
    width: 26px; height: 26px; border: 1px solid #d1d5db; border-radius: 6px;
    background: #fff; cursor: pointer; font-size: 1rem; display: flex;
    align-items: center; justify-content: center; transition: background .15s;
  }
  .qty-btn:hover { background: #f3f4f6; }
  .qty-num { font-weight: 600; font-size: .9rem; min-width: 20px; text-align: center; }
  .cart-empty { text-align: center; color: #9ca3af; padding: 24px 0; font-size: .9rem; }
  .cart-total { margin-top: 14px; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.1rem; }
  .btn-checkout {
    width: 100%; margin-top: 16px; padding: 13px; border: none; border-radius: 10px;
    background: #2563eb; color: #fff; font-size: 1rem; font-weight: 700;
    cursor: pointer; transition: background .2s;
  }
  .btn-checkout:hover { background: #1d4ed8; }
  .btn-checkout:disabled { background: #93c5fd; cursor: not-allowed; }

  /* ── Modal ─────────────────────────────────────────────────────────────────── */
  .overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,.45); backdrop-filter: blur(4px);
    z-index: 1000; align-items: center; justify-content: center;
  }
  .overlay.active { display: flex; }
  .modal {
    background: #fff; border-radius: 20px; padding: 36px 40px;
    width: 360px; max-width: 95vw; text-align: center;
    box-shadow: 0 24px 64px rgba(0,0,0,.25);
    animation: popIn .25s ease;
  }
  @keyframes popIn { from { transform: scale(.88); opacity: 0; } to { transform: scale(1); opacity: 1; } }
  .modal-close {
    position: absolute; top: 12px; right: 16px;
    background: none; border: none; font-size: 1.4rem; cursor: pointer; color: #6e7681;
  }
  .modal-wrap { position: relative; }
  .modal h3 { font-size: 1.2rem; font-weight: 700; margin-bottom: 20px; }
  .qr-box {
    border: 2px solid #e5e7eb; border-radius: 14px; padding: 16px;
    display: inline-block; margin-bottom: 18px; background: #fff;
  }
  .qr-box img { display: block; width: 240px; height: 240px; }
  .modal-total { font-size: 1.5rem; font-weight: 800; color: #2563eb; margin-bottom: 6px; }
  .modal-hint  { font-size: .82rem; color: #9ca3af; }

  /* ── Toast ─────────────────────────────────────────────────────────────────── */
  .toast {
    position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%) translateY(80px);
    background: #1a1a2e; color: #fff; padding: 10px 22px; border-radius: 999px;
    font-size: .88rem; transition: transform .35s; z-index: 2000; pointer-events: none;
  }
  .toast.show { transform: translateX(-50%) translateY(0); }
</style>
</head>
<body>
<div class="page">
  <h1>🛍️ Shop</h1>
  <p class="subtitle">Pick your products, then scan the QR to pay.</p>

  <div class="grid">
    <!-- Left: product grid -->
    <div>
      <div class="products">
        <?php foreach ($products as $id => $p): ?>
        <div class="card">
          <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
               onerror="this.src='https://via.placeholder.com/200x160?text=Product'">
          <div class="card-body">
            <div class="card-name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="card-price">$<?= number_format($p['price'], 2) ?></div>
            <form method="post">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= $id ?>">
              <button class="btn-add" type="submit">+ Add to Cart</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Right: cart -->
    <div class="cart-panel">
      <h2>🛒 Cart</h2>

      <?php if (empty($_SESSION['cart'])): ?>
        <p class="cart-empty">Your cart is empty.<br>Add some products!</p>
      <?php else: ?>
        <?php foreach ($_SESSION['cart'] as $id => $qty): $p = $products[$id]; ?>
        <div class="cart-item">
          <img src="<?= htmlspecialchars($p['image']) ?>" alt=""
               onerror="this.src='https://via.placeholder.com/48?text=?'">
          <div class="cart-item-info">
            <div class="cart-item-name"><?= htmlspecialchars($p['name']) ?></div>
            <div class="cart-item-price">$<?= number_format($p['price'], 2) ?> × <?= $qty ?></div>
          </div>
          <div class="qty-controls">
            <form method="post" style="display:contents">
              <input type="hidden" name="action" value="remove">
              <input type="hidden" name="product_id" value="<?= $id ?>">
              <button class="qty-btn" type="submit">−</button>
            </form>
            <span class="qty-num"><?= $qty ?></span>
            <form method="post" style="display:contents">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?= $id ?>">
              <button class="qty-btn" type="submit">+</button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>

        <div class="cart-total">
          <span>Total</span>
          <span>$<?= $totalFormatted ?></span>
        </div>
      <?php endif; ?>

      <button class="btn-checkout"
              <?= empty($_SESSION['cart']) ? 'disabled' : '' ?>
              onclick="openModal()">
        Proceed to Checkout
      </button>

      <?php if (!empty($_SESSION['cart'])): ?>
      <form method="post" style="margin-top:10px">
        <input type="hidden" name="action" value="clear">
        <button type="submit" style="width:100%;padding:8px;border:1px solid #e5e7eb;
                border-radius:8px;background:#fff;cursor:pointer;color:#6e7681;font-size:.85rem;">
          🗑 Clear Cart
        </button>
      </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ── Modal ──────────────────────────────────────────────────────────────────── -->
<div class="overlay" id="overlay" onclick="handleOverlayClick(event)">
  <div class="modal modal-wrap">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <h3>📲 Scan to Pay</h3>
    <div class="qr-box">
      <img id="qrImg" src="<?= $qrUrl ?>" alt="QR Code">
    </div>
    <div class="modal-total">Total: $<?= $totalFormatted ?></div>
    <div class="modal-hint">Scan this QR code with your banking or payment app.</div>
  </div>
</div>

<!-- ── Toast ──────────────────────────────────────────────────────────────────── -->
<div class="toast" id="toast">Added to cart!</div>

<script>
  function openModal()  { document.getElementById('overlay').classList.add('active'); }
  function closeModal() { document.getElementById('overlay').classList.remove('active'); }
  function handleOverlayClick(e) { if (e.target === document.getElementById('overlay')) closeModal(); }

  // Show toast when cart changes (if redirected back after add)
  <?php if ($action === 'add' && isset($products[$pid])): ?>
  (function(){
    const t = document.getElementById('toast');
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2200);
  })();
  <?php endif; ?>
</script>
</body>
</html>