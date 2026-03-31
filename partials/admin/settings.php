<?php
/** Admin Partial: Settings */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$settings = get_settings();
$hero = $settings['storeHero'] ?? ['eyebrow' => "Nigeria's Premium Appliance Store", 'title' => 'Power Your Home.<br/><em>Elevate Your Life.</em>'];
$marquee = $settings['marquee'] ?? '';
$seo = $settings['seo'] ?? ['title' => '', 'desc' => ''];
$banner = $settings['banner'] ?? ['text' => '', 'code' => '', 'bg' => '', 'color' => '', 'enabled' => false];
?>

<div class="admin-settings-grid">

  <!-- Hero Section -->
  <div class="admin-settings-card">
    <h3><i class="fas fa-image"></i> Hero Section</h3>
    <form hx-post="/api/settings" hx-target="#heroMsg" hx-swap="innerHTML"
          hx-vals='{"key":"storeHero"}'>
      <div id="heroMsg"></div>
      <div class="admin-form-group">
        <label>Eyebrow Text</label>
        <input type="text" name="eyebrow" value="<?= e($hero['eyebrow'] ?? '') ?>" placeholder="Nigeria's Premium Appliance Store"/>
      </div>
      <div class="admin-form-group">
        <label>Hero Title (HTML allowed)</label>
        <textarea name="title" rows="3"><?= e($hero['title'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="admin-btn admin-btn-primary">Save Hero</button>
    </form>
  </div>

  <!-- Promo Banner -->
  <div class="admin-settings-card">
    <h3><i class="fas fa-bullhorn"></i> Promo Banner</h3>
    <form hx-post="/api/settings" hx-target="#bannerMsg" hx-swap="innerHTML"
          hx-vals='{"key":"banner"}'>
      <div id="bannerMsg"></div>
      <div class="admin-form-group">
        <label><input type="checkbox" name="enabled" value="1" <?= !empty($banner['enabled']) ? 'checked' : '' ?>/> Enable Banner</label>
      </div>
      <div class="admin-form-group">
        <label>Banner Text</label>
        <input type="text" name="text" value="<?= e($banner['text'] ?? '') ?>" placeholder="🎉 Special offer!"/>
      </div>
      <div class="admin-form-group">
        <label>Promo Code (optional)</label>
        <input type="text" name="code" value="<?= e($banner['code'] ?? '') ?>" placeholder="PARAMOUNT10"/>
      </div>
      <div class="admin-form-row">
        <div class="admin-form-group">
          <label>Background Color</label>
          <input type="color" name="bg" value="<?= e($banner['bg'] ?? '#4caf50') ?>"/>
        </div>
        <div class="admin-form-group">
          <label>Text Color</label>
          <input type="color" name="color" value="<?= e($banner['color'] ?? '#ffffff') ?>"/>
        </div>
      </div>
      <button type="submit" class="admin-btn admin-btn-primary">Save Banner</button>
    </form>
  </div>

  <!-- SEO Settings -->
  <div class="admin-settings-card">
    <h3><i class="fas fa-search"></i> SEO Settings</h3>
    <form hx-post="/api/settings" hx-target="#seoMsg" hx-swap="innerHTML"
          hx-vals='{"key":"seo"}'>
      <div id="seoMsg"></div>
      <div class="admin-form-group">
        <label>Page Title</label>
        <input type="text" name="title" value="<?= e($seo['title'] ?? '') ?>" placeholder="Paramount E-mart — Buy Electronics in Uyo"/>
      </div>
      <div class="admin-form-group">
        <label>Meta Description</label>
        <textarea name="desc" rows="3"><?= e($seo['desc'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="admin-btn admin-btn-primary">Save SEO</button>
    </form>
  </div>

  <!-- Marquee -->
  <div class="admin-settings-card">
    <h3><i class="fas fa-scroll"></i> Marquee Text</h3>
    <form hx-post="/api/settings" hx-target="#marqueeMsg" hx-swap="innerHTML">
      <div id="marqueeMsg"></div>
      <div class="admin-form-group">
        <label>Scrolling text (use | to separate items)</label>
        <input type="text" name="marquee" value="<?= e($marquee) ?>" placeholder="Electronics | Home Appliances | Phones"/>
      </div>
      <button type="submit" class="admin-btn admin-btn-primary">Save Marquee</button>
    </form>
  </div>

  <!-- Payment Keys -->
  <div class="admin-settings-card">
    <h3><i class="fas fa-key"></i> Payment Keys</h3>
    <form hx-post="/api/settings" hx-target="#keysMsg" hx-swap="innerHTML">
      <div id="keysMsg"></div>
      <div class="admin-form-group">
        <label>Flutterwave Public Key</label>
        <input type="text" name="flutterwaveKey" value="<?= e($settings['flutterwaveKey'] ?? '') ?>" placeholder="FLWPUBK-..."/>
      </div>
      <div class="admin-form-group">
        <label>OPay Number</label>
        <input type="text" name="opayNumber" value="<?= e($settings['opayNumber'] ?? '') ?>" placeholder="+234..."/>
      </div>
      <div class="admin-form-group">
        <label>Crypto USDT (TRC20)</label>
        <input type="text" name="cryptoUsdtTrc20" value="<?= e($settings['cryptoUsdtTrc20'] ?? '') ?>" placeholder="TRC20 address"/>
      </div>
      <div class="admin-form-group">
        <label>Crypto BTC</label>
        <input type="text" name="cryptoBtc" value="<?= e($settings['cryptoBtc'] ?? '') ?>" placeholder="BTC address"/>
      </div>
      <button type="submit" class="admin-btn admin-btn-primary">Save Keys</button>
    </form>
  </div>

</div>
