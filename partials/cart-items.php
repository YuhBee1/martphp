<?php
/** HTMX Partial: Cart items list */
require_once __DIR__ . '/../includes/functions.php';

$cart = cart_get();
$total = cart_total();
$count = cart_count();

if (empty($cart)):
?>
<div style="padding:40px 20px;text-align:center;color:var(--gray);">
  <p style="font-size:14px;">Your cart is empty</p>
</div>
<script>
  document.getElementById('cartEmpty').style.display = '';
  document.getElementById('cartCheckoutSection').style.display = 'none';
</script>
<?php else: ?>
<?php foreach ($cart as $item): ?>
<div class="cart-item" id="cart-item-<?= (int)$item['id'] ?>">
  <div class="cart-item-img">
    <img src="<?= e($item['image']) ?>" alt="<?= e($item['name']) ?>" onerror="this.src='images/logo.png'"/>
  </div>
  <div class="cart-item-info">
    <div class="cart-item-name"><?= e($item['name']) ?></div>
    <div class="cart-item-price"><?= format_price($item['price']) ?></div>
    <div class="cart-item-controls">
      <button class="cart-qty-btn"
              hx-post="/api/cart/update"
              hx-vals='{"product_id": <?= (int)$item['id'] ?>, "qty": <?= max(0, $item['qty'] - 1) ?>}'
              hx-target="#cartItems"
              hx-swap="innerHTML"
              hx-on::after-request="updateCartBadges()">−</button>
      <span class="cart-qty"><?= (int)$item['qty'] ?></span>
      <button class="cart-qty-btn"
              hx-post="/api/cart/update"
              hx-vals='{"product_id": <?= (int)$item['id'] ?>, "qty": <?= $item['qty'] + 1 ?>}'
              hx-target="#cartItems"
              hx-swap="innerHTML"
              hx-on::after-request="updateCartBadges()">+</button>
      <button class="cart-remove-btn"
              hx-post="/api/cart/remove"
              hx-vals='{"product_id": <?= (int)$item['id'] ?>}'
              hx-target="#cartItems"
              hx-swap="innerHTML"
              hx-on::after-request="updateCartBadges()"
              title="Remove">✕</button>
    </div>
  </div>
  <div class="cart-item-subtotal"><?= format_price($item['price'] * $item['qty']) ?></div>
</div>
<?php endforeach ?>
<script>
  document.getElementById('cartEmpty').style.display = 'none';
  document.getElementById('cartCheckoutSection').style.display = '';
  document.getElementById('cartTotal').textContent = '<?= format_price($total) ?>';
  document.getElementById('cartCount').textContent = '<?= $count ?>';
  var mc = document.getElementById('mobCartCount');
  if (mc) mc.textContent = '<?= $count ?>';
</script>
<?php endif; ?>
