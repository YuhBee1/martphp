<?php
/** Orders API */
require_once __DIR__ . '/../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $data = [];
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($ct, 'json')) {
        $data = json_decode(file_get_contents('php://input'), true) ?: [];
    } else {
        $data = $_POST;
    }

    $customer = trim($data['customer'] ?? '');
    $email    = trim($data['email'] ?? '');
    $phone    = trim($data['phone'] ?? '');
    $address  = trim($data['address'] ?? '');
    $gateway  = trim($data['gateway'] ?? 'flutterwave');
    $promo    = trim($data['promo_code'] ?? '');
    $zone     = trim($data['delivery_zone'] ?? '');

    if (!$customer || !$email || !$address) {
        if (is_htmx()) {
            echo '<div class="pes-form-msg" style="background:rgba(231,76,60,0.1);border:1px solid #e74c3c;color:#ff6b6b;padding:12px;margin-top:12px;font-size:13px;">Please fill in all required fields.</div>';
        } else {
            json_response(['ok' => false, 'error' => 'Missing required fields'], 400);
        }
        exit;
    }

    $cart = cart_get();
    if (empty($cart)) {
        if (is_htmx()) {
            echo '<div class="pes-form-msg" style="background:rgba(231,76,60,0.1);border:1px solid #e74c3c;color:#ff6b6b;padding:12px;margin-top:12px;font-size:13px;">Your cart is empty.</div>';
        } else {
            json_response(['ok' => false, 'error' => 'Cart is empty'], 400);
        }
        exit;
    }

    $subtotal = cart_total();
    $delivery_fee = 0;
    $zones = default_delivery_zones();
    if (isset($zones[$zone])) {
        $delivery_fee = $zones[$zone];
    }
    $total = $subtotal + $delivery_fee;

    $order_id = 'PES-' . strtoupper(substr(md5(microtime()), 0, 8));
    $reference = 'REF-' . strtoupper(substr(md5(uniqid()), 0, 12));

    $pdo = db();
    if ($pdo !== false) {
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (id, customer, email, phone, address, items, total, raw_total, delivery_fee, promo_code, reference, gateway, status, order_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
            $stmt->execute([
                $order_id, $customer, $email, $phone, $address,
                json_encode($cart), $total, $subtotal, $delivery_fee,
                $promo ?: null, $reference, $gateway,
            ]);
        } catch (Throwable $e) {
            error_log('[PEM] Order save failed: ' . $e->getMessage());
        }
    }

    // Clear cart after successful order
    cart_clear();

    if (is_htmx()) {
        echo '<div style="padding:40px 20px;text-align:center;">';
        echo '<div style="font-size:48px;margin-bottom:16px;">✓</div>';
        echo '<h2 style="font-family:var(--font-display);font-size:28px;font-weight:300;margin-bottom:12px;">Order Placed!</h2>';
        echo '<p style="color:var(--gray);font-size:13px;margin-bottom:8px;">Order ID: <strong>' . e($order_id) . '</strong></p>';
        echo '<p style="color:var(--gray);font-size:13px;margin-bottom:24px;">We\'ll send a confirmation to <strong>' . e($email) . '</strong></p>';
        echo '<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">';
        echo '<a href="/receipt?order=' . urlencode($order_id) . '" class="hero-cta" style="display:inline-block;">View Receipt</a>';
        echo '<a href="/" class="hero-cta-ghost" style="display:inline-block;">Continue Shopping</a>';
        echo '</div></div>';
        echo '<script>document.getElementById("cartCount").textContent="0";if(document.getElementById("mobCartCount"))document.getElementById("mobCartCount").textContent="0";</script>';
    } else {
        json_response(['ok' => true, 'order_id' => $order_id, 'reference' => $reference, 'total' => $total]);
    }
    exit;
}

// GET: fetch orders
if ($method === 'GET') {
    $filters = [];
    if (!empty($_GET['email']))  $filters['email']  = $_GET['email'];
    if (!empty($_GET['status'])) $filters['status'] = $_GET['status'];
    if (!empty($_GET['id']))     $filters['id']     = $_GET['id'];
    $filters['limit'] = $_GET['limit'] ?? 100;

    $orders = get_orders($filters);
    json_response(['ok' => true, 'orders' => $orders, 'count' => count($orders)]);
}
