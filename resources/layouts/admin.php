<?php
$isLoginView = str_contains($currentPath ?? '', '/admin/login');
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin - NexaQuare') ?></title>
  <meta name="robots" content="noindex, nofollow">
  <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
  <link rel="icon" href="<?= e(url($settings['site_favicon'] ?? 'assets/images/cropped-nexa_quare_icon.webp')) ?>" type="image/webp">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
  <?php if ($isLoginView): ?>
    <main style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; background:var(--bg-soft);">
      <?= $content ?>
    </main>
  <?php else: ?>
    <div class="admin-shell">
      <aside id="adminSidebar" class="admin-sidebar" aria-label="Admin Navigation">
        <div class="admin-brand">NexaQuare Admin</div>
        <nav class="admin-nav-links">
          <a href="<?= e(url('/admin')) ?>" class="<?= ($currentPath === '/admin') ? 'active' : '' ?>">Dashboard</a>
          <a href="<?= e(url('/admin/products')) ?>" class="<?= str_starts_with($currentPath, '/admin/products') ? 'active' : '' ?>">Products</a>
          <a href="<?= e(url('/admin/services')) ?>" class="<?= str_starts_with($currentPath, '/admin/services') ? 'active' : '' ?>">Services</a>
          <a href="<?= e(url('/admin/blogs')) ?>" class="<?= str_starts_with($currentPath, '/admin/blogs') ? 'active' : '' ?>">Blogs</a>
          <a href="<?= e(url('/admin/leads')) ?>" class="<?= str_starts_with($currentPath, '/admin/leads') ? 'active' : '' ?>">Leads &amp; Quotes</a>
          <a href="<?= e(url('/admin/seo')) ?>" class="<?= str_starts_with($currentPath, '/admin/seo') ? 'active' : '' ?>">SEO &amp; AI SEO</a>
          <a href="<?= e(url('/admin/settings')) ?>" class="<?= str_starts_with($currentPath, '/admin/settings') ? 'active' : '' ?>">Settings &amp; Modules</a>
          <a href="<?= e(url('/admin/users')) ?>" class="<?= str_starts_with($currentPath, '/admin/users') ? 'active' : '' ?>">Users &amp; Roles</a>
          <a href="<?= e(url('/')) ?>" style="margin-top:auto; border-top:1px solid rgba(255,255,255,0.14); padding-top:14px;">← View Live Site</a>
        </nav>
      </aside>
      <main class="admin-main">
        <header class="admin-topbar">
          <div class="admin-topbar-left">
            <button id="adminMenuBtn" class="admin-menu-btn" type="button" aria-label="Toggle Admin Menu" aria-expanded="false">☰</button>
            <strong style="color:var(--navy); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"><?= e($authUser['name'] ?? 'Admin') ?></strong>
            <span class="badge admin-role-badge"><?= e($authUser['role_name'] ?? 'Admin') ?></span>
          </div>
          <form action="<?= e(url('/admin/logout')) ?>" method="post" style="margin:0; flex-shrink:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline btn-sm">Sign Out</button>
          </form>
        </header>
        <?= $content ?>
      </main>
    </div>
    <script>
      document.getElementById('adminMenuBtn')?.addEventListener('click', function () {
        const sb = document.getElementById('adminSidebar');
        const open = sb.classList.toggle('open');
        this.setAttribute('aria-expanded', String(open));
      });
    </script>
  <?php endif; ?>
</body>
</html>
