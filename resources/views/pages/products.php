<?php
$bannerEyebrow = 'Our Digital Products';
$bannerCtaLabel = 'Request a Free Demo';
$bannerCtaUrl = '#hrq';
require COMPONENTS_PATH . '/page-banner.php';
$features = json_decode((string) ($product['features_json'] ?? '{}'), true) ?: [];
?>

<section class="section">
  <div class="container hero-grid">
    <div>
      <h2>Is Administrative Chaos Holding Your School Back?</h2>
      <p>Paper attendance logs, scattered fee receipts, and disconnected communication channels are things of the past.</p>
      <p><strong>Meet <?= e($product['name'] ?? 'EduQuare') ?>.</strong> <?= e($product['description'] ?? '') ?></p>
    </div>
    <div>
      <img src="<?= e(url($product['image'] ?? 'assets/images/eduquare-1024x559.png')) ?>" alt="<?= e($product['name'] ?? 'EduQuare') ?>" loading="lazy" style="border-radius:12px; box-shadow:var(--shadow-md);">
    </div>
  </div>
</section>

<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Key Features</span>
      <h2>A 360° Solution for Every Stakeholder</h2>
    </div>
    <div class="grid-3">
      <?php
      $groups = [
          'administrators' => '🏛️ For Administrators',
          'teachers' => '👩‍🏫 For Teachers',
          'parents' => '👨‍👩‍👧 For Parents & Students',
      ];
      foreach ($groups as $key => $heading):
          $items = $features[$key] ?? [];
      ?>
        <article class="card">
          <h3><?= e($heading) ?></h3>
          <ul class="check-list" style="margin-top:14px;">
            <?php foreach ($items as $row): ?>
              <li><strong><?= e($row[0] ?? '') ?>:</strong> <?= e($row[1] ?? '') ?></li>
            <?php endforeach; ?>
          </ul>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">WHY CHOOSE EDUQUARE?</span>
      <h2>Built for Security, Speed &amp; Reliability</h2>
    </div>
    <div class="grid-3">
      <article class="card"><h4>🔒 Bank-Grade Security</h4><p>Your data is encrypted and stored on secure cloud servers with daily backups.</p></article>
      <article class="card"><h4>🚀 99.9% Uptime</h4><p>Reliable access whenever you need it.</p></article>
      <article class="card"><h4>📱 Mobile-First Design</h4><p>Fully functional Android &amp; iOS apps for staff and parents.</p></article>
      <article class="card"><h4>📊 Analytics Dashboard</h4><p>Data-driven insights to improve school performance and financial health.</p></article>
      <article class="card"><h4>📞 24/7 Support</h4><p>Dedicated account manager and technical support team.</p></article>
    </div>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-header">
      <h2>Right Plan for Your School</h2>
      <p>Choose a plan that fits your institution’s size. All plans include free onboarding and training.</p>
    </div>
    <div class="grid-3">
      <?php
      $planCta = 'Buy Now';
      foreach ($plans as $plan) {
          require COMPONENTS_PATH . '/pricing-card.php';
      }
      ?>
    </div>
  </div>
</section>
