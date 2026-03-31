<?php
/** HTMX Partial: Shop popup (all products with category filter) */
require_once __DIR__ . '/../includes/functions.php';

$category = trim($_GET['category'] ?? '');
$q = trim($_GET['q'] ?? '');

$filters = [];
if ($category) $filters['category'] = $category;
if ($q) $filters['q'] = $q;

$products = get_products($filters);
$categories = get_categories();
$active = $category ?: 'All';
?>

<!-- LEFT: category filter list -->
<div class="cats-left-pane">
  <div style="padding:14px 20px 8px; border-bottom:1px solid var(--dark2); flex-shrink:0;">
    <div style="position:relative;display:flex;align-items:center;">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute;left:12px;color:var(--gray);pointer-events:none;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Filter products…"
             hx-get="/partials/shop-popup"
             hx-trigger="keyup changed delay:300ms"
             hx-target="#shopPopupBody"
             hx-include="this"
             style="width:100%;background:var(--dark2);border:1px solid var(--dark3);color:var(--white);padding:10px 12px 10px 38px;font-family:var(--font-body);font-size:12px;outline:none;" />
    </div>
  </div>
  <div class="cats-list">
    <div class="cats-list-item <?= $active === 'All' ? 'cats-list-item-active' : '' ?>"
         hx-get="/partials/shop-popup" hx-target="#shopPopupBody" hx-swap="innerHTML">
      <div class="cats-list-info">
        <div class="cats-list-name">All Products</div>
        <div class="cats-list-meta"><span class="cats-list-count"><?= count(get_products()) ?> items</span></div>
      </div>
    </div>
    <?php foreach ($categories as $cat): ?>
      <?php if (!($cat['hidden'] ?? false)): ?>
      <?php $count = count(array_filter(get_products(), fn($p) => $p['category'] === $cat['name'])); ?>
      <div class="cats-list-item <?= $active === $cat['name'] ? 'cats-list-item-active' : '' ?>"
           hx-get="/partials/shop-popup?category=<?= urlencode($cat['name']) ?>"
           hx-target="#shopPopupBody" hx-swap="innerHTML">
        <div class="cats-list-info">
          <div class="cats-list-name"><?= e($cat['name']) ?></div>
          <div class="cats-list-meta"><span class="cats-list-count"><?= $count ?> item<?= $count !== 1 ? 's' : '' ?></span></div>
        </div>
        <div class="cats-list-chevron"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
      <?php endif ?>
    <?php endforeach ?>
  </div>
</div>

<!-- RIGHT: product grid -->
<div class="cats-right-pane">
  <div class="cats-right-body">
    <?php if (empty($products)): ?>
    <div style="padding:60px 20px;text-align:center;color:var(--gray);">
      <p>No products found<?= $category ? ' in "' . e($category) . '"' : '' ?><?= $q ? ' matching "' . e($q) . '"' : '' ?>.</p>
    </div>
    <?php else: ?>
    <div class="popup-products-grid">
      <?php foreach ($products as $p): ?>
      <div class="popup-product-card" onclick="openProductModal(<?= (int)$p['id'] ?>)">
        <div class="popup-pc-img">
          <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" onerror="this.src='images/logo.png'"/>
          <?php if ($p['badge']): ?><span class="popup-pc-badge"><?= e($p['badge']) ?></span><?php endif ?>
        </div>
        <div class="popup-pc-info">
          <div class="popup-pc-cat"><?= e($p['category']) ?></div>
          <div class="popup-pc-name"><?= e($p['name']) ?></div>
          <div class="popup-pc-price"><?= format_price($p['price']) ?></div>
          <div class="popup-pc-stock <?= stock_class($p['stock']) ?>"><?= stock_label($p['stock']) ?></div>
        </div>
        <div class="popup-pc-actions" onclick="event.stopPropagation()">
          <button class="btn-add-cart"
                  <?php if ($p['stock'] === 'out-of-stock'): ?>disabled<?php endif ?>
                  hx-post="/api/cart/add"
                  hx-vals='{"product_id": <?= (int)$p['id'] ?>}'
                  hx-target="#cartItems"
                  hx-swap="innerHTML"
                  hx-on::after-request="updateCartBadges(); showCartToast('<?= e(addslashes($p['name'])) ?>')">
            <?= $p['stock'] === 'out-of-stock' ? 'Out of Stock' : 'Add to Cart' ?>
          </button>
        </div>
      </div>
      <?php endforeach ?>
    </div>
    <?php endif ?>
  </div>
</div>
