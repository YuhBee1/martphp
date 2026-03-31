<?php
/**
 * Paramount E-mart — Shipment Tracking Page
 * Server-side rendered with Leaflet map.
 */
require_once __DIR__ . '/../includes/functions.php';

$tracking_id = trim($_GET['id'] ?? '');
$shipment = null;
if ($tracking_id) {
    $shipment = get_shipment($tracking_id);
}

$page_title = 'Track Your Order — Paramount E-mart Uyo';
$page_desc = 'Track your Paramount E-mart order in real-time. Live GPS shipment tracking from Uyo, Akwa Ibom.';

$statuses = ['Order Placed','Processing','Dispatched','In Transit','Out for Delivery','Delivered','Returned'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>"/>
  <link rel="icon" type="image/png" sizes="32x32" href="/images/icons/favicon-32.png"/>
  <link rel="stylesheet" href="/css/style.css?v=6.0"/>
  <link rel="stylesheet" href="/css/themes.css?v=6.0"/>
  <script src="/js/theme.js?v=6.0"></script>
  <script src="/js/htmx.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    .tracking-wrap { max-width:900px; margin:0 auto; padding:48px 24px 80px; }
    .tracking-hero { text-align:center; margin-bottom:48px; }
    .tracking-hero h1 { font-family:var(--font-display); font-size:clamp(28px,5vw,42px); font-weight:300; margin-bottom:12px; }
    .tracking-hero p { color:var(--gray); font-size:13px; max-width:500px; margin:0 auto 28px; }
    .tracking-search { display:flex; gap:8px; max-width:500px; margin:0 auto; }
    .tracking-search input { flex:1; background:var(--dark2); border:1px solid var(--dark3); color:var(--white); padding:14px 18px; font-family:var(--font-body); font-size:13px; outline:none; }
    .tracking-search button { background:var(--white); color:var(--black); border:none; padding:14px 28px; font-weight:700; font-size:11px; letter-spacing:0.15em; text-transform:uppercase; cursor:pointer; }
    #trackingMap { width:100%; height:350px; margin:28px 0; border:1px solid var(--dark2); }
    .tracking-timeline { margin-top:32px; }
    .tl-step { display:flex; gap:16px; position:relative; padding-bottom:28px; }
    .tl-step:last-child { padding-bottom:0; }
    .tl-step::before { content:''; position:absolute; left:11px; top:28px; bottom:0; width:1px; background:var(--dark3); }
    .tl-step:last-child::before { display:none; }
    .tl-dot { width:24px; height:24px; border-radius:50%; background:var(--dark2); border:2px solid var(--dark3); display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:10px; }
    .tl-step.active .tl-dot { background:#4caf50; border-color:#4caf50; }
    .tl-step.completed .tl-dot { background:#4caf50; border-color:#4caf50; }
    .tl-info h4 { font-size:14px; font-weight:600; margin-bottom:4px; }
    .tl-info p { font-size:12px; color:var(--gray); margin:0; }
    .shipment-details { display:grid; grid-template-columns:1fr 1fr; gap:0; border:1px solid var(--dark2); margin-top:28px; }
    .sd-cell { padding:16px 20px; border-right:1px solid var(--dark2); border-bottom:1px solid var(--dark2); }
    .sd-cell:nth-child(even) { border-right:none; }
    .sd-label { font-size:9px; font-weight:700; letter-spacing:0.2em; text-transform:uppercase; color:var(--gray); margin-bottom:4px; }
    .sd-value { font-size:13px; font-weight:500; }
    @media (max-width:600px) { .shipment-details { grid-template-columns:1fr; } .sd-cell { border-right:none; } .tracking-search { flex-direction:column; } }
  </style>
</head>
<body>
<a href="/" style="display:block;text-align:center;padding:20px;font-size:11px;letter-spacing:0.3em;text-transform:uppercase;color:var(--gray);text-decoration:none;">← PARAMOUNT E-MART</a>

<div class="tracking-wrap">
  <div class="tracking-hero">
    <h1>Track Your Order</h1>
    <p>Enter your tracking ID or order reference to see real-time delivery status and live GPS position.</p>
    <form class="tracking-search" method="get" action="/tracking">
      <input type="text" name="id" value="<?= e($tracking_id) ?>" placeholder="Enter tracking ID (e.g. PES-TRK-ABJ-4827)"/>
      <button type="submit">Track</button>
    </form>
  </div>

  <?php if ($tracking_id && !$shipment): ?>
  <div style="text-align:center;padding:40px;color:var(--gray);">
    <h2 style="font-family:var(--font-display);font-size:24px;font-weight:300;margin-bottom:12px;">Shipment Not Found</h2>
    <p>No shipment found for "<strong><?= e($tracking_id) ?></strong>". Please check the tracking ID and try again.</p>
  </div>
  <?php endif ?>

  <?php if ($shipment):
    $status_index = (int)($shipment['status_index'] ?? 0);
    $origin = $shipment['origin'] ?? [];
    $dest = $shipment['destination'] ?? [];
    $current = $shipment['current_location'] ?? [];
    $history = $shipment['history'] ?? [];
  ?>

  <!-- Shipment Details -->
  <div class="shipment-details">
    <div class="sd-cell"><div class="sd-label">Tracking ID</div><div class="sd-value"><?= e($shipment['id']) ?></div></div>
    <div class="sd-cell"><div class="sd-label">Status</div><div class="sd-value" style="color:#4caf50;"><?= e($shipment['status'] ?? 'Unknown') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Customer</div><div class="sd-value"><?= e($shipment['customer'] ?? '—') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Carrier</div><div class="sd-value"><?= e($shipment['carrier'] ?? '—') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Origin</div><div class="sd-value"><?= e($origin['city'] ?? '—') ?>, <?= e($origin['country'] ?? '') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Destination</div><div class="sd-value"><?= e($dest['city'] ?? '—') ?>, <?= e($dest['country'] ?? '') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Dispatch Date</div><div class="sd-value"><?= e($shipment['dispatch_date'] ?? '—') ?></div></div>
    <div class="sd-cell"><div class="sd-label">Est. Delivery</div><div class="sd-value"><?= e($shipment['estimated_delivery'] ?? '—') ?></div></div>
  </div>

  <!-- Map -->
  <div id="trackingMap"></div>

  <!-- Timeline -->
  <div class="tracking-timeline">
    <h3 style="font-size:9px;font-weight:700;letter-spacing:0.3em;text-transform:uppercase;color:var(--gray);margin-bottom:20px;">Tracking History</h3>
    <?php foreach ($history as $i => $h): ?>
    <div class="tl-step <?= $i <= $status_index ? 'completed' : '' ?> <?= $i === count($history) - 1 ? 'active' : '' ?>">
      <div class="tl-dot">✓</div>
      <div class="tl-info">
        <h4><?= e($h['status'] ?? '') ?></h4>
        <p><?= e($h['location'] ?? '') ?> · <?= e($h['time'] ?? '') ?></p>
        <p><?= e($h['note'] ?? '') ?></p>
      </div>
    </div>
    <?php endforeach ?>
  </div>

  <script>
    var map = L.map('trackingMap').setView([<?= (float)($current['lat'] ?? 5.04) ?>, <?= (float)($current['lng'] ?? 7.91) ?>], 7);
    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      attribution: 'Esri', maxZoom: 18
    }).addTo(map);

    <?php if (!empty($origin['lat'])): ?>
    L.marker([<?= (float)$origin['lat'] ?>, <?= (float)$origin['lng'] ?>]).addTo(map).bindPopup('Origin: <?= e($origin['city'] ?? '') ?>');
    <?php endif ?>
    <?php if (!empty($dest['lat'])): ?>
    L.marker([<?= (float)$dest['lat'] ?>, <?= (float)$dest['lng'] ?>]).addTo(map).bindPopup('Destination: <?= e($dest['city'] ?? '') ?>');
    <?php endif ?>
    <?php if (!empty($current['lat'])): ?>
    L.circleMarker([<?= (float)$current['lat'] ?>, <?= (float)$current['lng'] ?>], {radius:8, color:'#4caf50', fillColor:'#4caf50', fillOpacity:0.9}).addTo(map).bindPopup('Current: <?= e($current['city'] ?? '') ?>');
    <?php endif ?>

    // Fit bounds to show all markers
    <?php if (!empty($origin['lat']) && !empty($dest['lat'])): ?>
    map.fitBounds([[<?= (float)$origin['lat'] ?>,<?= (float)$origin['lng'] ?>],[<?= (float)$dest['lat'] ?>,<?= (float)$dest['lng'] ?>]], {padding:[40,40]});
    <?php endif ?>
  </script>
  <?php endif ?>

</div>

<div style="text-align:center;padding:20px;font-size:11px;color:var(--gray);">
  <a href="/" style="color:var(--gray);text-decoration:none;">© <?= date('Y') ?> Paramount E-mart — Uyo, Akwa Ibom</a>
</div>
</body>
</html>
