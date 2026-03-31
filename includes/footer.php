  </main>

  <!-- Footer -->
  <footer class="footer" id="footer-main">
    <div class="footer-inner">
      <div class="footer-top">
        <div class="footer-brand">
          <span class="footer-logo">PARAMOUNT</span>
          <span class="footer-tagline">E — Mart</span>
          <p class="footer-text">Your trusted destination for premium home appliances, electronics, and everything that powers modern living in Nigeria.</p>
        </div>
        <div class="footer-col">
          <h4>Quick Links</h4>
          <a href="/">Home</a>
          <a href="/#featured">Featured</a>
          <a href="/#categories">Categories</a>
          <a href="/tracking">Track Order</a>
        </div>
        <div class="footer-col">
          <h4>Customer Service</h4>
          <a href="#" onclick="openPopup('contactOverlay','contactPopup'); return false;">Contact Us</a>
          <a href="#" onclick="openPopup('supportOverlay','supportPopup'); return false;">Support</a>
          <a href="<?= SITE_WHATSAPP ?>" target="_blank">WhatsApp</a>
        </div>
        <div class="footer-col">
          <h4>Contact</h4>
          <p style="font-size:12px;color:var(--gray);line-height:1.8;">
            <?= SITE_PHONE ?><br/>
            <?= SITE_EMAIL ?><br/>
            <?= SITE_LOCATION ?>
          </p>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© <?= date('Y') ?> Paramount E-mart. All rights reserved.</span>
      </div>
    </div>
  </footer>

  <!-- Scroll to top -->
  <button id="pesScrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Scroll to top" class="pes-scroll-top">
    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
  </button>

  <!-- App JavaScript -->
  <script src="/js/app.js?v=6.0" defer></script>

  <!-- HTMX configuration -->
  <script>
    document.body.addEventListener('htmx:afterSwap', function(e) {
      // After any HTMX swap, update cart badges
      if (e.detail.target.id === 'cartItems' || e.detail.target.closest?.('.cart-drawer')) {
        updateCartBadges();
      }
    });
  </script>

  <!-- Service Worker -->
  <script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(function(){});
      });
    }
  </script>

  <!-- Scroll-to-top + nav shadow -->
  <script>
    (function(){
      var btn = document.getElementById('pesScrollTop');
      var nav = document.querySelector('nav, .nav');
      window.addEventListener('scroll', function(){
        if(btn) { btn.classList.toggle('visible', window.scrollY > 400); }
        if(nav) { nav.classList.toggle('scrolled', window.scrollY > 10); }
      }, {passive:true});
    })();
  </script>
</body>
</html>
