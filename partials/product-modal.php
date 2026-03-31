<?php
/** HTMX Partial: Product detail modal content */
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);
$product = get_product($id);

if (!$product) {
    echo '<div style="padding:40px;text-align:center;color:var(--gray);">Product not found.</div>';
    exit;
}

$p = $product;
$imgs = $p['images'] ?? [$p['image']];
$serial = product_serial($p);
$stock_lbl = stock_label($p['stock']);
$disabled = $p['stock'] === 'out-of-stock';
$qty = $p['stock_qty'] ?? null;
?>

<div class="modal-product-layout">
  <!-- Image Gallery -->
  <div class="modal-gallery">
    <div class="modal-main-img" id="modalMainImg">
      <img src="<?= e($imgs[0]) ?>" alt="<?= e($p['name']) ?>" onerror="this.src='images/logo.png'" id="modalImgMain"/>
    </div>
    <?php if (count($imgs) > 1): ?>
    <div class="modal-thumbs">
      <?php foreach ($imgs as $i => $img): ?>
      <div class="modal-thumb <?= $i === 0 ? 'active' : '' ?>" onclick="document.getElementById('modalImgMain').src='<?= e($img) ?>'; document.querySelectorAll('.modal-thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active')">
        <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" onerror="this.src='images/logo.png'"/>
      </div>
      <?php endforeach ?>
    </div>
    <?php endif ?>
  </div>

  <!-- Product Info -->
  <div class="modal-info">
    <div class="modal-product-meta"><?= e($p['category']) ?> <span style="color:var(--gray);font-size:10px;">· <?= e($serial) ?></span></div>
    <h2 class="modal-product-name"><?= e($p['name']) ?></h2>
    <div class="modal-product-price"><?= format_price($p['price']) ?></div>
    <div class="modal-product-stock <?= stock_class($p['stock']) ?>"><?= e($stock_lbl) ?></div>

    <?php if ($qty !== null): ?>
    <div style="margin:8px 0;">
      <?php if ($qty === 0): ?>
        <span class="product-stock-qty out-of-stock">0 left</span>
      <?php elseif ($qty <= 5): ?>
        <span class="product-stock-qty limited">Only <?= $qty ?> left</span>
      <?php else: ?>
        <span class="product-stock-qty in-stock"><?= $qty ?> in stock</span>
      <?php endif ?>
    </div>
    <?php endif ?>

    <div class="modal-divider"></div>
    <p class="modal-product-desc"><?= nl2br(e($p['description'])) ?></p>

    <?php if (!empty($p['video'])): ?>
    <div style="margin-top:16px;">
      <video src="<?= e($p['video']) ?>" controls style="width:100%;border-radius:4px;"></video>
    </div>
    <?php endif ?>

    <div class="modal-actions" style="margin-top:24px;">
      <button class="modal-add-btn"
              <?php if ($disabled): ?>disabled<?php endif ?>
              hx-post="/api/cart/add"
              hx-vals='{"product_id": <?= (int)$p['id'] ?>}'
              hx-target="#cartItems"
              hx-swap="innerHTML"
              hx-on::after-request="updateCartBadges(); showCartToast('<?= e(addslashes($p['name'])) ?>'); closePopup('modalOverlay','productModal')">
        <?= $disabled ? 'Out of Stock' : 'Add to Cart' ?>
      </button>
      <button class="modal-share-btn" onclick="shareProduct(<?= (int)$p['id'] ?>, '<?= e(addslashes($p['name'])) ?>')">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
        Share
      </button>
    </div>
  </div>
</div>
