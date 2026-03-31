<?php
/** Admin Partial: Dashboard */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$products = get_products();
$orders = get_orders(['limit' => 50]);
$categories = get_categories();

$total_revenue = array_sum(array_column($orders, 'total'));
$pending_orders = count(array_filter($orders, fn($o) => ($o['status'] ?? '') === 'pending'));
$today_orders = count(array_filter($orders, fn($o) => str_starts_with($o['order_date'] ?? '', date('Y-m-d'))));
?>

<div class="dashboard-stats">
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-box-open"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= count($products) ?></div>
      <div class="stat-label">Products</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= count($orders) ?></div>
      <div class="stat-label">Total Orders</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-clock"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $pending_orders ?></div>
      <div class="stat-label">Pending Orders</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-naira-sign"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= format_price($total_revenue) ?></div>
      <div class="stat-label">Revenue</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-tags"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= count($categories) ?></div>
      <div class="stat-label">Categories</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $today_orders ?></div>
      <div class="stat-label">Today's Orders</div>
    </div>
  </div>
</div>

<!-- Recent Orders -->
<div class="admin-section">
  <h2 class="admin-section-title">Recent Orders</h2>
  <?php if (empty($orders)): ?>
    <p style="color:#888;padding:20px;">No orders yet.</p>
  <?php else: ?>
  <div class="admin-table-wrap">
    <table class="admin-table">
      <thead>
        <tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
      </thead>
      <tbody>
        <?php foreach (array_slice($orders, 0, 10) as $o): ?>
        <tr>
          <td><strong><?= e($o['id'] ?? '—') ?></strong></td>
          <td><?= e($o['customer'] ?? '—') ?></td>
          <td><?= format_price((float)($o['total'] ?? 0)) ?></td>
          <td><span class="status-badge status-<?= e(strtolower($o['status'] ?? 'pending')) ?>"><?= e(ucfirst($o['status'] ?? 'pending')) ?></span></td>
          <td><?= e($o['order_date'] ?? '—') ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <?php endif ?>
</div>
