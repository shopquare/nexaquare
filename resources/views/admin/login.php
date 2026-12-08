<div class="card" style="width:100%; max-width:420px; padding:34px 28px;">
  <h2 style="text-align:center; margin-bottom:6px;">NexaQuare Admin</h2>
  <p style="text-align:center; color:var(--muted); font-size:14px; margin-bottom:22px;">Sign in to manage content, leads, and settings</p>
  <?php require COMPONENTS_PATH . '/alert.php'; ?>
  <form action="<?= e(url('/admin/login')) ?>" method="post">
    <?= csrf_field() ?>
    <div class="form-group">
      <label for="a-email">Email Address</label>
      <input id="a-email" class="form-control" type="email" name="email" placeholder="admin@nexaquare.com" required>
    </div>
    <div class="form-group">
      <label for="a-pass">Password</label>
      <input id="a-pass" class="form-control" type="password" name="password" placeholder="••••••••" required>
    </div>
    <button class="btn btn-primary" type="submit" style="width:100%;">Sign In</button>
  </form>
  <p style="text-align:center; margin:16px 0 0; font-size:13px;"><a href="<?= e(url('/')) ?>">← Back to Website</a></p>
</div>
