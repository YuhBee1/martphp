<?php
/** Admin Partial: Products management */
require_once __DIR__ . '/../../includes/functions.php';
admin_require();

$products = get_products();
$categories = get_categories();
?>

<div class="admin-toolbar">
  <button class="admin-btn admin-btn-primary" onclick="document.getElementById('productFormModal').style.display='flex'">
    <i class="fas fa-plus"></i> Add Product
  </button>
  <span style="color:#888;font-size:12px;"><?= count($products) ?> products</span>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead>
      <tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Featured</th><th>Actions</th></tr>
    </thead>
    <tbody id="productsTableBody">
      <?php foreach ($products as $p): ?>
      <tr id="product-row-<?= (int)$p['id'] ?>">
        <td><img src="<?= e($p['image']) ?>" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:4px;" onerror="this.src='images/logo.png'"/></td>
        <td><strong><?= e($p['name']) ?></strong></td>
        <td><?= e($p['category']) ?></td>
        <td><?= format_price($p['price']) ?></td>
        <td><span class="status-badge status-<?= stock_class($p['stock']) ?>"><?= stock_label($p['stock']) ?></span> (<?= (int)$p['stock_qty'] ?>)</td>
        <td><?= $p['featured'] ? '⭐' : '—' ?></td>
        <td>
          <button class="admin-btn-sm" onclick="editProduct(<?= (int)$p['id'] ?>)" title="Edit"><i class="fas fa-edit"></i></button>
          <button class="admin-btn-sm admin-btn-danger" onclick="deleteProduct(<?= (int)$p['id'] ?>, '<?= e(addslashes($p['name'])) ?>')" title="Delete"><i class="fas fa-trash"></i></button>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>

<!-- Product Form Modal -->
<div class="admin-modal" id="productFormModal" style="display:none;">
  <div class="admin-modal-content">
    <div class="admin-modal-head">
      <h3 id="productFormTitle">Add Product</h3>
      <button onclick="document.getElementById('productFormModal').style.display='none'" class="admin-modal-close">✕</button>
    </div>
    <div class="admin-modal-body">
      <form id="productForm" hx-post="/api/products" hx-target="#productFormMsg" hx-swap="innerHTML" hx-encoding="multipart/form-data">
        <input type="hidden" name="id" id="pf_id" value=""/>
        <div id="productFormMsg"></div>
        <div class="admin-form-row">
          <div class="admin-form-group">
            <label>Product Name *</label>
            <input type="text" name="name" id="pf_name" required placeholder="e.g. 55 inch Smart TV"/>
          </div>
          <div class="admin-form-group">
            <label>Category *</label>
            <select name="category" id="pf_category" required>
              <option value="">Select category</option>
              <?php foreach ($categories as $cat): ?>
              <option value="<?= e($cat['name']) ?>"><?= e($cat['name']) ?></option>
              <?php endforeach ?>
            </select>
          </div>
        </div>
        <div class="admin-form-row">
          <div class="admin-form-group">
            <label>Price (₦) *</label>
            <input type="number" name="price" id="pf_price" required min="0" step="0.01" placeholder="420000"/>
          </div>
          <div class="admin-form-group">
            <label>Badge</label>
            <select name="badge" id="pf_badge">
              <option value="">None</option>
              <option value="NEW">NEW</option>
              <option value="HOT">HOT</option>
              <option value="BESTSELLER">BESTSELLER</option>
              <option value="PREMIUM">PREMIUM</option>
              <option value="SALE">SALE</option>
            </select>
          </div>
        </div>
        <div class="admin-form-row">
          <div class="admin-form-group">
            <label>Stock Status</label>
            <select name="stock" id="pf_stock">
              <option value="in-stock">In Stock</option>
              <option value="limited">Limited Stock</option>
              <option value="out-of-stock">Out of Stock</option>
            </select>
          </div>
          <div class="admin-form-group">
            <label>Stock Quantity</label>
            <input type="number" name="stock_qty" id="pf_stockqty" min="0" value="0"/>
          </div>
        </div>
        <div class="admin-form-group">
          <label><input type="checkbox" name="featured" id="pf_featured" value="1"/> Featured Product</label>
        </div>
        <div class="admin-form-group">
          <label>Description</label>
          <textarea name="description" id="pf_description" rows="4" placeholder="Product description…"></textarea>
        </div>
        <div class="admin-form-group">
          <label>Product Image</label>
          <input type="file" name="image" accept="image/*"/>
          <input type="hidden" name="image_url" id="pf_image"/>
        </div>
        <div class="admin-form-group">
          <label>Video URL (optional)</label>
          <input type="text" name="video" id="pf_video" placeholder="https://..."/>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary" style="width:100%;margin-top:16px;">Save Product</button>
      </form>
    </div>
  </div>
</div>

<script>
function editProduct(id) {
  fetch('/api/products?id=' + id).then(r => r.json()).then(data => {
    if (!data.ok || !data.products.length) return;
    var p = data.products[0];
    document.getElementById('pf_id').value = p.id;
    document.getElementById('pf_name').value = p.name;
    document.getElementById('pf_category').value = p.category;
    document.getElementById('pf_price').value = p.price;
    document.getElementById('pf_badge').value = p.badge || '';
    document.getElementById('pf_stock').value = p.stock || 'in-stock';
    document.getElementById('pf_stockqty').value = p.stock_qty || 0;
    document.getElementById('pf_featured').checked = p.featured;
    document.getElementById('pf_description').value = p.description || '';
    document.getElementById('pf_image').value = p.image || '';
    document.getElementById('pf_video').value = p.video || '';
    document.getElementById('productFormTitle').textContent = 'Edit Product';
    document.getElementById('productFormModal').style.display = 'flex';
  });
}

function deleteProduct(id, name) {
  if (!confirm('Delete "' + name + '"? This cannot be undone.')) return;
  fetch('/api/products?id=' + id, { method: 'DELETE' })
    .then(r => r.json())
    .then(data => {
      if (data.ok) {
        var row = document.getElementById('product-row-' + id);
        if (row) row.remove();
        showToast('Product deleted');
      }
    });
}
</script>
