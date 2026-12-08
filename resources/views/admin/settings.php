<div class="admin-breadcrumbs"><a href="<?= e(url('/admin')) ?>">Dashboard</a> <span>/</span> <span>Settings &amp; Modules</span></div>
<h1 style="margin-bottom:18px;">System Settings &amp; Modules</h1>
<?php require COMPONENTS_PATH . '/alert.php'; ?>

<div class="grid-2" style="align-items:start;">
  <div class="card">
    <h3>Application Settings</h3>
    <form action="<?= e(url('/admin/settings')) ?>" method="post">
      <?= csrf_field() ?>
      <?php foreach ($settingRows as $row): ?>
        <div class="form-group">
          <label><?= e(ucwords(str_replace('_', ' ', $row['setting_key']))) ?></label>
          <?php if ($row['setting_type'] === 'textarea'): ?>
            <textarea class="form-control" name="settings[<?= e($row['setting_key']) ?>]" rows="3"><?= e($row['setting_value']) ?></textarea>
          <?php else: ?>
            <input class="form-control" type="text" name="settings[<?= e($row['setting_key']) ?>]" value="<?= e($row['setting_value']) ?>">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
      <button class="btn btn-primary" type="submit">Save Settings</button>
    </form>
  </div>

  <div class="card">
    <h3>Module Activation</h3>
    <div class="admin-table-wrap" style="box-shadow:none;">
      <table class="admin-table">
        <thead><tr><th>Module</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($modules as $m): ?>
            <tr>
              <td><strong><?= e($m['name']) ?></strong><br><small style="color:var(--muted);"><?= e($m['description']) ?></small></td>
              <td><span class="badge"><?= $m['is_active'] ? 'Active' : 'Disabled' ?></span></td>
              <td>
                <form action="<?= e(url('/admin/modules/' . $m['id'] . '/toggle')) ?>" method="post">
                  <?= csrf_field() ?>
                  <button class="btn btn-outline btn-sm" type="submit"><?= $m['is_active'] ? 'Disable' : 'Enable' ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
