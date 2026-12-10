<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Blogs</span></div>
<h1 style="margin-bottom:18px;">Manage Blog Posts</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="card" style="margin-bottom:24px;">
  <h3>Publish New Post</h3>
  <form action="<?= e(url('/admin/blogs')) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="grid-2">
      <div class="form-group">
        <label for="blog-title">Title *</label>
        <input id="blog-title" class="form-control" type="text" name="title" required>
      </div>
      <div class="form-group">
        <label for="blog-cat">Category *</label>
        <input id="blog-cat" class="form-control" type="text" name="category" value="Engineering" required>
      </div>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label for="blog-image-file">Featured Image Upload (optional)</label>
        <input id="blog-image-file" class="form-control" type="file" name="featured_image_file" accept="image/jpeg,image/png,image/webp,image/gif">
      </div>
      <div class="form-group">
        <label for="blog-image-url">Or Featured Image Path / URL</label>
        <input id="blog-image-url" class="form-control" type="text" name="featured_image" placeholder="assets/images/eduquare-1024x559.webp">
      </div>
    </div>
    <div class="form-group">
      <label for="blog-excerpt">Excerpt *</label>
      <textarea id="blog-excerpt" class="form-control" name="excerpt" rows="2" required></textarea>
    </div>
    <div class="form-group">
      <label for="blog-content">Article Content (supports <code>## Heading</code> and <code>- bullet</code>)</label>
      <textarea id="blog-content" class="form-control" name="content" rows="5" placeholder="Write the full article content..."></textarea>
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
          <td data-label="Title"><div><strong><?= e($p['title']) ?></strong><br><small style="color:var(--muted);"><?= e($p['excerpt']) ?></small></div></td>
          <td data-label="Category"><?= e($p['category']) ?></td>
          <td data-label="Status"><span class="badge"><?= e($p['status']) ?></span></td>
          <td data-label="Action">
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
