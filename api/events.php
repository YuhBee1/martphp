<?php
/** SSE Events stream */
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('X-Accel-Buffering: no');

$last_id = (int)($_SERVER['HTTP_LAST_EVENT_ID'] ?? 0);
$start = time();
$timeout = 60;

$pdo = db();
if ($pdo === false) {
    echo "event: error\ndata: Database unavailable\n\n";
    exit;
}

try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notify_log (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        type VARCHAR(50) NOT NULL DEFAULT 'products',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        KEY idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Throwable $e) {}

while ((time() - $start) < $timeout) {
    try {
        $stmt = $pdo->prepare("SELECT id, type FROM notify_log WHERE id > ? ORDER BY id ASC LIMIT 10");
        $stmt->execute([$last_id]);
        $events = $stmt->fetchAll();

        foreach ($events as $event) {
            echo "id: {$event['id']}\nevent: update\ndata: {$event['type']}\n\n";
            $last_id = (int)$event['id'];
        }

        if (!empty($events)) {
            ob_flush();
            flush();
        }
    } catch (Throwable $e) {
        break;
    }

    sleep(2);

    if (connection_aborted()) break;
}

echo "event: reconnect\ndata: timeout\n\n";
