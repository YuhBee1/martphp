/**
 * Paramount E-mart — Minimal App JavaScript
 * Only handles DOM interactions that HTMX cannot: popups, cart drawer,
 * mobile nav, product modal triggering, toasts, search category filter.
 */
(function () {
  'use strict';

  /* ─── Popup / Modal Management ─────────────────────────────── */

  window.openPopup = function (overlayId, popupId) {
    var ov = document.getElementById(overlayId);
    var pp = document.getElementById(popupId);
    if (ov) ov.classList.add('active');
    if (pp) pp.classList.add('active');
    document.body.classList.add('popup-open');
  };

  window.closePopup = function (overlayId, popupId) {
    var ov = document.getElementById(overlayId);
    var pp = document.getElementById(popupId);
    if (ov) ov.classList.remove('active');
    if (pp) pp.classList.remove('active');
    // Only remove body class if no other popups are active
    if (!document.querySelector('.popup-overlay.active, .modal-overlay.active, .cart-overlay.active')) {
      document.body.classList.remove('popup-open');
    }
  };

  /* ─── Mobile Navigation ────────────────────────────────────── */

  window.toggleMobileNav = function () {
    var drawer = document.getElementById('mobDrawer');
    var overlay = document.getElementById('mobOverlay');
    var hamburger = document.getElementById('hamburger');
    if (!drawer) return;
    var isOpen = drawer.classList.toggle('open');
    if (overlay) overlay.classList.toggle('active', isOpen);
    if (hamburger) hamburger.classList.toggle('active', isOpen);
    document.body.classList.toggle('popup-open', isOpen);
  };

  /* ─── Cart Drawer ──────────────────────────────────────────── */

  window.toggleCart = function () {
    var drawer = document.getElementById('cartDrawer');
    var overlay = document.getElementById('cartOverlay');
    if (!drawer) return;
    var isOpen = drawer.classList.toggle('open');
    if (overlay) overlay.classList.toggle('active', isOpen);
    document.body.classList.toggle('popup-open', isOpen);
  };

  /* ─── Cart Badge Updates ───────────────────────────────────── */

  window.updateCartBadges = function () {
    // Fetch current cart state from server
    fetch('/api/cart', {
      headers: { 'Accept': 'application/json', 'X-HTMX': 'true' }
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        var count = data.count || 0;
        var total = data.total_formatted || '₦0';

        // Update all cart count badges
        var badges = document.querySelectorAll('#cartCount, #mobCartCount, .nav-cart-count');
        badges.forEach(function (el) {
          el.textContent = count;
        });

        // Update cart total display
        var totalEl = document.getElementById('cartTotal');
        if (totalEl) totalEl.textContent = total;

        // Toggle empty/checkout sections
        var emptyEl = document.getElementById('cartEmpty');
        var checkoutEl = document.getElementById('cartCheckoutSection');
        if (emptyEl) emptyEl.style.display = count > 0 ? 'none' : '';
        if (checkoutEl) checkoutEl.style.display = count > 0 ? '' : 'none';

        // Toggle floating cart button visibility
        var floatBtn = document.getElementById('floatingCartBtn');
        if (floatBtn) floatBtn.classList.toggle('has-items', count > 0);
      })
      .catch(function () { /* silent */ });
  };

  /* ─── Cart Toast Notification ──────────────────────────────── */

  var toastTimer = null;
  window.showCartToast = function (productName) {
    var toast = document.getElementById('cartAddToast');
    var sub = document.getElementById('catSub');
    if (!toast) return;
    if (sub) sub.textContent = productName || 'Item';
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toast.classList.remove('show');
    }, 3000);
  };

  /* ─── General Toast ────────────────────────────────────────── */

  var generalToastTimer = null;
  window.showToast = function (msg) {
    var el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.classList.add('show');
    clearTimeout(generalToastTimer);
    generalToastTimer = setTimeout(function () {
      el.classList.remove('show');
    }, 3000);
  };

  /* ─── Product Modal (triggers HTMX load) ───────────────────── */

  window.openProductModal = function (productId) {
    var body = document.getElementById('modalBody');
    if (body) {
      body.innerHTML = '<div style="padding:40px;text-align:center;color:var(--gray);">Loading product…</div>';
      // Use HTMX to load the product detail partial
      htmx.ajax('GET', '/partials/product-modal?id=' + productId, { target: '#modalBody', swap: 'innerHTML' });
    }
    openPopup('modalOverlay', 'productModal');
  };

  /* ─── Share Product ────────────────────────────────────────── */

  window.shareProduct = function (productId, productName) {
    var url = window.location.origin + '/?product=' + productId;
    if (navigator.share) {
      navigator.share({
        title: productName + ' — Paramount E-mart',
        text: 'Check out ' + productName + ' on Paramount E-mart!',
        url: url
      }).catch(function () { /* cancelled */ });
    } else if (navigator.clipboard) {
      navigator.clipboard.writeText(url).then(function () {
        showToast('Link copied to clipboard!');
      });
    } else {
      prompt('Copy this link:', url);
    }
  };

  /* ─── Search Category Filter ───────────────────────────────── */

  window.setSearchCat = function (btn, category) {
    // Update active state
    var container = btn.parentElement;
    if (container) {
      container.querySelectorAll('.search-cat-btn').forEach(function (b) {
        b.classList.remove('active');
      });
    }
    btn.classList.add('active');

    // Update the search input's hx-get to include category filter
    var input = document.getElementById('searchInput');
    if (input) {
      var baseUrl = '/partials/search-results';
      if (category) {
        baseUrl += '?cat=' + encodeURIComponent(category);
      }
      input.setAttribute('hx-get', baseUrl);
      htmx.process(input);
      // Re-trigger search if there's already a query
      if (input.value.trim()) {
        htmx.trigger(input, 'keyup');
      }
    }
  };

})();
