<?php
/** Categories JSON API */
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $categories = get_categories();
    echo json_encode(['ok' => true, 'categories' => $categories, 'count' => count($categories)], JSON_UNESCAPED_UNICODE);
    exit;
}

// POST: admin save categories
if ($method === 'POST') {
    admin_require();
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) {
        json_response(['ok' => false, 'error' => 'Invalid data'], 400);
    }

    $pdo = db();
    if ($pdo === false) json_response(['ok' => false, 'error' => 'DB unavailable'], 503);

    try {
        $pdo->beginTransaction();
        $ids = [];
        foreach ($data as $cat) {
            $stmt = $pdo->prepare("INSERT INTO categories (id, name, image, description, sort_order) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), image=VALUES(image), description=VALUES(description), sort_order=VALUES(sort_order)");
            $stmt->execute([
                (int)$cat['id'],
                $cat['name'] ?? '',
                $cat['image'] ?? 'images/logo.png',
                $cat['description'] ?? '',
                (int)($cat['sort_order'] ?? 0),
            ]);
            $ids[] = (int)$cat['id'];
        }
        if (!empty($ids)) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $pdo->prepare("DELETE FROM categories WHERE id NOT IN ($placeholders)")->execute($ids);
        }
        $pdo->commit();
        json_response(['ok' => true, 'count' => count($ids)]);
    } catch (Throwable $e) {
        $pdo->rollBack();
        json_response(['ok' => false, 'error' => 'Save failed'], 500);
    }
}
