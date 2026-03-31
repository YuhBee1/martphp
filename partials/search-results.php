<?php
/** HTMX Partial: Search results */
require_once __DIR__ . '/../includes/functions.php';

$q = trim($_GET['q'] ?? '');
$cat = trim($_GET['cat'] ?? $_GET['category'] ?? '');

if (empty($q)) {
    echo '<div class="search-placeholder">
      <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <p>Start typing to search products</p>
    </div>';
    exit;
}

$filters = ['q' => $q];
if ($cat) $filters['category'] = $cat;
$products = get_products($filters);

if (empty($products)):
?>
<div class="search-none">
  <p>No products found for "<strong><?= e($q) ?></strong>"</p>
  <p class="search-none-sub">Try a different keyword or browse categories.</p>
</div>
<?php else: ?>
<div class="search-count"><?= count($products) ?> result<?= count($products) !== 1 ? 's' : '' ?> for "<strong><?= e($q) ?></strong>"</div>
<div class="search-results-grid">
  <?php foreach ($products as $p): ?>
  <div class="search-result-card" onclick="openProductModal(<?= (int)$p['id'] ?>); closePopup('searchOverlay','searchPopup')">
    <div class="src-img-wrap">
      <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="src-img" loading="lazy" onerror="this.src='images/logo.png'"/>
    </div>
    <div class="src-info">
      <?php if ($p['badge']): ?><span class="src-badge"><?= e($p['badge']) ?></span><?php endif ?>
      <div class="src-cat"><?= e($p['category']) ?></div>
      <div class="src-name"><?= e($p['name']) ?></div>
      <div class="src-price"><?= format_price($p['price']) ?></div>
      <div class="src-stock <?= stock_class($p['stock']) ?>"><?= stock_label($p['stock']) ?></div>
    </div>
    <div class="src-actions" onclick="event.stopPropagation()">
      <button class="btn-add-cart"
              <?php if ($p['stock'] === 'out-of-stock'): ?>disabled<?php endif ?>
              hx-post="/api/cart/add"
              hx-vals='{"product_id": <?= (int)$p['id'] ?>}'
              hx-target="#cartItems"
              hx-swap="innerHTML"
              hx-on::after-request="updateCartBadges(); showCartToast('<?= e(addslashes($p['name'])) ?>'); closePopup('searchOverlay','searchPopup')">
        <?= $p['stock'] === 'out-of-stock' ? 'Out of Stock' : 'Add to Cart' ?>
      </button>
    </div>
  </div>
  <?php endforeach ?>
</div>
<?php endif; ?>
