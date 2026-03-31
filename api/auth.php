<?php
/** Admin Authentication API */
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$data = [];
$ct = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($ct, 'json')) {
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
} else {
    $data = $_POST;
}

$action = $data['action'] ?? 'login';

cart_init(); // ensure session started

switch ($action) {
    case 'login':
        $username = trim($data['username'] ?? '');
        $password = trim($data['password'] ?? '');

        if (!$username || !$password) {
            if (is_htmx()) {
                echo '<div style="color:#ff6b6b;padding:12px;font-size:13px;">Please enter both username and password.</div>';
            } else {
                json_response(['ok' => false, 'error' => 'Missing credentials'], 400);
            }
            exit;
        }

        // Hash credentials
        $u_hash = hash('sha256', $username);
        $p_hash = hash('sha256', $password);

        // Check against DB stored hashes
        $stored_uh = get_setting('admin_uh');
        $stored_ph = get_setting('admin_ph');

        if ($stored_uh && $stored_ph) {
            if (!hash_equals($stored_uh, $u_hash) || !hash_equals($stored_ph, $p_hash)) {
                if (is_htmx()) {
                    echo '<div style="color:#ff6b6b;padding:12px;font-size:13px;">Invalid credentials. Please try again.</div>';
                } else {
                    json_response(['ok' => false, 'error' => 'Invalid credentials'], 401);
                }
                exit;
            }
        } else {
            // First login — store these credentials
            $pdo = db();
            if ($pdo !== false) {
                try {
                    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (`key` VARCHAR(100) PRIMARY KEY, val TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                    $stmt = $pdo->prepare("INSERT INTO settings (`key`, val) VALUES (?, ?) ON DUPLICATE KEY UPDATE val = VALUES(val)");
                    $stmt->execute(['admin_uh', $u_hash]);
                    $stmt->execute(['admin_ph', $p_hash]);
                } catch (Throwable $e) {}
            }
        }

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_token'] = bin2hex(random_bytes(32));

        if (is_htmx()) {
            header('HX-Redirect: /admin');
            echo 'Redirecting…';
        } else {
            json_response(['ok' => true, 'token' => $_SESSION['admin_token']]);
        }
        break;

    case 'logout':
        unset($_SESSION['admin_logged_in'], $_SESSION['admin_token']);
        if (is_htmx()) {
            header('HX-Redirect: /admin');
            echo 'Logged out';
        } else {
            json_response(['ok' => true]);
        }
        break;

    case 'check':
        json_response(['ok' => admin_check()]);
        break;
}
