<?php
/** HTMX Partial: Categories popup */
require_once __DIR__ . '/../includes/functions.php';

$categories = get_categories();
$all_products = get_products();
$active_cat = trim($_GET['category'] ?? '');
?>

<!-- LEFT: category list -->
<div class="cats-left-pane">
  <div class="cats-list">
    <?php foreach ($categories as $cat): ?>
      <?php if (!($cat['hidden'] ?? false)): ?>
      <?php $count = count(array_filter($all_products, fn($p) => $p['category'] === $cat['name'])); ?>
      <div class="cats-list-item <?= $active_cat === $cat['name'] ? 'cats-list-item-active' : '' ?>"
           hx-get="/partials/category-products?category=<?= urlencode($cat['name']) ?>"
           hx-target="#catProductsPane" hx-swap="innerHTML">
        <div class="cats-list-img">
          <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" onerror="this.src='images/logo.png'"/>
        </div>
        <div class="cats-list-info">
          <div class="cats-list-name"><?= e($cat['name']) ?></div>
          <div class="cats-list-meta">
            <span class="cats-list-count"><?= $count ?> product<?= $count !== 1 ? 's' : '' ?></span>
          </div>
          <div class="cats-list-desc"><?= e($cat['description'] ?? '') ?></div>
        </div>
        <div class="cats-list-chevron"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg></div>
      </div>
      <?php endif ?>
    <?php endforeach ?>
  </div>
</div>

<!-- RIGHT: products for selected category -->
<div class="cats-right-pane" id="catProductsPane">
  <?php if ($active_cat): ?>
    <?php
    $cat_products = array_filter($all_products, fn($p) => $p['category'] === $active_cat);
    ?>
    <div class="cats-right-body">
      <div class="popup-products-grid">
        <?php foreach ($cat_products as $p): ?>
        <div class="popup-product-card" onclick="openProductModal(<?= (int)$p['id'] ?>)">
          <div class="popup-pc-img">
            <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" onerror="this.src='images/logo.png'"/>
            <?php if ($p['badge']): ?><span class="popup-pc-badge"><?= e($p['badge']) ?></span><?php endif ?>
          </div>
          <div class="popup-pc-info">
            <div class="popup-pc-cat"><?= e($p['category']) ?></div>
            <div class="popup-pc-name"><?= e($p['name']) ?></div>
            <div class="popup-pc-price"><?= format_price($p['price']) ?></div>
          </div>
          <div class="popup-pc-actions" onclick="event.stopPropagation()">
            <button class="btn-add-cart"
                    <?php if ($p['stock'] === 'out-of-stock'): ?>disabled<?php endif ?>
                    hx-post="/api/cart/add"
                    hx-vals='{"product_id": <?= (int)$p['id'] ?>}'
                    hx-target="#cartItems" hx-swap="innerHTML"
                    hx-on::after-request="updateCartBadges(); showCartToast('<?= e(addslashes($p['name'])) ?>')">
              <?= $p['stock'] === 'out-of-stock' ? 'Out of Stock' : 'Add to Cart' ?>
            </button>
          </div>
        </div>
        <?php endforeach ?>
      </div>
    </div>
  <?php else: ?>
    <div class="cats-right-placeholder">
      <div class="cats-right-ph-icon">←</div>
      <div class="cats-right-ph-text">Select a category</div>
    </div>
  <?php endif ?>
</div>
