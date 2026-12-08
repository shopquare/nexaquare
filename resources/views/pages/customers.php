<?php require COMPONENTS_PATH . '/page-banner.php'; ?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Partners &amp; Clients</span>
      <h2>Brands Powered Behind the Scenes</h2>
    </div>
    <div class="logos-grid">
      <?php foreach ($customers as $c): ?>
        <div class="logo-box"><img src="<?= e(url($c['logo'])) ?>" alt="<?= e($c['name']) ?>" loading="lazy"></div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:40px;">
      <a class="btn btn-primary" href="<?= e(url('/contact-us')) ?>">Become a Partner</a>
    </div>
  </div>
</section>
