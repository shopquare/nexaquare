<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Users &amp; Roles</span></div>
<h1 style="margin-bottom:18px;">Users &amp; Roles</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td data-label="Name"><strong><?= e($u['name']) ?></strong></td>
          <td data-label="Email"><?= e($u['email']) ?></td>
          <td data-label="Role"><span class="badge"><?= e($u['role_name']) ?></span></td>
          <td data-label="Status"><?= e(ucfirst($u['status'])) ?></td>
          <td data-label="Last Login"><small><?= e($u['last_login_at'] ?: 'Never') ?></small></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
