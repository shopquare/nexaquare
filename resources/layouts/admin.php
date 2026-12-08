<?php
$isLoginView = str_contains($currentPath ?? '', '/admin/login');
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin - NexaQuare') ?></title>
  <meta name="csrf-token" content="<?= e($csrfToken ?? '') ?>">
  <link rel="icon" href="<?= e(url($settings['site_favicon'] ?? 'assets/images/cropped-nexa_quare_icon.webp')) ?>" type="image/webp">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
  <style>
    .admin-shell { display: grid; grid-template-columns: 240px 1fr; min-height: 100vh; background: var(--bg-light); }
    .admin-sidebar { background: var(--navy); color: #fff; padding: 24px 16px; display: flex; flex-direction: column; gap: 6px; }
    .admin-sidebar a { color: #d7dcf5; padding: 10px 12px; border-radius: 8px; font-weight: 600; font-size: 14px; display: block; }
    .admin-sidebar a:hover, .admin-sidebar a.active { background: rgba(255,255,255,0.14); color: #fff; }
    .admin-main { padding: 28px; min-width: 0; }
    .admin-topbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; padding-bottom: 14px; border-bottom: 1px solid var(--border); }
    .admin-table-wrap { overflow-x: auto; background: #fff; border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-sm); }
    table.admin-table { width: 100%; border-collapse: collapse; font-size: 14px; }
    table.admin-table th, table.admin-table td { padding: 12px 14px; border-bottom: 1px solid var(--bg-soft); text-align: left; }
    table.admin-table th { background: var(--bg-soft); color: var(--navy); font-weight: 700; }
    .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-weight: 600; font-size: 14px; }
    .alert-success { background: #e6f7ef; color: #146c43; border: 1px solid #badbcc; }
    .alert-error { background: #fce8e6; color: #b02a37; border: 1px solid #f5c2c7; }
    .badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background: var(--bg-soft); color: var(--primary-dark); }
    @media (max-width: 900px) { .admin-shell { grid-template-columns: 1fr; } .admin-sidebar { flex-direction: row; flex-wrap: wrap; } }
  </style>
</head>
<body>
  <?php if ($isLoginView): ?>
    <main style="min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; background:var(--bg-soft);">
      <?= $content ?>
    </main>
  <?php else: ?>
    <div class="admin-shell">
      <aside class="admin-sidebar">
        <div style="font-family:'Poppins',sans-serif; font-weight:700; font-size:18px; padding:4px 12px 16px; border-bottom:1px solid rgba(255,255,255,0.14); margin-bottom:8px;">
          NexaQuare Admin
        </div>
        <a href="<?= e(url('/admin')) ?>" class="<?= ($currentPath === '/admin') ? 'active' : '' ?>">Dashboard</a>
        <a href="<?= e(url('/admin/services')) ?>" class="<?= str_starts_with($currentPath, '/admin/services') ? 'active' : '' ?>">Services</a>
        <a href="<?= e(url('/admin/blogs')) ?>" class="<?= str_starts_with($currentPath, '/admin/blogs') ? 'active' : '' ?>">Blogs</a>
        <a href="<?= e(url('/admin/leads')) ?>" class="<?= str_starts_with($currentPath, '/admin/leads') ? 'active' : '' ?>">Leads &amp; Quotes</a>
        <a href="<?= e(url('/admin/settings')) ?>" class="<?= str_starts_with($currentPath, '/admin/settings') ? 'active' : '' ?>">Settings &amp; Modules</a>
        <a href="<?= e(url('/admin/users')) ?>" class="<?= str_starts_with($currentPath, '/admin/users') ? 'active' : '' ?>">Users &amp; Roles</a>
        <a href="<?= e(url('/')) ?>" style="margin-top:auto; border-top:1px solid rgba(255,255,255,0.14); padding-top:14px;">← View Live Site</a>
      </aside>
      <main class="admin-main">
        <div class="admin-topbar">
          <div>
            <strong style="color:var(--navy);"><?= e($authUser['name'] ?? 'Admin') ?></strong>
            <span class="badge"><?= e($authUser['role_name'] ?? 'Admin') ?></span>
          </div>
          <form action="<?= e(url('/admin/logout')) ?>" method="post" style="margin:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline btn-sm">Sign Out</button>
          </form>
        </div>
        <?= $content ?>
      </main>
    </div>
  <?php endif; ?>
</body>
</html>
