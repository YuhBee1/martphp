<?php
/**
 * Paramount E-mart — Front Controller / Router
 * All requests flow through here via .htaccess
 */

require_once __DIR__ . '/includes/functions.php';

// Parse the request
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim($uri, '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// ══════════════════════════════════════════════════
// API Routes (return JSON or HTMX partials)
// ══════════════════════════════════════════════════

// Cart API
if (preg_match('#^/api/cart(?:/(.+))?$#', $uri, $m)) {
    require __DIR__ . '/api/cart.php';
    exit;
}

// Orders API
if ($uri === '/api/orders') {
    define('IS_API', true);
    require __DIR__ . '/api/orders.php';
    exit;
}

// Contact form API
if ($uri === '/api/contact') {
    define('IS_API', true);
    require __DIR__ . '/api/contact.php';
    exit;
}

// Support ticket API
if ($uri === '/api/support') {
    define('IS_API', true);
    require __DIR__ . '/api/support.php';
    exit;
}

// Auth API
if ($uri === '/api/auth') {
    define('IS_API', true);
    require __DIR__ . '/api/auth.php';
    exit;
}

// Settings API
if ($uri === '/api/settings') {
    define('IS_API', true);
    require __DIR__ . '/api/settings.php';
    exit;
}

// Upload API
if ($uri === '/api/upload') {
    define('IS_API', true);
    require __DIR__ . '/api/upload.php';
    exit;
}

// Products API (JSON)
if ($uri === '/api/products') {
    define('IS_API', true);
    require __DIR__ . '/api/products.php';
    exit;
}

// Categories API (JSON)
if ($uri === '/api/categories') {
    define('IS_API', true);
    require __DIR__ . '/api/categories.php';
    exit;
}

// Shipments API
if ($uri === '/api/shipments') {
    define('IS_API', true);
    require __DIR__ . '/api/shipments.php';
    exit;
}

// SSE events
if ($uri === '/api/events') {
    define('IS_API', true);
    require __DIR__ . '/api/events.php';
    exit;
}

// ══════════════════════════════════════════════════
// HTMX Partial Routes
// ══════════════════════════════════════════════════

if (preg_match('#^/partials/(.+)$#', $uri, $m)) {
    $partial = str_replace(['..', "\0"], '', $m[1]);
    $file = __DIR__ . '/partials/' . $partial . '.php';
    if (file_exists($file)) {
        require $file;
        exit;
    }
    http_response_code(404);
    echo 'Partial not found';
    exit;
}

// ══════════════════════════════════════════════════
// Page Routes
// ══════════════════════════════════════════════════

switch ($uri) {
    case '/':
        require __DIR__ . '/pages/home.php';
        break;

    case '/admin':
        require __DIR__ . '/pages/admin.php';
        break;

    case '/receipt':
        require __DIR__ . '/pages/receipt.php';
        break;

    case '/tracking':
        require __DIR__ . '/pages/tracking.php';
        break;

    case '/offline':
        require __DIR__ . '/pages/offline.php';
        break;

    case '/health':
        $pdo = db();
        json_response(['ok' => $pdo !== false, 'ts' => time()]);
        break;

    default:
        http_response_code(404);
        require __DIR__ . '/includes/header.php';
        echo '<section class="hero" style="min-height:60vh;display:flex;align-items:center;justify-content:center;">';
        echo '<div style="text-align:center;">';
        echo '<h1 class="hero-title">Page Not Found</h1>';
        echo '<p class="hero-desc">The page you are looking for does not exist.</p>';
        echo '<a href="/" class="hero-cta" style="display:inline-block;margin-top:24px;">← Return Home</a>';
        echo '</div></section>';
        require __DIR__ . '/includes/footer.php';
        break;
}
