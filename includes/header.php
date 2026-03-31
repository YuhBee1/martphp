<?php
/** Shared HTML head + navigation */
$page_title = $page_title ?? 'Paramount E-mart — Buy Home Appliances & Electronics in Uyo, Akwa Ibom';
$page_desc  = $page_desc  ?? 'Paramount E-mart — Uyo\'s trusted online store for home appliances, electronics, phones, generators & more. Fast delivery across Akwa Ibom, Nigeria & worldwide.';
$categories = get_categories();
$cart_items = cart_get();
$cart_num   = cart_count();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <link rel="icon" type="image/png" sizes="32x32" href="/images/icons/favicon-32.png"/>
  <link rel="shortcut icon" href="/images/icons/favicon-32.png"/>

  <link rel="apple-touch-icon" href="/images/icons/apple-touch-icon.png"/>
  <link rel="apple-touch-icon" sizes="152x152" href="/images/icons/icon-152.png"/>
  <link rel="apple-touch-icon" sizes="180x180" href="/images/icons/icon-180.png"/>
  <link rel="apple-touch-icon" sizes="192x192" href="/images/icons/icon-192.png"/>
  <link rel="manifest" href="/manifest.json"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>

  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>"/>
  <meta name="keywords" content="buy electronics Uyo, home appliances Akwa Ibom, electronics store Uyo Nigeria, Paramount E-mart Uyo"/>
  <meta name="robots" content="index, follow"/>
  <meta name="author" content="Paramount E-mart"/>
  <meta name="geo.region" content="NG-AK"/>
  <meta name="geo.placename" content="Uyo, Akwa Ibom State, Nigeria"/>
  <link rel="canonical" href="https://www.paramountdigitalservices.com<?= e($uri ?? '/') ?>"/>

  <!-- Open Graph -->
  <meta property="og:type" content="website"/>
  <meta property="og:site_name" content="Paramount E-mart"/>
  <meta property="og:title" content="<?= e($page_title) ?>"/>
  <meta property="og:description" content="<?= e($page_desc) ?>"/>
  <meta property="og:image" content="https://www.paramountdigitalservices.com/images/logo.png"/>
  <meta property="og:locale" content="en_NG"/>

  <!-- Twitter -->
  <meta name="twitter:card" content="summary_large_image"/>
  <meta name="twitter:title" content="<?= e($page_title) ?>"/>
  <meta name="twitter:description" content="<?= e($page_desc) ?>"/>
  <meta name="twitter:image" content="https://www.paramountdigitalservices.com/images/logo.png"/>

  <meta name="theme-color" content="#080808"/>
  <meta name="mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent"/>

  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>

  <link rel="stylesheet" href="/css/style.css?v=6.0"/>
  <link rel="stylesheet" href="/css/popups.css?v=6.0"/>
  <link rel="stylesheet" href="/css/themes.css?v=6.0"/>

  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>

  <!-- Theme (before paint) -->
  <script src="/js/theme.js?v=6.0"></script>
  <!-- HTMX -->
  <script src="/js/htmx.min.js"></script>

  <!-- Structured Data -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "WebSite",
        "name": "Paramount E-mart",
        "url": "https://www.paramountdigitalservices.com/",
        "description": "Buy home appliances and electronics online in Uyo, Akwa Ibom, Nigeria",
        "inLanguage": "en-NG"
      },
      {
        "@type": ["Store", "LocalBusiness", "ElectronicsStore"],
        "name": "Paramount E-mart",
        "description": "Uyo's trusted online store for premium home appliances, electronics, phones, generators and more.",
        "url": "https://www.paramountdigitalservices.com/",
        "telephone": "+2349160439848",
        "email": "info@paramountdigitalservices.com",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Uyo",
          "addressRegion": "Akwa Ibom",
          "addressCountry": "NG"
        },
        "currenciesAccepted": "NGN, USD",
        "paymentAccepted": "Credit Card, Debit Card, Bank Transfer, Mobile Money, OPay, Crypto",
        "priceRange": "₦₦₦"
      }
    ]
  }
  </script>
</head>
<body hx-headers='{"X-HTMX": "true"}'>
  <a href="#main-content" class="skip-to-main">Skip to main content</a>
  <div class="grain" aria-hidden="true"></div>

  <!-- Toast notifications -->
  <div id="toast" class="toast" role="status" aria-live="polite" aria-atomic="true"></div>

  <!-- Promo Banner -->
  <?php $banner = get_setting('banner'); ?>
  <?php if ($banner && !empty($banner['text']) && ($banner['enabled'] ?? true)): ?>
  <div class="promo-banner" role="banner"
       <?php if (!empty($banner['bg'])): ?>style="background:<?= e($banner['bg']) ?>;<?php if (!empty($banner['color'])): ?>color:<?= e($banner['color']) ?><?php endif ?>"<?php endif ?>>
    <span class="promo-banner-text">
      <?= e($banner['text']) ?>
      <?php if (!empty($banner['code'])): ?>
        <span class="promo-banner-code" onclick="navigator.clipboard.writeText('<?= e($banner['code']) ?>').then(()=>showToast('Code copied!'))"><?= e($banner['code']) ?></span>
      <?php endif ?>
    </span>
    <button class="promo-banner-close" onclick="this.parentElement.style.display='none'" aria-label="Close banner">✕</button>
  </div>
  <?php endif ?>

  <!-- Navigation -->
  <nav class="nav" role="navigation" aria-label="Main navigation">
    <div class="nav-inner">
      <div class="nav-left">
        <a href="/" class="logo">
          <img src="/images/logo.png" alt="Paramount E-mart" loading="eager" class="nav-logo-img" onerror="this.style.display='none';this.nextElementSibling.style.display='block'"/>
          <div class="logo-text-fallback" style="display:none;"><span class="logo-main">PARAMOUNT</span><span class="logo-sub">E — MART</span></div>
        </a>
      </div>
      <div class="nav-center">
        <a href="/#featured" class="nav-link">Featured</a>
        <button class="nav-link" hx-get="/partials/shop-popup" hx-target="#shopPopupBody" hx-trigger="click" onclick="openPopup('shopOverlay','shopPopup')">Shop</button>
        <button class="nav-link" hx-get="/partials/categories-popup" hx-target="#catsPopupBody" hx-trigger="click" onclick="openPopup('catsOverlay','catsPopup')">Categories</button>
        <a href="/tracking" class="nav-link">Track Order</a>
        <button class="nav-link" onclick="openPopup('supportOverlay','supportPopup')">Support</button>
        <button class="nav-link" onclick="openPopup('contactOverlay','contactPopup')">Contact</button>
      </div>
      <div class="nav-right">
        <button class="nav-search-btn" onclick="openPopup('searchOverlay','searchPopup'); document.getElementById('searchInput').focus();" title="Search" aria-label="Search">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        </button>
      </div>
      <button class="hamburger" id="hamburger" onclick="toggleMobileNav()">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Drawer -->
  <div class="mob-overlay" id="mobOverlay" onclick="toggleMobileNav()"></div>
  <div class="mob-drawer" id="mobDrawer">
    <div class="mob-drawer-head">
      <a href="/" class="logo">
        <img src="/images/logo.png" alt="Paramount E-mart" loading="eager" class="nav-logo-img"/>
        <div class="logo-text-fallback" style="display:none;"><span class="logo-main">PARAMOUNT</span><span class="logo-sub">E — MART</span></div>
      </a>
      <button onclick="toggleMobileNav()" class="mob-close">✕</button>
    </div>
    <div class="mob-search-wrap">
      <input type="text" id="mobSearchInput" class="mob-search-input" placeholder="Search products…"
             hx-get="/partials/search-results" hx-trigger="keyup changed delay:300ms" hx-target="#mobSearchResults"
             name="q"/>
      <div id="mobSearchResults" class="mob-search-results"></div>
    </div>
    <nav class="mob-nav-links">
      <a href="/#featured" onclick="toggleMobileNav()"><span class="mob-nav-icon">★</span> Featured Products</a>
      <button onclick="openPopup('shopOverlay','shopPopup'); toggleMobileNav()"><span class="mob-nav-icon">◈</span> All Products</button>
      <button onclick="openPopup('catsOverlay','catsPopup'); toggleMobileNav()"><span class="mob-nav-icon">◉</span> Browse Categories</button>
      <button onclick="toggleCart(); toggleMobileNav()"><span class="mob-nav-icon">◻</span> My Cart <span id="mobCartCount" class="mob-cart-badge"><?= $cart_num ?></span></button>
      <button onclick="openPopup('contactOverlay','contactPopup'); toggleMobileNav()"><span class="mob-nav-icon">◇</span> Contact Us</button>
      <button onclick="openPopup('supportOverlay','supportPopup'); toggleMobileNav()"><span class="mob-nav-icon">🎟</span> Support</button>
      <a href="/tracking" onclick="toggleMobileNav()"><span class="mob-nav-icon">📍</span> Track Your Order</a>
    </nav>
    <div class="mob-drawer-foot"><p>© <?= date('Y') ?> Paramount E-mart</p></div>
  </div>

  <!-- Search Popup -->
  <div class="popup-overlay" id="searchOverlay" onclick="closePopup('searchOverlay','searchPopup')"></div>
  <div class="popup search-popup" id="searchPopup">
    <div class="popup-head">
      <h3 class="popup-title">Search Products</h3>
      <button class="popup-close" onclick="closePopup('searchOverlay','searchPopup')">✕</button>
    </div>
    <div class="search-bar-wrap">
      <svg class="search-bar-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" id="searchInput" class="search-bar-input" placeholder="Search for appliances, electronics…"
             name="q"
             hx-get="/partials/search-results"
             hx-trigger="keyup changed delay:300ms"
             hx-target="#searchResultsWrap"/>
    </div>
    <div class="search-filters">
      <span class="search-filter-label">Filter:</span>
      <div id="searchCatFilters" class="search-cat-filters">
        <button class="search-cat-btn active" onclick="setSearchCat(this, '')">All</button>
        <?php foreach ($categories as $cat): ?>
          <?php if (!($cat['hidden'] ?? false)): ?>
          <button class="search-cat-btn" onclick="setSearchCat(this, '<?= e($cat['name']) ?>')"><?= e($cat['name']) ?></button>
          <?php endif ?>
        <?php endforeach ?>
      </div>
    </div>
    <div class="search-results-wrap" id="searchResultsWrap">
      <div class="search-placeholder">
        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <p>Start typing to search products</p>
      </div>
    </div>
  </div>

  <!-- Shop Popup -->
  <div class="popup-overlay" id="shopOverlay" onclick="closePopup('shopOverlay','shopPopup')"></div>
  <div class="popup full-popup cats-popup-v2" id="shopPopup">
    <div class="popup-head">
      <h3 class="popup-title">All Products</h3>
      <button class="popup-close" onclick="closePopup('shopOverlay','shopPopup')">✕</button>
    </div>
    <div class="cats-popup-body" id="shopPopupBody"
         hx-get="/partials/shop-popup"
         hx-trigger="intersect once">
      <div style="padding:40px;text-align:center;color:var(--gray);">Loading products…</div>
    </div>
  </div>

  <!-- Categories Popup -->
  <div class="popup-overlay" id="catsOverlay" onclick="closePopup('catsOverlay','catsPopup')"></div>
  <div class="popup full-popup cats-popup-v2" id="catsPopup">
    <div class="popup-head">
      <h3 class="popup-title">Browse Categories</h3>
      <button class="popup-close" onclick="closePopup('catsOverlay','catsPopup')">✕</button>
    </div>
    <div class="cats-popup-body" id="catsPopupBody"
         hx-get="/partials/categories-popup"
         hx-trigger="intersect once">
      <div style="padding:40px;text-align:center;color:var(--gray);">Loading categories…</div>
    </div>
  </div>

  <!-- Contact Popup -->
  <div class="popup-overlay" id="contactOverlay" onclick="closePopup('contactOverlay','contactPopup')"></div>
  <div class="popup contact-popup" id="contactPopup">
    <div class="popup-head">
      <h3 class="popup-title">Contact Us</h3>
      <button class="popup-close" onclick="closePopup('contactOverlay','contactPopup')">✕</button>
    </div>
    <div class="popup-body contact-popup-body">
      <div class="contact-info-side">
        <div class="contact-block"><div class="contact-block-icon">✉</div><div><div class="contact-block-label">Email</div><a href="mailto:<?= SITE_EMAIL ?>" class="contact-block-value"><?= SITE_EMAIL ?></a></div></div>
        <div class="contact-block"><div class="contact-block-icon">📞</div><div><div class="contact-block-label">Phone</div><a href="tel:+2349160439848" class="contact-block-value"><?= SITE_PHONE ?></a></div></div>
        <div class="contact-block"><div class="contact-block-icon">📍</div><div><div class="contact-block-label">Location</div><div class="contact-block-value"><?= SITE_LOCATION ?></div></div></div>
        <div class="contact-block"><div class="contact-block-icon">🕐</div><div><div class="contact-block-label">Hours</div><div class="contact-block-value">Monday – Saturday: 8am – 6pm</div></div></div>
        <a href="<?= SITE_WHATSAPP ?>" target="_blank" rel="noopener" style="display:flex;align-items:center;gap:10px;background:rgba(37,211,102,0.1);border:1px solid rgba(37,211,102,0.35);color:#25d366;text-decoration:none;padding:13px 18px;border-radius:3px;font-size:12px;font-weight:700;margin-top:6px;">
          💬 Chat on WhatsApp — Fastest Response
        </a>
      </div>
      <div class="contact-form-side">
        <h4>Send a Message</h4>
        <div id="contactFormMsg"></div>
        <form hx-post="/api/contact" hx-target="#contactFormMsg" hx-swap="innerHTML">
          <div class="form-group"><label>Your Name *</label><input type="text" name="name" placeholder="John Doe" required autocomplete="name"/></div>
          <div class="form-group"><label>Email *</label><input type="email" name="email" placeholder="john@example.com" required autocomplete="email"/></div>
          <div class="form-group"><label>Phone <span style="color:var(--gray);font-size:11px;">(optional)</span></label><input type="tel" name="phone" placeholder="+234 800 000 0000"/></div>
          <div class="form-group"><label>Subject <span style="color:var(--gray);font-size:11px;">(optional)</span></label><input type="text" name="subject" placeholder="How can we help?"/></div>
          <div class="form-group"><label>Message *</label><textarea name="message" rows="4" required placeholder="Tell us what's on your mind…"></textarea></div>
          <button type="submit" class="pay-btn pes-submit-btn">Send Message →</button>
        </form>
        <p style="font-size:10px;color:var(--gray);margin-top:10px;text-align:center;">Your message is saved securely. We reply within 24 hours.</p>
      </div>
    </div>
  </div>

  <!-- Support Popup -->
  <div class="popup-overlay" id="supportOverlay" onclick="closePopup('supportOverlay','supportPopup')"></div>
  <div class="popup full-popup support-popup" id="supportPopup">
    <div class="popup-head">
      <h3 class="popup-title">Support &amp; Help Desk</h3>
      <button class="popup-close" onclick="closePopup('supportOverlay','supportPopup')">✕</button>
    </div>
    <div class="popup-body support-popup-body">
      <div class="support-quick-row">
        <div class="support-quick-opt"><div class="sqo-icon">📦</div><div class="sqo-label">Track Order</div><div class="sqo-desc"><a href="/tracking">Enter tracking ID →</a></div></div>
        <div class="support-quick-opt"><div class="sqo-icon">📞</div><div class="sqo-label">Call Us</div><div class="sqo-desc"><a href="tel:+2349160439848"><?= SITE_PHONE ?></a><br/>Mon–Sat · 8am–6pm</div></div>
        <div class="support-quick-opt"><div class="sqo-icon">💬</div><div class="sqo-label">WhatsApp</div><div class="sqo-desc"><a href="<?= SITE_WHATSAPP ?>" target="_blank">Chat now →</a><br/>Fastest response</div></div>
        <div class="support-quick-opt"><div class="sqo-icon">✉</div><div class="sqo-label">Email</div><div class="sqo-desc"><a href="mailto:<?= SITE_EMAIL ?>"><?= SITE_EMAIL ?></a></div></div>
      </div>
      <div class="support-form-sidebar-grid">
        <div class="support-ticket-form">
          <h3>Submit a Support Ticket</h3>
          <p>Our team responds within 24 hours. For urgent matters, WhatsApp us directly.</p>
          <div id="supportFormMsg"></div>
          <form hx-post="/api/support" hx-target="#supportFormMsg" hx-swap="innerHTML">
            <div class="sf-row">
              <div class="sf-group"><label>Full Name *</label><input type="text" name="name" required placeholder="Your full name"/></div>
              <div class="sf-group"><label>Email Address *</label><input type="email" name="email" required placeholder="your@email.com"/></div>
            </div>
            <div class="sf-group"><label>Order / Tracking Number</label><input type="text" name="order" placeholder="e.g. PES-TRK-ABJ-4827"/></div>
            <div class="sf-row">
              <div class="sf-group"><label>Issue Category *</label>
                <select name="category" required>
                  <option value="">Select a category</option>
                  <option value="Order Issue">Order Issue</option>
                  <option value="Delivery Problem">Delivery Problem</option>
                  <option value="Product Defect">Product Defect / Damaged Item</option>
                  <option value="Payment Issue">Payment Issue</option>
                  <option value="Refund/Return">Refund / Return Request</option>
                  <option value="Wrong Item">Wrong Item Delivered</option>
                  <option value="Website Bug">Website / App Bug</option>
                  <option value="Other">Other</option>
                </select>
              </div>
              <div class="sf-group"><label>Priority *</label>
                <select name="priority" required>
                  <option value="">Select priority</option>
                  <option value="Low">Low — general enquiry</option>
                  <option value="Medium">Medium — minor issue</option>
                  <option value="High">High — significant problem</option>
                  <option value="Urgent">Urgent — order at risk</option>
                </select>
              </div>
            </div>
            <div class="sf-group"><label>Describe Your Issue *</label><textarea name="description" rows="5" required placeholder="Please be as detailed as possible…"></textarea></div>
            <button type="submit" class="pay-btn pes-submit-btn">Submit Ticket →</button>
          </form>
        </div>
        <div class="support-sidebar-panel">
          <div class="support-info-card">
            <h4>Contact Information</h4>
            <div class="sic-item"><span class="sic-icon">📞</span><div><div class="sic-label">Phone</div><a href="tel:+2349160439848" class="sic-value"><?= SITE_PHONE ?></a><div class="sic-note">Mon – Sat · 8am – 6pm</div></div></div>
            <div class="sic-item"><span class="sic-icon">✉</span><div><div class="sic-label">Email</div><a href="mailto:<?= SITE_EMAIL ?>" class="sic-value"><?= SITE_EMAIL ?></a></div></div>
            <div class="sic-item"><span class="sic-icon">💬</span><div><div class="sic-label">WhatsApp</div><a href="<?= SITE_WHATSAPP ?>" target="_blank" class="sic-value"><?= SITE_PHONE ?></a></div></div>
            <div class="sic-item"><span class="sic-icon">📍</span><div><div class="sic-label">Location</div><div class="sic-value"><?= SITE_LOCATION ?></div></div></div>
          </div>
          <div class="support-faq-card">
            <h4>Common Questions</h4>
            <div class="faq-item"><div class="faq-q" onclick="this.parentElement.classList.toggle('open')">How do I track my order?</div><div class="faq-a">Visit the <a href="/tracking" style="color:var(--white);">Track Order</a> page and enter your tracking ID.</div></div>
            <div class="faq-item"><div class="faq-q" onclick="this.parentElement.classList.toggle('open')">What is your return policy?</div><div class="faq-a">Returns of unused products in original packaging within 7 days of delivery.</div></div>
            <div class="faq-item"><div class="faq-q" onclick="this.parentElement.classList.toggle('open')">How long does delivery take?</div><div class="faq-a">Uyo: same/next day. South-South: 1–2 days. Nationwide: 3–5 days. International: on request.</div></div>
            <div class="faq-item"><div class="faq-q" onclick="this.parentElement.classList.toggle('open')">Payment failed but I was charged?</div><div class="faq-a">Failed payments auto-reverse in 3–5 business days. Submit a ticket with your bank reference.</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Cart Drawer -->
  <button class="floating-cart-btn" id="floatingCartBtn" onclick="toggleCart()" aria-label="Open cart">
    🛒 <span class="floating-cart-count" id="cartCount"><?= $cart_num ?></span>
  </button>

  <div class="cart-add-toast" id="cartAddToast">
    <div class="cat-icon">🛒</div>
    <div class="cat-body"><div class="cat-title" id="catTitle">Added to Cart</div><div class="cat-sub" id="catSub"></div></div>
    <button class="cat-view" onclick="toggleCart()">View Cart →</button>
  </div>

  <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>
  <aside class="cart-drawer" id="cartDrawer">
    <div class="cart-head">
      <h3>Your Cart</h3>
      <div class="cart-head-actions">
        <button class="cart-clear-all-btn"
                hx-post="/api/cart/clear" hx-target="#cartItems" hx-swap="innerHTML"
                hx-on::after-request="updateCartBadges()" title="Clear all items">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
          Clear All
        </button>
        <button onclick="toggleCart()" class="cart-close">✕</button>
      </div>
    </div>
    <div class="cart-items" id="cartItems"
         hx-get="/partials/cart-items" hx-trigger="load" hx-swap="innerHTML">
    </div>
    <div class="cart-footer">
      <div class="cart-empty" id="cartEmpty" <?php if ($cart_num > 0): ?>style="display:none"<?php endif ?>>
        <p>Your cart is empty</p>
        <button onclick="toggleCart(); openPopup('shopOverlay','shopPopup')">Browse Products</button>
      </div>
      <div id="cartCheckoutSection" <?php if ($cart_num === 0): ?>style="display:none"<?php endif ?>>
        <div class="cart-total"><span>Total</span><span id="cartTotal"><?= format_price(cart_total()) ?></span></div>
        <a href="#" class="checkout-btn" onclick="toggleCart(); openPopup('checkoutOverlay','checkoutPopup')">Proceed to Checkout</a>
      </div>
    </div>
  </aside>

  <!-- Product Detail Modal -->
  <div class="modal-overlay" id="modalOverlay" onclick="closePopup('modalOverlay','productModal')"></div>
  <div class="product-modal" id="productModal">
    <button class="modal-close" onclick="closePopup('modalOverlay','productModal')">✕</button>
    <div class="modal-body" id="modalBody"></div>
  </div>

  <!-- Checkout Modal -->
  <div class="modal-overlay" id="checkoutOverlay" onclick="closePopup('checkoutOverlay','checkoutPopup')"></div>
  <div class="checkout-modal" id="checkoutPopup">
    <button class="modal-close" onclick="closePopup('checkoutOverlay','checkoutPopup')">✕</button>
    <div class="checkout-inner"
         hx-get="/partials/checkout-form" hx-trigger="intersect once" hx-swap="innerHTML">
      <div style="padding:40px;text-align:center;color:var(--gray);">Loading checkout…</div>
    </div>
  </div>

  <main role="main">
