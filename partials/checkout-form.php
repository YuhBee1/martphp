<?php
/** HTMX Partial: Checkout form */
require_once __DIR__ . '/../includes/functions.php';

$cart = cart_get();
$total = cart_total();
$count = cart_count();
$delivery_zones = default_delivery_zones();

if (empty($cart)) {
    echo '<div style="padding:60px;text-align:center;color:var(--gray);">
      <h2 style="font-family:var(--font-display);font-weight:300;">Your cart is empty</h2>
      <p style="margin-top:12px;">Add products to your cart before checking out.</p>
    </div>';
    exit;
}
?>

<h2 class="checkout-title">Complete Your Order</h2>
<div class="checkout-grid">
  <div class="checkout-form-side">
    <h4>Your Details</h4>
    <form id="checkoutForm" hx-post="/api/orders" hx-target="#checkoutResult" hx-swap="innerHTML">
      <div class="form-group"><label>Full Name</label><input type="text" name="customer" required placeholder="John Doe" autocomplete="name"/></div>
      <div class="form-group"><label>Email Address</label><input type="email" name="email" required placeholder="john@example.com" autocomplete="email"/></div>
      <div class="form-group"><label>Phone Number</label><input type="tel" name="phone" required placeholder="+234 800 000 0000" autocomplete="tel"/></div>
      <div class="form-group"><label>Delivery Zone</label>
        <select name="delivery_zone" id="deliveryZone" onchange="updateDeliveryFee()" required>
          <option value="">— Select Delivery Zone —</option>
          <?php foreach ($delivery_zones as $zone => $fee): ?>
          <option value="<?= e($zone) ?>" data-fee="<?= $fee ?>"><?= e($zone) ?> — <?= format_price($fee) ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="form-group"><label>Street Address</label><input type="text" name="address" required placeholder="House number, street name, area…" autocomplete="street-address"/></div>

      <!-- Payment Method -->
      <div class="form-group">
        <label>Payment Method</label>
        <select name="gateway" id="paymentGateway">
          <option value="flutterwave">Flutterwave — Cards · Mobile Money · Bank</option>
          <option value="opay">OPay — Wallet · Bank · USSD</option>
          <option value="whatsapp">WhatsApp Order (Pay on Delivery)</option>
        </select>
      </div>

      <!-- Promo Code -->
      <div class="form-group">
        <label>Promo Code <span style="font-size:10px;color:var(--gray);">(optional)</span></label>
        <input type="text" name="promo_code" placeholder="Enter code e.g. PARAMOUNT10" maxlength="20"/>
      </div>

      <div class="form-note">🔒 <strong>Secure Checkout</strong> — Your payment is encrypted and protected.</div>
      <button type="submit" class="pay-btn" id="payBtn">Place Order</button>
    </form>
    <div id="checkoutResult"></div>
  </div>

  <!-- Order Summary -->
  <div class="checkout-summary-side">
    <h4>Order Summary</h4>
    <div id="checkoutSummary">
      <?php foreach ($cart as $item): ?>
      <div class="summary-item">
        <div class="summary-item-info">
          <span class="summary-item-name"><?= e($item['name']) ?></span>
          <span class="summary-item-qty">× <?= (int)$item['qty'] ?></span>
        </div>
        <span class="summary-item-price"><?= format_price($item['price'] * $item['qty']) ?></span>
      </div>
      <?php endforeach ?>
    </div>
    <div class="summary-row" id="deliveryFeeRow" style="display:none;">
      <span>Delivery Fee</span>
      <span id="deliveryFeeAmount">₦0.00</span>
    </div>
    <div class="summary-total">
      <span>Total</span>
      <span id="summaryTotal"><?= format_price($total) ?></span>
    </div>
  </div>
</div>

<script>
function updateDeliveryFee() {
  var sel = document.getElementById('deliveryZone');
  var opt = sel.options[sel.selectedIndex];
  var fee = parseFloat(opt.dataset.fee || 0);
  var subtotal = <?= $total ?>;
  document.getElementById('deliveryFeeRow').style.display = fee > 0 ? '' : 'none';
  document.getElementById('deliveryFeeAmount').textContent = '₦' + fee.toLocaleString('en-NG', {minimumFractionDigits:2});
  document.getElementById('summaryTotal').textContent = '₦' + (subtotal + fee).toLocaleString('en-NG', {minimumFractionDigits:2});
}
</script>
