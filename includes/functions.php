<?php
/**
 * Paramount E-mart — Helper Functions
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/defaults.php';

// ── Session-based Cart ──────────────────────────────
function cart_init(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
}

function cart_get(): array {
    cart_init();
    return $_SESSION['cart'];
}

function cart_add(int $product_id, int $qty = 1): array {
    cart_init();
    foreach ($_SESSION['cart'] as &$item) {
        if ((int)$item['id'] === $product_id) {
            $item['qty'] += $qty;
            return $_SESSION['cart'];
        }
    }
    $product = get_product($product_id);
    if ($product) {
        $_SESSION['cart'][] = [
            'id'    => (int)$product['id'],
            'name'  => $product['name'],
            'price' => (float)$product['price'],
            'image' => $product['image'] ?? 'images/logo.png',
            'qty'   => $qty,
        ];
    }
    return $_SESSION['cart'];
}

function cart_update(int $product_id, int $qty): array {
    cart_init();
    if ($qty <= 0) {
        return cart_remove($product_id);
    }
    foreach ($_SESSION['cart'] as &$item) {
        if ((int)$item['id'] === $product_id) {
            $item['qty'] = $qty;
            break;
        }
    }
    return $_SESSION['cart'];
}

function cart_remove(int $product_id): array {
    cart_init();
    $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], function($item) use ($product_id) {
        return (int)$item['id'] !== $product_id;
    }));
    return $_SESSION['cart'];
}

function cart_clear(): array {
    cart_init();
    $_SESSION['cart'] = [];
    return [];
}

function cart_count(): int {
    cart_init();
    return array_sum(array_column($_SESSION['cart'], 'qty'));
}

function cart_total(): float {
    cart_init();
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['qty'];
    }
    return $total;
}

// ── Products ────────────────────────────────────────
function get_products(array $filters = []): array {
    $pdo = db();
    if ($pdo === false) return default_products();

    try {
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if (!empty($filters['category'])) {
            $sql .= " AND category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['featured'])) {
            $sql .= " AND featured = 1";
        }
        if (!empty($filters['q'])) {
            $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
            $q = '%' . $filters['q'] . '%';
            $params[] = $q;
            $params[] = $q;
            $params[] = $q;
        }
        if (!empty($filters['id'])) {
            $sql .= " AND (pes_id = ? OR id = ?)";
            $params[] = $filters['id'];
            $params[] = $filters['id'];
        }
        if (!empty($filters['stock'])) {
            $sql .= " AND stock = ?";
            $params[] = $filters['stock'];
        }

        $sql .= " ORDER BY featured DESC, id ASC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        return array_map(function($row) {
            $images = json_decode($row['images'] ?? '[]', true);
            if (!is_array($images) || empty($images)) {
                $images = [$row['image'] ?? 'images/logo.png'];
            }
            return [
                'id'          => (int)$row['pes_id'] ?: (int)$row['id'],
                'name'        => $row['name'],
                'price'       => (float)$row['price'],
                'category'    => $row['category'],
                'description' => $row['description'] ?? '',
                'badge'       => $row['badge'] ?: null,
                'stock'       => $row['stock'] ?? 'in-stock',
                'stock_qty'   => (int)($row['stock_qty'] ?? 0),
                'featured'    => (bool)($row['featured'] ?? false),
                'image'       => $images[0] ?? 'images/logo.png',
                'images'      => $images,
                'video'       => $row['video'] ?? null,
            ];
        }, $rows);
    } catch (Throwable $e) {
        error_log('[PEM] get_products failed: ' . $e->getMessage());
        return default_products();
    }
}

function get_product(int $id): ?array {
    $products = get_products(['id' => $id]);
    return $products[0] ?? null;
}

function get_featured_products(): array {
    return get_products(['featured' => true]);
}

// ── Categories ──────────────────────────────────────
function get_categories(): array {
    $pdo = db();
    if ($pdo === false) return default_categories();

    try {
        $stmt = $pdo->query("SELECT * FROM categories ORDER BY sort_order ASC, id ASC");
        $rows = $stmt->fetchAll();
        if (empty($rows)) return default_categories();

        return array_map(function($row) {
            return [
                'id'             => (int)$row['id'],
                'name'           => $row['name'],
                'image'          => $row['image'] ?? 'images/logo.png',
                'description'    => $row['description'] ?? '',
                'age_restricted' => !empty($row['age_restricted']),
                'hidden'         => !empty($row['hidden']),
            ];
        }, $rows);
    } catch (Throwable $e) {
        error_log('[PEM] get_categories failed: ' . $e->getMessage());
        return default_categories();
    }
}

// ── Orders ──────────────────────────────────────────
function get_orders(array $filters = []): array {
    $pdo = db();
    if ($pdo === false) return [];

    try {
        $sql = "SELECT * FROM orders WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['email'])) {
            $sql .= " AND email = ?";
            $params[] = $filters['email'];
        }
        if (!empty($filters['id'])) {
            $sql .= " AND id = ?";
            $params[] = $filters['id'];
        }

        $limit = min((int)($filters['limit'] ?? 100), 500);
        $sql .= " ORDER BY order_date DESC LIMIT ?";
        $params[] = $limit;

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (Throwable $e) {
        error_log('[PEM] get_orders failed: ' . $e->getMessage());
        return [];
    }
}

// ── Settings ────────────────────────────────────────
function get_setting(string $key, $default = null) {
    $pdo = db();
    if ($pdo === false) return $default;

    try {
        $stmt = $pdo->prepare("SELECT val FROM settings WHERE `key` = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        if (!$row) return $default;

        $decoded = json_decode($row['val'], true);
        return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $row['val'];
    } catch (Throwable $e) {
        return $default;
    }
}

function get_settings(): array {
    $pdo = db();
    if ($pdo === false) return [];

    try {
        $stmt = $pdo->query("SELECT `key`, val FROM settings");
        $settings = [];
        foreach ($stmt->fetchAll() as $row) {
            $decoded = json_decode($row['val'], true);
            $settings[$row['key']] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $row['val'];
        }
        return $settings;
    } catch (Throwable $e) {
        return [];
    }
}

// ── Shipments ───────────────────────────────────────
function get_shipment(string $id): ?array {
    $pdo = db();
    if ($pdo === false) return null;

    try {
        $stmt = $pdo->prepare("SELECT * FROM shipments WHERE id = ? OR order_id = ? LIMIT 1");
        $stmt->execute([$id, $id]);
        $row = $stmt->fetch();
        if (!$row) return null;

        $row['origin']           = json_decode($row['origin'] ?? '{}', true);
        $row['destination']      = json_decode($row['destination'] ?? '{}', true);
        $row['current_location'] = json_decode($row['current_location'] ?? '{}', true);
        $row['history']          = json_decode($row['history'] ?? '[]', true);
        return $row;
    } catch (Throwable $e) {
        return null;
    }
}

// ── Formatting ──────────────────────────────────────
function format_price(float $amount): string {
    return '₦' . number_format($amount, 2);
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function is_htmx(): bool {
    return !empty($_SERVER['HTTP_HX_REQUEST']);
}

function product_serial(array $product): string {
    $num = str_pad((string)$product['id'], 5, '0', STR_PAD_LEFT);
    return 'PES-' . $num;
}

function stock_label(string $stock): string {
    return match($stock) {
        'in-stock'     => 'In Stock',
        'limited'      => 'Limited Stock',
        'out-of-stock' => 'Out of Stock',
        default        => 'In Stock',
    };
}

function stock_class(string $stock): string {
    return match($stock) {
        'out-of-stock' => 'out-of-stock',
        'limited'      => 'limited',
        default        => 'in-stock',
    };
}

// ── Admin Auth ──────────────────────────────────────
function admin_check(): bool {
    cart_init();
    return !empty($_SESSION['admin_logged_in']);
}

function admin_require(): void {
    if (!admin_check()) {
        if (is_htmx()) {
            http_response_code(401);
            echo '<div class="toast show">Unauthorized. Please log in.</div>';
            exit;
        }
        header('Location: /admin?login=1');
        exit;
    }
}

function json_response(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
