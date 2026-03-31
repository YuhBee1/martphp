<?php
/** HTMX Partial: Order history lookup by email */
require_once __DIR__ . '/../includes/functions.php';

$email = trim($_GET['email'] ?? '');

if (empty($email)) {
    echo '<p style="color:var(--gray);font-size:13px;">Please enter your email address.</p>';
    exit;
}

$orders = get_orders(['email' => $email, 'limit' => 20]);

if (empty($orders)):
?>
<div style="padding:20px 0;color:var(--gray);font-size:13px;">
  <p>No orders found for <strong><?= e($email) ?></strong>.</p>
  <p style="margin-top:8px;">Make sure you used the same email at checkout, or try a different address.</p>
</div>
<?php else: ?>
<div style="margin-top:16px;">
  <p style="font-size:12px;color:var(--gray);margin-bottom:16px;"><?= count($orders) ?> order<?= count($orders) !== 1 ? 's' : '' ?> found for <?= e($email) ?></p>
  <?php foreach ($orders as $order): ?>
  <div class="order-history-card" style="border:1px solid var(--dark2);padding:16px 20px;margin-bottom:12px;">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--gray);">Order ID</div>
        <div style="font-size:14px;font-weight:600;"><?= e($order['id'] ?? '—') ?></div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--gray);">Status</div>
        <div style="font-size:13px;font-weight:600;color:#4caf50;"><?= e(ucfirst($order['status'] ?? 'pending')) ?></div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--gray);">Total</div>
        <div style="font-size:14px;font-weight:600;"><?= format_price((float)($order['total'] ?? 0)) ?></div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--gray);">Date</div>
        <div style="font-size:13px;"><?= e($order['order_date'] ?? '—') ?></div>
      </div>
    </div>
    <div style="margin-top:12px;display:flex;gap:8px;">
      <a href="/receipt?order=<?= urlencode($order['id'] ?? '') ?>" class="rcpt-btn" style="font-size:10px;padding:8px 16px;">View Receipt</a>
      <a href="/tracking?id=<?= urlencode($order['tracking_id'] ?? $order['id'] ?? '') ?>" class="rcpt-btn" style="font-size:10px;padding:8px 16px;">Track</a>
    </div>
  </div>
  <?php endforeach ?>
</div>
<?php endif; ?>
