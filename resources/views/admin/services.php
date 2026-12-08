<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Services</span></div>
<h1 style="margin-bottom:18px;">Manage Services</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="card" style="margin-bottom:24px;">
  <h3>Add New Service</h3>
  <form action="<?= e(url('/admin/services')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="form-group">
        <label for="svc-title">Service Title *</label>
        <input id="svc-title" class="form-control" type="text" name="title" required>
      </div>
      <div class="form-group">
        <label for="svc-cat">Category</label>
        <input id="svc-cat" class="form-control" type="text" name="category" value="Core">
      </div>
    </div>
    <div class="form-group">
      <label for="svc-summary">Summary *</label>
      <textarea id="svc-summary" class="form-control" name="summary" rows="2" required></textarea>
    </div>
    <div style="display:flex; gap:16px; align-items:center; flex-wrap:wrap;">
      <label for="svc-featured" style="font-weight:600;"><input id="svc-featured" type="checkbox" name="is_featured" value="1"> Show on Home (Featured)</label>
      <button class="btn btn-primary btn-sm" type="submit">Add Service</button>
    </div>
  </form>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Category</th><th>Featured</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
        <tr>
          <td data-label="Service"><div><strong><?= e($s['title']) ?></strong><br><small style="color:var(--muted);"><?= e($s['summary']) ?></small></div></td>
          <td data-label="Category"><?= e($s['category']) ?></td>
          <td data-label="Featured"><?= $s['is_featured'] ? '<span class="badge">Featured</span>' : '—' ?></td>
          <td data-label="Action">
            <form action="<?= e(url('/admin/services/' . $s['id'] . '/delete')) ?>" method="post" onsubmit="return confirm('Delete this service?');">
              <?= csrf_field() ?>
              <button class="btn btn-outline btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
