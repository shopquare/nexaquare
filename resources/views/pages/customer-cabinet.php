<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container" style="max-width:460px;">
    <div class="card">
      <h2 style="text-align:center; margin-bottom:20px;">Sign in to your account</h2>
      <form id="cabinetLoginForm" action="<?= e(url('/api/auth/login')) ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="cab-email">Your Email Address</label>
          <input id="cab-email" class="form-control" type="email" name="email" placeholder="name@company.com" required>
        </div>
        <div class="form-group">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <label for="cab-pass" style="margin-bottom:6px;">Your Password</label>
            <a href="<?= e(url('/contact-us')) ?>" style="font-size:13px;">Forgot?</a>
          </div>
          <input id="cab-pass" class="form-control" type="password" name="password" placeholder="••••••••" required>
        </div>
        <button class="btn btn-primary" type="submit" style="width:100%;">Continue</button>
        <div class="form-msg" aria-live="polite"></div>
      </form>
    </div>
  </div>
</section>
