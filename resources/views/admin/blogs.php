<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Blogs</span></div>
<h1 style="margin-bottom:18px;">Manage Blog Posts</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="card" style="margin-bottom:24px;">
  <h3>Publish New Post</h3>
  <form action="<?= e(url('/admin/blogs')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="form-group">
        <label>Title *</label>
        <input class="form-control" type="text" name="title" required>
      </div>
      <div class="form-group">
        <label>Category *</label>
        <input class="form-control" type="text" name="category" value="Engineering" required>
      </div>
    </div>
    <div class="form-group">
      <label>Excerpt *</label>
      <textarea class="form-control" name="excerpt" rows="2" required></textarea>
    </div>
    <button class="btn btn-primary btn-sm" type="submit">Publish Post</button>
  </form>
</div>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($posts as $p): ?>
        <tr>
          <td><strong><?= e($p['title']) ?></strong><br><small style="color:var(--muted);"><?= e($p['excerpt']) ?></small></td>
          <td><?= e($p['category']) ?></td>
          <td><span class="badge"><?= e($p['status']) ?></span></td>
          <td>
            <form action="<?= e(url('/admin/blogs/' . $p['id'] . '/delete')) ?>" method="post" onsubmit="return confirm('Delete this post?');">
              <?= csrf_field() ?>
              <button class="btn btn-outline btn-sm" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
