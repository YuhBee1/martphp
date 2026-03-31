<?php
/** Settings API */
require_once __DIR__ . '/../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $settings = get_settings();
    // Filter out private keys for non-admin requests
    $private = ['admin_uh', 'admin_ph', 'flutterwaveKey', 'paystackKey', 'ejsServiceId', 'ejsTemplateId', 'ejsPublicKey'];
    if (!admin_check()) {
        foreach ($private as $key) unset($settings[$key]);
    }
    json_response(['ok' => true, 'settings' => $settings]);
}

if ($method === 'POST') {
    admin_require();
    $data = json_decode(file_get_contents('php://input'), true) ?: [];
    $pdo = db();
    if ($pdo === false) json_response(['ok' => false, 'error' => 'DB unavailable'], 503);

    $allowed = ['marquee','storeHero','trustStrip','footerConfig','seo','banner','banners','promoCodes','bulkTiers','socials','trackingText','sectionLabels','deliveryEmail','businessEmail','opayNumber','cryptoUsdtTrc20','cryptoUsdtErc20','cryptoBtc','cryptoEth','flutterwaveKey','paystackKey','ejsServiceId','ejsTemplateId','ejsPublicKey','welcomePopup'];

    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS settings (`key` VARCHAR(100) PRIMARY KEY, val TEXT) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $stmt = $pdo->prepare("INSERT INTO settings (`key`, val) VALUES (?, ?) ON DUPLICATE KEY UPDATE val = VALUES(val)");

        $saved = 0;
        foreach ($data as $key => $value) {
            if (!in_array($key, $allowed)) continue;
            $val = is_array($value) || is_object($value) ? json_encode($value) : (string)$value;
            $stmt->execute([$key, $val]);
            $saved++;
        }
        json_response(['ok' => true, 'saved' => $saved]);
    } catch (Throwable $e) {
        json_response(['ok' => false, 'error' => 'Save failed'], 500);
    }
}
