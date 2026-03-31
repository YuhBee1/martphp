<?php
/** HTMX Partial: Products for a specific category */
require_once __DIR__ . '/../includes/functions.php';

$category = trim($_GET['category'] ?? '');
$products = $category ? get_products(['category' => $category]) : [];
?>

<?php if (empty($products)): ?>
<div class="cats-right-body" style="padding:60px;text-align:center;color:var(--gray);">
  <p>No products found in this category.</p>
</div>
<?php else: ?>
<div class="cats-right-body">
  <h3 style="font-family:var(--font-display);font-size:22px;font-weight:300;margin:0 0 20px;color:var(--white);"><?= e($category) ?></h3>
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
                hx-target="#cartItems" hx-swap="innerHTML"
                hx-on::after-request="updateCartBadges(); showCartToast('<?= e(addslashes($p['name'])) ?>')">
          <?= $p['stock'] === 'out-of-stock' ? 'Out of Stock' : 'Add to Cart' ?>
        </button>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</div>
<?php endif; ?>
