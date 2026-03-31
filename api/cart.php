<?php
/** Cart API — session-based cart with HTMX partial responses */
require_once __DIR__ . '/../includes/functions.php';

$action = $m[1] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Return JSON for badge updates, HTML partial for HTMX swaps
    $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
    if (str_contains($accept, 'application/json')) {
        json_response([
            'ok'              => true,
            'count'           => cart_count(),
            'total'           => cart_total(),
            'total_formatted' => format_price(cart_total()),
            'items'           => cart_get(),
        ]);
    }
    require __DIR__ . '/../partials/cart-items.php';
    exit;
}

if ($method !== 'POST') {
    http_response_code(405);
    exit;
}

// Parse JSON body or form data
$data = [];
$ct = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($ct, 'json')) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
} else {
    $data = $_POST;
}

$product_id = (int)($data['product_id'] ?? 0);
$qty = (int)($data['qty'] ?? 1);

switch ($action) {
    case 'add':
        cart_add($product_id, $qty ?: 1);
        break;

    case 'update':
        cart_update($product_id, $qty);
        break;

    case 'remove':
        cart_remove($product_id);
        break;

    case 'clear':
        cart_clear();
        break;

    default:
        http_response_code(404);
        echo 'Unknown cart action';
        exit;
}

// Return updated cart items HTML for HTMX
if (is_htmx()) {
    require __DIR__ . '/../partials/cart-items.php';
} else {
    json_response([
        'ok'              => true,
        'count'           => cart_count(),
        'total'           => cart_total(),
        'total_formatted' => format_price(cart_total()),
        'items'           => cart_get(),
    ]);
}
