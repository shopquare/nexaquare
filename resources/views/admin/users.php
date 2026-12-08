<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Users &amp; Roles</span></div>
<h1 style="margin-bottom:18px;">Users &amp; Roles</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="admin-table-wrap">
  <table class="admin-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Last Login</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><strong><?= e($u['name']) ?></strong></td>
          <td><?= e($u['email']) ?></td>
          <td><span class="badge"><?= e($u['role_name']) ?></span></td>
          <td><?= e(ucfirst($u['status'])) ?></td>
          <td><small><?= e($u['last_login_at'] ?: 'Never') ?></small></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
