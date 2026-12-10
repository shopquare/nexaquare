<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Products</span></div>
<h1 style="margin-bottom:18px;">Manage Digital Products</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<?php
$isEditing = !empty($editing);
$prettyFeatures = '';
if ($isEditing && !empty($editing['features_json'])) {
    $decoded = json_decode((string) $editing['features_json'], true);
    $prettyFeatures = is_array($decoded) ? (string) json_encode($decoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : (string) $editing['features_json'];
}
?>

<div class="card" style="margin-bottom:24px;">
  <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px;">
    <h3 style="margin:0;"><?= $isEditing ? 'Edit Product: ' . e($editing['name']) : 'Add New Product' ?></h3>
    <?php if ($isEditing): ?>
      <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/products')) ?>">Cancel Edit</a>
    <?php endif; ?>
  </div>

  <form action="<?= e(url('/admin/products')) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if ($isEditing): ?>
      <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
    <?php endif; ?>

    <div class="grid-2">
      <div class="form-group">
        <label for="prod-name">Product Name *</label>
        <input id="prod-name" class="form-control" type="text" name="name" value="<?= e($editing['name'] ?? '') ?>" required>
      </div>
      <div class="form-group">
        <label for="prod-slug">URL Slug (e.g. <code>eduquare</code>, <code>securegate</code>)</label>
        <input id="prod-slug" class="form-control" type="text" name="slug" value="<?= e($editing['slug'] ?? '') ?>" placeholder="Auto-generated if blank">
      </div>
    </div>

    <div class="form-group">
      <label for="prod-tagline">Tagline *</label>
      <input id="prod-tagline" class="form-control" type="text" name="tagline" value="<?= e($editing['tagline'] ?? '') ?>" required>
    </div>

    <div class="form-group">
      <label for="prod-desc">Description *</label>
      <textarea id="prod-desc" class="form-control" name="description" rows="3" required><?= e($editing['description'] ?? '') ?></textarea>
    </div>

    <div class="grid-2">
      <div class="form-group">
        <label for="prod-image-file">Product Image Upload (optional)</label>
        <input id="prod-image-file" class="form-control" type="file" name="image_file" accept="image/jpeg,image/png,image/webp,image/gif">
      </div>
      <div class="form-group">
        <label for="prod-image-path">Or Image Path / URL</label>
        <input id="prod-image-path" class="form-control" type="text" name="image" value="<?= e($editing['image'] ?? '') ?>" placeholder="assets/images/securegate.png">
      </div>
    </div>

    <div class="form-group">
      <label for="prod-features">Stakeholder Features JSON (optional)</label>
      <textarea id="prod-features" class="form-control" name="features_json" rows="6" style="font-family:monospace; font-size:13px;" placeholder='{"administrators": [["Feature", "Details"]]}'><?= e($prettyFeatures) ?></textarea>
    </div>

    <div class="form-group">
      <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
        <input type="checkbox" name="is_active" value="1" <?= (!$isEditing || !empty($editing['is_active'])) ? 'checked' : '' ?>>
        <span>Active (visible on /products &amp; sitemap)</span>
      </label>
    </div>

    <button class="btn btn-primary btn-sm" type="submit"><?= $isEditing ? 'Update Product' : 'Create Product' ?></button>
  </form>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Product</th><th>Slug / URL</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php if (empty($products)): ?>
        <tr><td colspan="4">No products found.</td></tr>
      <?php else: foreach ($products as $p): ?>
        <tr>
          <td data-label="Product">
            <div style="display:flex; align-items:center; gap:12px;">
              <?php if (!empty($p['image'])): ?>
                <img src="<?= e(url((string) $p['image'])) ?>" alt="<?= e($p['name']) ?>" style="width:48px; height:48px; object-fit:cover; border-radius:8px; border:1px solid var(--border);">
              <?php endif; ?>
              <div>
                <strong><?= e($p['name']) ?></strong><br>
                <small style="color:var(--muted);"><?= e($p['tagline'] ?? '') ?></small>
              </div>
            </div>
          </td>
          <td data-label="URL"><a href="<?= e(url('/products/' . $p['slug'])) ?>" target="_blank" rel="noopener">/products/<?= e($p['slug']) ?> ↗</a></td>
          <td data-label="Status"><span class="badge"><?= !empty($p['is_active']) ? 'Active' : 'Disabled' ?></span></td>
          <td data-label="Actions">
            <div style="display:flex; gap:6px; flex-wrap:wrap;">
              <a class="btn btn-outline btn-sm" href="<?= e(url('/admin/products?edit=' . (int) $p['id'])) ?>">Edit</a>
              <form action="<?= e(url('/admin/products/' . (int) $p['id'] . '/toggle')) ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button class="btn btn-outline btn-sm" type="submit"><?= !empty($p['is_active']) ? 'Disable' : 'Enable' ?></button>
              </form>
              <form action="<?= e(url('/admin/products/' . (int) $p['id'] . '/delete')) ?>" method="post" style="margin:0;" onsubmit="return confirm('Delete this product?');">
                <?= csrf_field() ?>
                <button class="btn btn-outline btn-sm" type="submit" style="color:#c62828; border-color:#f5c2c7;">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</div>
