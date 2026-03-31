<?php
/** Shipments API */
require_once __DIR__ . '/../includes/functions.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (!empty($_GET['id'])) {
        $shipment = get_shipment($_GET['id']);
        if ($shipment) {
            // Strip PII for public access
            if (!admin_check()) {
                unset($shipment['email'], $shipment['phone']);
            }
            json_response(['ok' => true, 'shipment' => $shipment]);
        } else {
            json_response(['ok' => false, 'error' => 'Not found'], 404);
        }
    } elseif (!empty($_GET['order_id'])) {
        $shipment = get_shipment($_GET['order_id']);
        if ($shipment) {
            if (!admin_check()) unset($shipment['email'], $shipment['phone']);
            json_response(['ok' => true, 'shipment' => $shipment]);
        } else {
            json_response(['ok' => false, 'error' => 'Not found'], 404);
        }
    } else {
        admin_require();
        $pdo = db();
        $stmt = $pdo->query("SELECT * FROM shipments ORDER BY id DESC LIMIT 200");
        $rows = $stmt->fetchAll();
        json_response(['ok' => true, 'shipments' => $rows]);
    }
}

if ($method === 'POST') {
    admin_require();
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) json_response(['ok' => false, 'error' => 'Invalid data'], 400);

    $pdo = db();
    if ($pdo === false) json_response(['ok' => false, 'error' => 'DB unavailable'], 503);

    $shipments = isset($data['id']) ? [$data] : $data;
    $count = 0;

    foreach ($shipments as $s) {
        try {
            $stmt = $pdo->prepare("INSERT INTO shipments (id, order_id, customer, email, phone, product, origin, destination, current_location, status, status_index, carrier, estimated_delivery, dispatch_date, type, weight, value, history) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE status=VALUES(status), status_index=VALUES(status_index), current_location=VALUES(current_location), history=VALUES(history)");
            $stmt->execute([
                $s['id'], $s['orderId'] ?? $s['order_id'] ?? '', $s['customer'] ?? '', $s['email'] ?? '', $s['phone'] ?? '',
                $s['product'] ?? '', json_encode($s['origin'] ?? []), json_encode($s['destination'] ?? []),
                json_encode($s['currentLocation'] ?? $s['current_location'] ?? []),
                $s['status'] ?? 'Order Placed', (int)($s['statusIndex'] ?? $s['status_index'] ?? 0),
                $s['carrier'] ?? '', $s['estimatedDelivery'] ?? $s['estimated_delivery'] ?? '',
                $s['dispatchDate'] ?? $s['dispatch_date'] ?? '', $s['type'] ?? 'domestic',
                $s['weight'] ?? '', (float)($s['value'] ?? 0),
                json_encode($s['history'] ?? []),
            ]);
            $count++;
        } catch (Throwable $e) {
            error_log('[PEM] Shipment save: ' . $e->getMessage());
        }
    }
    json_response(['ok' => true, 'saved' => $count]);
}
