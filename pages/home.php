<?php
/**
 * Paramount E-mart — Storefront (Home Page)
 * Server-side rendered products with HTMX for dynamic interactions.
 */

$featured  = get_featured_products();
$categories = get_categories();
$all_products = get_products();
$settings = get_settings();

// Hero settings
$hero = $settings['storeHero'] ?? null;
$hero_eyebrow = $hero['eyebrow'] ?? "Nigeria's Premium Appliance Store";
$hero_title   = $hero['title'] ?? 'Power Your Home.<br/><em>Elevate Your Life.</em>';

require __DIR__ . '/../includes/header.php';
?>

<!-- ══════════════════════════════════════════
     HERO SECTION
═══════════════════════════════════════════ -->
<section class="hero" id="main-content" tabindex="-1">
  <div class="hero-bg-text">PARAMOUNT</div>
  <div class="hero-content">
    <p class="hero-eyebrow"><?= e($hero_eyebrow) ?></p>
    <h1 class="hero-title"><?= $hero_title /* contains safe HTML */ ?></h1>
    <p class="hero-desc">From refrigerators to smart TVs, generators to air conditioners — premium home appliances and electronics, delivered to your door.</p>
    <div class="hero-btns">
      <button class="hero-cta" onclick="openPopup('shopOverlay','shopPopup')">Shop Now <span class="cta-arrow">→</span></button>
      <button class="hero-cta-ghost" onclick="openPopup('searchOverlay','searchPopup'); document.getElementById('searchInput').focus();">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        Search
      </button>
    </div>
  </div>
  <div class="hero-scroll"><span>Scroll</span><div class="scroll-line"></div></div>
</section>

<!-- ══════════════════════════════════════════
     MARQUEE
═══════════════════════════════════════════ -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <?php
    $marquee_items = array_filter(array_unique(array_column($categories, 'name')));
    foreach ($marquee_items as $item): ?>
      <span><?= e($item) ?></span><span>◆</span>
    <?php endforeach ?>
    <?php foreach ($marquee_items as $item): ?>
      <span><?= e($item) ?></span><span>◆</span>
    <?php endforeach ?>
  </div>
</div>

<!-- ══════════════════════════════════════════
     TRUST STRIP
═══════════════════════════════════════════ -->
<?php
$trust_strip = $settings['trustStrip'] ?? null;
$trust_items = $trust_strip ?: [
    ['icon' => '🚚', 'label' => 'Fast Delivery'],
    ['icon' => '🔒', 'label' => '100% Secure Checkout'],
    ['icon' => '✓',  'label' => 'Genuine Products'],
    ['icon' => '↩',  'label' => 'Easy Returns'],
];
?>
<div class="trust-strip">
  <?php foreach ($trust_items as $i => $item): ?>
    <?php if ($i > 0): ?><div class="trust-divider"></div><?php endif ?>
    <div class="trust-item">
      <span class="trust-icon"><?= $item['icon'] ?? '✓' ?></span>
      <span class="trust-label"><?= e($item['label'] ?? '') ?></span>
    </div>
  <?php endforeach ?>
</div>

<!-- ══════════════════════════════════════════
     FEATURED PRODUCTS (Server-Side Rendered)
═══════════════════════════════════════════ -->
<section class="section" id="featured">
  <div class="section-header">
    <div class="section-line"></div>
    <h2 class="section-title">Featured Products</h2>
    <div class="section-line"></div>
  </div>
  <div class="featured-grid" id="featuredGrid">
    <?php foreach ($featured as $p): ?>
    <div class="product-card" onclick="openProductModal(<?= (int)$p['id'] ?>)">
      <div class="product-img-wrap">
        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" class="prod-img" loading="lazy" onerror="this.src='images/logo.png'"/>
        <?php if ($p['badge']): ?>
          <span class="product-badge"><?= e($p['badge']) ?></span>
        <?php endif ?>
      </div>
      <div class="product-info">
        <div class="product-cat"><?= e($p['category']) ?></div>
        <div class="product-name"><?= e($p['name']) ?></div>
        <div class="product-price"><?= format_price($p['price']) ?></div>
        <div class="product-stock <?= stock_class($p['stock']) ?>"><?= stock_label($p['stock']) ?></div>
      </div>
      <div class="product-actions" onclick="event.stopPropagation()">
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
  <div class="section-cta-row">
    <button class="see-all-btn" onclick="openPopup('shopOverlay','shopPopup')">View All Products →</button>
  </div>
</section>

<!-- ══════════════════════════════════════════
     BROWSE BY CATEGORY (Server-Side Rendered)
═══════════════════════════════════════════ -->
<section class="categories-section" id="categories">
  <div class="container">
    <div class="section-header">
      <div class="section-line"></div>
      <h2 class="section-title">Browse by Category</h2>
      <div class="section-line"></div>
    </div>
    <div class="cat-grid" id="catGrid">
      <?php foreach ($categories as $cat): ?>
        <?php if (!($cat['hidden'] ?? false)): ?>
        <div class="cat-card <?= !empty($cat['age_restricted']) ? 'cat-age-restricted' : '' ?>"
             hx-get="/partials/category-products?category=<?= urlencode($cat['name']) ?>"
             hx-target="#shopPopupBody"
             hx-swap="innerHTML"
             onclick="openPopup('shopOverlay','shopPopup')">
          <div class="cat-card-img">
            <img src="<?= e($cat['image']) ?>" alt="<?= e($cat['name']) ?>" loading="lazy" onerror="this.src='images/logo.png'"/>
          </div>
          <div class="cat-card-name"><?= e($cat['name']) ?></div>
          <div class="cat-card-count">
            <?php
            $count = count(array_filter($all_products, fn($p) => $p['category'] === $cat['name']));
            echo $count . ' product' . ($count !== 1 ? 's' : '');
            ?>
          </div>
        </div>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════
     ORDER HISTORY LOOKUP
═══════════════════════════════════════════ -->
<div class="order-history-section">
  <div class="container">
    <div class="order-history-inner">
      <div class="order-history-head">
        <h2 class="order-history-title">Track Your Orders</h2>
        <p class="order-history-sub">Enter the email address you used at checkout to view all your past orders and delivery status.</p>
      </div>
      <div class="order-history-form">
        <div class="order-history-row">
          <input type="email" id="orderHistoryEmail" class="order-history-input" name="email"
                 placeholder="Your email address…"
                 hx-get="/partials/order-history"
                 hx-trigger="keydown[key=='Enter']"
                 hx-include="this"
                 hx-target="#orderHistoryResults"/>
          <button class="order-history-btn"
                  hx-get="/partials/order-history"
                  hx-include="#orderHistoryEmail"
                  hx-target="#orderHistoryResults">Look Up Orders</button>
        </div>
        <div id="orderHistoryResults" class="order-history-results"></div>
      </div>
    </div>
  </div>
</div>

<!-- Payment Gateway SDK (for Flutterwave) -->
<script src="https://checkout.flutterwave.com/v3.js" defer></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
