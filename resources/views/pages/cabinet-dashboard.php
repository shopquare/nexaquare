<?php
$bannerTitle = 'Client Dashboard';
$bannerSubtitle = 'Welcome back, ' . ($authUser['name'] ?? 'Client');
require COMPONENTS_PATH . '/page-banner.php';
?>

<section class="section">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
      <h2>Your Quote Requests</h2>
      <div style="display:flex; gap:10px;">
        <a class="btn btn-primary btn-sm" href="#hrq">New Quote Request</a>
        <form action="<?= e(url('/cabinet/logout')) ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button class="btn btn-outline btn-sm" type="submit">Sign Out</button>
        </form>
      </div>
    </div>

    <?php if (empty($quotes)): ?>
      <?php
      $emptyTitle = 'No quote requests yet';
      $emptyMessage = 'Submit a quote request to track its status here.';
      require COMPONENTS_PATH . '/empty-state.php';
      ?>
    <?php else: ?>
      <div class="grid-2">
        <?php foreach ($quotes as $q): ?>
          <article class="card">
            <span class="eyebrow"><?= e(ucfirst($q['status'])) ?></span>
            <h3><?= e($q['service']) ?></h3>
            <p><?= e($q['details'] ?: 'No additional notes.') ?></p>
            <small style="color:var(--muted);">Submitted: <?= e($q['created_at']) ?></small>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
