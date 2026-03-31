<?php
/** Admin Partial: Orders management */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$status_filter = $_GET['status'] ?? '';
$filters = ['limit' => 100];
if ($status_filter) $filters['status'] = $status_filter;

$orders = get_orders($filters);
$statuses = ['', 'pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
?>

<div class="admin-toolbar">
  <div class="admin-filter-row">
    <label style="font-size:12px;color:#888;">Filter by status:</label>
    <?php foreach ($statuses as $s): ?>
    <button class="admin-filter-btn <?= $status_filter === $s ? 'active' : '' ?>"
            hx-get="/partials/admin/orders<?= $s ? '?status=' . $s : '' ?>"
            hx-target="#adminContent" hx-swap="innerHTML">
      <?= $s ? ucfirst($s) : 'All' ?>
    </button>
    <?php endforeach ?>
  </div>
  <span style="color:#888;font-size:12px;"><?= count($orders) ?> orders</span>
</div>

<?php if (empty($orders)): ?>
  <p style="color:#888;padding:20px;">No orders found.</p>
<?php else: ?>
<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Order ID</th><th>Customer</th><th>Email</th><th>Items</th><th>Total</th><th>Gateway</th><th>Status</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $o):
        $items = json_decode($o['items'] ?? '[]', true);
        $item_summary = count($items) . ' item' . (count($items) !== 1 ? 's' : '');
      ?>
      <tr>
        <td><strong><?= e($o['id'] ?? '—') ?></strong></td>
        <td><?= e($o['customer'] ?? '—') ?></td>
        <td style="font-size:11px;"><?= e($o['email'] ?? '—') ?></td>
        <td><?= $item_summary ?></td>
        <td><?= format_price((float)($o['total'] ?? 0)) ?></td>
        <td style="font-size:11px;"><?= e(ucfirst($o['gateway'] ?? '—')) ?></td>
        <td>
          <select class="admin-status-select"
                  hx-post="/api/orders"
                  hx-vals='{"action":"update_status","id":"<?= e($o['id'] ?? '') ?>"}'
                  hx-target="this" hx-swap="outerHTML"
                  name="status"
                  hx-include="this">
            <?php foreach (['pending','paid','processing','shipped','delivered','cancelled'] as $st): ?>
            <option value="<?= $st ?>" <?= ($o['status'] ?? '') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach ?>
          </select>
        </td>
        <td style="font-size:11px;"><?= e($o['order_date'] ?? '—') ?></td>
        <td>
          <a href="/receipt?order=<?= urlencode($o['id'] ?? '') ?>" class="admin-btn-sm" title="Receipt" target="_blank"><i class="fas fa-receipt"></i></a>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>
<?php endif; ?>
