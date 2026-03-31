<?php
/** Support Ticket API */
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

$name        = trim($data['name'] ?? '');
$email       = trim($data['email'] ?? '');
$order       = trim($data['order'] ?? '');
$category    = trim($data['category'] ?? '');
$priority    = trim($data['priority'] ?? 'Medium');
$description = trim($data['description'] ?? '');

if (!$name || !$email || !$description) {
    if (is_htmx()) {
        echo '<div style="background:rgba(231,76,60,0.1);border:1px solid #e74c3c;color:#ff6b6b;padding:12px;border-radius:4px;font-size:13px;margin-top:12px;">Please fill in Name, Email and Description.</div>';
    } else {
        json_response(['ok' => false, 'error' => 'Missing required fields'], 400);
    }
    exit;
}

$ticket_id = 'TKT-' . strtoupper(substr(md5(microtime(true)), 0, 8));

$pdo = db();
$saved = false;
if ($pdo !== false) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS support_tickets (
            id VARCHAR(20) PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            order_ref VARCHAR(100) DEFAULT NULL,
            category VARCHAR(100) DEFAULT NULL,
            priority VARCHAR(20) DEFAULT 'Medium',
            description TEXT NOT NULL,
            status VARCHAR(20) DEFAULT 'Open',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $stmt = $pdo->prepare("INSERT INTO support_tickets (id, name, email, order_ref, category, priority, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$ticket_id, $name, $email, $order ?: null, $category ?: null, $priority, $description]);
        $saved = true;
    } catch (Throwable $e) {
        error_log('[PEM] Support ticket save failed: ' . $e->getMessage());
    }
}

if (is_htmx()) {
    echo '<div style="background:rgba(76,175,80,0.1);border:1px solid #4caf50;color:#4caf50;padding:14px;border-radius:4px;font-size:13px;margin-top:12px;">';
    echo '✓ <strong>Ticket submitted!</strong> Your ticket ID is <strong>' . e($ticket_id) . '</strong>. We\'ll respond within 24 hours.</div>';
} else {
    json_response(['ok' => true, 'id' => $ticket_id]);
}
