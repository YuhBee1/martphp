<?php
/** Contact Form API */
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

$name    = trim($data['name'] ?? '');
$email   = trim($data['email'] ?? '');
$phone   = trim($data['phone'] ?? '');
$subject = trim($data['subject'] ?? '');
$message = trim($data['message'] ?? '');

if (!$name || !$email || !$message) {
    if (is_htmx()) {
        echo '<div style="background:rgba(231,76,60,0.1);border:1px solid #e74c3c;color:#ff6b6b;padding:12px;border-radius:4px;font-size:13px;margin-top:12px;">Please fill in Name, Email and Message.</div>';
    } else {
        json_response(['ok' => false, 'error' => 'Missing required fields'], 400);
    }
    exit;
}

$pdo = db();
$saved = false;
if ($pdo !== false) {
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS contact_submissions (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            subject VARCHAR(255) DEFAULT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone ?: null, $subject ?: null, $message]);
        $saved = true;
    } catch (Throwable $e) {
        error_log('[PEM] Contact save failed: ' . $e->getMessage());
    }
}

if (is_htmx()) {
    echo '<div style="background:rgba(76,175,80,0.1);border:1px solid #4caf50;color:#4caf50;padding:14px;border-radius:4px;font-size:13px;margin-top:12px;">';
    echo '✓ <strong>Message sent!</strong> We\'ll get back to you within 24 hours.</div>';
} else {
    json_response(['ok' => true, 'saved' => $saved]);
}
