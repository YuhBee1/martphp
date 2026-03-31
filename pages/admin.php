<?php
/**
 * Paramount E-mart — Admin Panel (PHP + HTMX)
 */
require_once __DIR__ . '/../includes/functions.php';

$is_logged_in = admin_check();
$active_tab = $_GET['tab'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <meta name="robots" content="noindex, nofollow"/>
  <title>Admin — Paramount E-mart</title>
  <link rel="icon" type="image/png" href="/images/icons/favicon-32.png"/>
  <link rel="stylesheet" href="/css/admin.css?v=6.0"/>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <script src="/js/htmx.min.js"></script>
</head>
<body>

<?php if (!$is_logged_in): ?>
<!-- ══════════════════════════════════════════
     LOGIN SCREEN
═══════════════════════════════════════════ -->
<div class="admin-login-overlay" style="display:flex;">
  <div class="admin-login-box">
    <div class="admin-login-logo">PARAMOUNT</div>
    <p class="admin-login-sub">Admin Control Panel</p>
    <div id="loginMsg"></div>
    <form hx-post="/api/auth" hx-target="#loginMsg" hx-swap="innerHTML">
      <input type="hidden" name="action" value="login"/>
      <div class="admin-login-field">
        <label>Username</label>
        <input type="text" name="username" required placeholder="Admin username" autofocus autocomplete="username"/>
      </div>
      <div class="admin-login-field">
        <label>Password</label>
        <input type="password" name="password" required placeholder="Password" autocomplete="current-password"/>
      </div>
      <button type="submit" class="admin-login-btn">Sign In</button>
    </form>
    <a href="/" class="admin-login-back">← Return to Store</a>
  </div>
</div>
<?php else: ?>
<!-- ══════════════════════════════════════════
     ADMIN DASHBOARD
═══════════════════════════════════════════ -->
<div class="admin-wrapper">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="sidebar-logo">
      <span class="sidebar-logo-text">PARAMOUNT</span>
      <span class="sidebar-logo-sub">Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
      <a href="/admin?tab=dashboard" class="sidebar-link <?= $active_tab === 'dashboard' ? 'active' : '' ?>"
         hx-get="/partials/admin/dashboard" hx-target="#adminContent" hx-push-url="/admin?tab=dashboard">
        <i class="fas fa-chart-line"></i> Dashboard
      </a>
      <a href="/admin?tab=products" class="sidebar-link <?= $active_tab === 'products' ? 'active' : '' ?>"
         hx-get="/partials/admin/products" hx-target="#adminContent" hx-push-url="/admin?tab=products">
        <i class="fas fa-box-open"></i> Products
      </a>
      <a href="/admin?tab=orders" class="sidebar-link <?= $active_tab === 'orders' ? 'active' : '' ?>"
         hx-get="/partials/admin/orders" hx-target="#adminContent" hx-push-url="/admin?tab=orders">
        <i class="fas fa-shopping-bag"></i> Orders
      </a>
      <a href="/admin?tab=categories" class="sidebar-link <?= $active_tab === 'categories' ? 'active' : '' ?>"
         hx-get="/partials/admin/categories" hx-target="#adminContent" hx-push-url="/admin?tab=categories">
        <i class="fas fa-tags"></i> Categories
      </a>
      <a href="/admin?tab=shipments" class="sidebar-link <?= $active_tab === 'shipments' ? 'active' : '' ?>"
         hx-get="/partials/admin/shipments" hx-target="#adminContent" hx-push-url="/admin?tab=shipments">
        <i class="fas fa-truck"></i> Shipments
      </a>
      <a href="/admin?tab=messages" class="sidebar-link <?= $active_tab === 'messages' ? 'active' : '' ?>"
         hx-get="/partials/admin/messages" hx-target="#adminContent" hx-push-url="/admin?tab=messages">
        <i class="fas fa-envelope"></i> Messages
      </a>
      <a href="/admin?tab=settings" class="sidebar-link <?= $active_tab === 'settings' ? 'active' : '' ?>"
         hx-get="/partials/admin/settings" hx-target="#adminContent" hx-push-url="/admin?tab=settings">
        <i class="fas fa-cog"></i> Settings
      </a>
    </nav>
    <div class="sidebar-footer">
      <a href="/" class="sidebar-link"><i class="fas fa-store"></i> View Store</a>
      <form hx-post="/api/auth" hx-target="body" style="margin:0;">
        <input type="hidden" name="action" value="logout"/>
        <button type="submit" class="sidebar-link" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;color:inherit;font:inherit;padding:inherit;">
          <i class="fas fa-sign-out-alt"></i> Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content Area -->
  <main class="admin-main">
    <div class="admin-topbar">
      <button class="admin-menu-toggle" onclick="document.querySelector('.admin-sidebar').classList.toggle('open')">
        <i class="fas fa-bars"></i>
      </button>
      <h1 class="admin-page-title" id="adminPageTitle"><?= ucfirst(e($active_tab)) ?></h1>
    </div>
    <div class="admin-content" id="adminContent"
         hx-get="/partials/admin/<?= e($active_tab) ?>"
         hx-trigger="load"
         hx-swap="innerHTML">
      <div style="padding:60px;text-align:center;color:#888;">Loading…</div>
    </div>
  </main>
</div>

<script>
// Update active sidebar link on HTMX navigation
document.body.addEventListener('htmx:afterSwap', function(e) {
  if (e.detail.target.id === 'adminContent') {
    document.querySelectorAll('.sidebar-link').forEach(function(el) {
      el.classList.remove('active');
    });
    var url = new URL(window.location);
    var tab = url.searchParams.get('tab') || 'dashboard';
    document.querySelectorAll('.sidebar-link[hx-push-url*="tab=' + tab + '"]').forEach(function(el) {
      el.classList.add('active');
    });
    var title = document.getElementById('adminPageTitle');
    if (title) title.textContent = tab.charAt(0).toUpperCase() + tab.slice(1);
  }
});
</script>

<?php endif; ?>

<!-- Toast notification -->
<div id="toast" class="toast" role="status"></div>

<script>
function showToast(msg) {
  var t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(function(){ t.classList.remove('show'); }, 2800);
}
</script>
</body>
</html>
