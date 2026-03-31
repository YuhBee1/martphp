<?php
/** Admin Partial: Shipments management */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$pdo = db();
$shipments = [];
if ($pdo !== false) {
    try {
        $stmt = $pdo->query("SELECT * FROM shipments ORDER BY id DESC LIMIT 100");
        $shipments = $stmt->fetchAll();
    } catch (Throwable $e) {}
}

$statuses = ['Order Placed','Processing','Dispatched','In Transit','Out for Delivery','Delivered','Returned'];
?>

<div class="admin-toolbar">
  <span style="color:#888;font-size:12px;"><?= count($shipments) ?> shipments</span>
</div>

<?php if (empty($shipments)): ?>
  <p style="color:#888;padding:20px;">No shipments found.</p>
<?php else: ?>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Tracking ID</th><th>Order ID</th><th>Customer</th><th>Product</th><th>Status</th><th>Carrier</th><th>Est. Delivery</th></tr>
    </thead>
    <tbody>
      <?php foreach ($shipments as $s): ?>
      <tr>
        <td><strong><?= e($s['id'] ?? '—') ?></strong></td>
        <td><?= e($s['order_id'] ?? '—') ?></td>
        <td><?= e($s['customer'] ?? '—') ?></td>
        <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;"><?= e($s['product'] ?? '—') ?></td>
        <td><span class="status-badge"><?= e($s['status'] ?? '—') ?></span></td>
        <td><?= e($s['carrier'] ?? '—') ?></td>
        <td><?= e($s['estimated_delivery'] ?? '—') ?></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
