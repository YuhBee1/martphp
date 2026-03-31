<?php
/**
 * Paramount E-mart — Order Receipt Page
 * Server-side rendered receipt using PHP.
 */
require_once __DIR__ . '/../includes/functions.php';

$order_id = trim($_GET['order'] ?? '');
$order = null;

if ($order_id) {
    $orders = get_orders(['id' => $order_id]);
    $order = $orders[0] ?? null;
}

$page_title = $order ? 'Receipt ' . $order_id . ' — Paramount E-mart' : 'Order Receipt — Paramount E-mart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title><?= e($page_title) ?></title>
  <meta name="robots" content="noindex, nofollow"/>
  <link rel="icon" type="image/png" sizes="32x32" href="/images/icons/favicon-32.png"/>
  <link rel="stylesheet" href="/css/style.css?v=6.0"/>
  <link rel="stylesheet" href="/css/themes.css?v=6.0"/>
  <script src="/js/theme.js?v=6.0"></script>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <style>
    body { background: var(--black); color: var(--white); font-family: var(--font-body); }
    .rcpt-wrap { max-width: 680px; margin: 0 auto; padding: 48px 24px 80px; }
    .rcpt-header { display:flex; align-items:center; justify-content:space-between; padding-bottom:28px; border-bottom:1px solid var(--dark2); margin-bottom:36px; flex-wrap:wrap; gap:16px; }
    .rcpt-brand { font-size:13px; font-weight:700; letter-spacing:0.3em; text-transform:uppercase; }
    .rcpt-brand span { display:block; font-size:9px; font-weight:400; letter-spacing:0.2em; color:var(--gray); margin-top:3px; }
    .rcpt-badge { display:flex; align-items:center; gap:8px; background:rgba(76,175,80,0.1); border:1px solid rgba(76,175,80,0.3); padding:8px 16px; font-size:10px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:#4caf50; }
    .rcpt-badge-dot { width:7px; height:7px; background:#4caf50; border-radius:50%; }
    .rcpt-title { font-family:var(--font-display); font-size:clamp(32px,6vw,52px); font-weight:300; margin-bottom:6px; }
    .rcpt-subtitle { font-size:12px; color:var(--gray); letter-spacing:0.1em; margin-bottom:36px; }
    .rcpt-meta { display:grid; grid-template-columns:1fr 1fr; gap:0; border:1px solid var(--dark2); margin-bottom:32px; }
    .rcpt-meta-cell { padding:16px 20px; border-right:1px solid var(--dark2); border-bottom:1px solid var(--dark2); }
    .rcpt-meta-cell:nth-child(even) { border-right:none; }
    .rcpt-meta-label { font-size:9px; font-weight:700; letter-spacing:0.25em; text-transform:uppercase; color:var(--gray); margin-bottom:5px; }
    .rcpt-meta-value { font-size:13px; color:var(--white); font-weight:500; word-break:break-all; }
    .rcpt-section-title { font-size:9px; font-weight:700; letter-spacing:0.3em; text-transform:uppercase; color:var(--gray); margin-bottom:12px; }
    .rcpt-items { width:100%; border-collapse:collapse; margin-bottom:8px; }
    .rcpt-items th { font-size:9px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:var(--gray); padding:10px 12px; border-bottom:1px solid var(--dark2); text-align:left; }
    .rcpt-items th:last-child { text-align:right; }
    .rcpt-items td { padding:14px 12px; border-bottom:1px solid var(--dark3); font-size:13px; }
    .rcpt-items td:last-child { text-align:right; font-weight:600; }
    .rcpt-totals { margin-top:4px; border:1px solid var(--dark2); padding:16px 20px; margin-bottom:32px; }
    .rcpt-total-row { display:flex; justify-content:space-between; font-size:12px; color:var(--gray); padding:5px 0; }
    .rcpt-total-row.grand { font-family:var(--font-display); font-size:22px; font-weight:300; color:var(--white); margin-top:12px; padding-top:12px; border-top:1px solid var(--dark2); }
    .rcpt-tracking { background:#0a140a; border:1px solid #2d4a2d; padding:20px 24px; margin-bottom:32px; }
    .rcpt-tracking-label { font-size:9px; font-weight:700; letter-spacing:0.3em; text-transform:uppercase; color:#4caf50; margin-bottom:8px; }
    .rcpt-tracking-id { font-size:20px; font-weight:700; letter-spacing:0.15em; color:var(--white); margin-bottom:10px; }
    .rcpt-tracking-note { font-size:11px; color:var(--gray); line-height:1.7; margin-bottom:14px; }
    .rcpt-track-btn { display:inline-block; background:#4caf50; color:#000; padding:10px 24px; font-size:10px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; text-decoration:none; border:none; cursor:pointer; }
    .rcpt-actions { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:36px; }
    .rcpt-btn { padding:14px 28px; font-size:11px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; cursor:pointer; border:1px solid var(--mid); background:none; color:var(--white); text-decoration:none; display:inline-block; }
    .rcpt-btn:hover { background:var(--dark2); }
    .rcpt-btn.primary { background:var(--white); color:var(--black); border-color:var(--white); }
    .rcpt-footer { border-top:1px solid var(--dark2); padding-top:24px; font-size:11px; color:var(--gray); line-height:1.8; text-align:center; }
    .rcpt-empty { text-align:center; padding:80px 24px; }
    .rcpt-empty h2 { font-family:var(--font-display); font-size:32px; font-weight:300; margin-bottom:12px; }
    .rcpt-empty p { color:var(--gray); font-size:13px; margin-bottom:28px; }
    @media print { body { background:#fff!important; color:#000!important; } .rcpt-actions { display:none!important; } * { color:#000!important; } }
    @media (max-width:480px) { .rcpt-meta { grid-template-columns:1fr; } .rcpt-actions { flex-direction:column; } .rcpt-btn { width:100%; text-align:center; } }
  </style>
</head>
<body>
<div class="rcpt-wrap">

<?php if (!$order): ?>
  <div class="rcpt-empty">
    <h2>Receipt Not Found</h2>
    <p><?= $order_id ? 'Order <strong>' . e($order_id) . '</strong> was not found.' : 'No order ID was provided.' ?></p>
    <a href="/" class="rcpt-btn primary">Return to Store</a>
  </div>
<?php else:
  $items = json_decode($order['items'] ?? '[]', true);
  $raw_total = (float)($order['raw_total'] ?? $order['total'] ?? 0);
  $delivery_fee = (float)($order['delivery_fee'] ?? 0);
  $total = (float)($order['total'] ?? 0);
  $tracking_id = $order['tracking_id'] ?? '';
?>
  <div class="rcpt-header">
    <div class="rcpt-brand">PARAMOUNT E-STORE<span>Uyo, Akwa Ibom State, Nigeria</span></div>
    <div class="rcpt-badge"><div class="rcpt-badge-dot"></div>Payment Confirmed</div>
  </div>

  <h1 class="rcpt-title">Order Receipt</h1>
  <p class="rcpt-subtitle">Issued <?= date('j F Y') ?></p>

  <div class="rcpt-meta">
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Order ID</div><div class="rcpt-meta-value"><?= e($order['id']) ?></div></div>
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Payment Reference</div><div class="rcpt-meta-value"><?= e($order['reference'] ?? '—') ?></div></div>
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Customer</div><div class="rcpt-meta-value"><?= e($order['customer'] ?? '—') ?></div></div>
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Date</div><div class="rcpt-meta-value"><?= e($order['order_date'] ?? date('Y-m-d')) ?></div></div>
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Email</div><div class="rcpt-meta-value"><?= e($order['email'] ?? '—') ?></div></div>
    <div class="rcpt-meta-cell"><div class="rcpt-meta-label">Phone</div><div class="rcpt-meta-value"><?= e($order['phone'] ?? '—') ?></div></div>
    <div class="rcpt-meta-cell" style="grid-column:1/-1;border-right:none;">
      <div class="rcpt-meta-label">Delivery Address</div>
      <div class="rcpt-meta-value"><?= e($order['address'] ?? '—') ?></div>
    </div>
  </div>

  <div class="rcpt-section-title">Items Ordered</div>
  <table class="rcpt-items">
    <thead><tr><th>Product</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Subtotal</th></tr></thead>
    <tbody>
      <?php foreach ($items as $item): ?>
      <tr>
        <td><?= e($item['name'] ?? '—') ?></td>
        <td style="text-align:center;"><?= (int)($item['qty'] ?? 1) ?></td>
        <td style="text-align:right;font-weight:600;"><?= format_price(($item['price'] ?? 0) * ($item['qty'] ?? 1)) ?></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>

  <div class="rcpt-totals">
    <div class="rcpt-total-row"><span>Subtotal</span><span><?= format_price($raw_total) ?></span></div>
    <?php if ($order['promo_code'] ?? ''): ?>
    <div class="rcpt-total-row" style="color:#4caf50;"><span>Promo Code (<?= e($order['promo_code']) ?>)</span><span>Applied</span></div>
    <?php endif ?>
    <div class="rcpt-total-row"><span>Delivery Fee</span><span><?= $delivery_fee > 0 ? format_price($delivery_fee) : 'Free' ?></span></div>
    <div class="rcpt-total-row grand"><span>Total Paid</span><span><?= format_price($total) ?></span></div>
  </div>

  <?php if ($tracking_id): ?>
  <div class="rcpt-tracking">
    <div class="rcpt-tracking-label">Shipment Tracking ID</div>
    <div class="rcpt-tracking-id"><?= e($tracking_id) ?></div>
    <div class="rcpt-tracking-note">Your order is on its way. Use the tracking ID above to follow your delivery in real time.</div>
    <a href="/tracking?id=<?= urlencode($tracking_id) ?>" class="rcpt-track-btn">Track My Order →</a>
  </div>
  <?php endif ?>

  <div class="rcpt-actions">
    <button class="rcpt-btn primary" onclick="window.print()">🖨 Print Receipt</button>
    <a href="/" class="rcpt-btn">← Continue Shopping</a>
  </div>

  <div class="rcpt-footer">
    <strong>Paramount E-mart</strong> · Uyo, Akwa Ibom State, Nigeria<br/>
    Phone: <?= SITE_PHONE ?> · Email: <?= SITE_EMAIL ?><br/>
    Thank you for shopping with us. Keep this receipt for your records.
  </div>
<?php endif ?>

</div>
</body>
</html>
