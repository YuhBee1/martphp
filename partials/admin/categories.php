<?php
/** Admin Partial: Categories management */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$categories = get_categories();
$products = get_products();
?>

<div class="admin-toolbar">
  <button class="admin-btn admin-btn-primary" onclick="document.getElementById('catFormModal').style.display='flex'">
    <i class="fas fa-plus"></i> Add Category
  </button>
  <span style="color:#888;font-size:12px;"><?= count($categories) ?> categories</span>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Image</th><th>Name</th><th>Description</th><th>Products</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $cat):
        $count = count(array_filter($products, fn($p) => $p['category'] === $cat['name']));
      ?>
      <tr>
        <td><img src="<?= e($cat['image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:4px;" onerror="this.src='images/logo.png'"/></td>
        <td><strong><?= e($cat['name']) ?></strong></td>
        <td style="font-size:12px;color:#888;max-width:300px;"><?= e($cat['description'] ?? '') ?></td>
        <td><?= $count ?></td>
        <td>
          <button class="admin-btn-sm" title="Edit"><i class="fas fa-edit"></i></button>
          <button class="admin-btn-sm admin-btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<!-- Category Form Modal -->
<div class="admin-modal" id="catFormModal" style="display:none;">
  <div class="admin-modal-content" style="max-width:500px;">
    <div class="admin-modal-head">
      <h3>Add Category</h3>
      <button onclick="document.getElementById('catFormModal').style.display='none'" class="admin-modal-close">✕</button>
    </div>
    <div class="admin-modal-body">
      <form hx-post="/api/categories" hx-target="#catFormMsg" hx-swap="innerHTML">
        <div id="catFormMsg"></div>
        <div class="admin-form-group">
          <label>Category Name *</label>
          <input type="text" name="name" required placeholder="e.g. Electronics"/>
        </div>
        <div class="admin-form-group">
          <label>Description</label>
          <textarea name="description" rows="3" placeholder="Brief description…"></textarea>
        </div>
        <div class="admin-form-group">
          <label>Image URL</label>
          <input type="text" name="image" placeholder="images/logo.png" value="images/logo.png"/>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary" style="width:100%;margin-top:16px;">Save Category</button>
      </form>
    </div>
  </div>
</div>
