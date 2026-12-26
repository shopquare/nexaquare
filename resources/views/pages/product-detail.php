<?php
$bannerParent = ['label' => 'Products', 'url' => url('/products')];
$bannerEyebrow = $product['tagline'] ?? 'Digital Product';
$bannerTitle = $product['name'] ?? 'EduQuare';
$bannerSubtitle = $product['description'] ?? '';
$bannerCtaLabel = 'Request a Free Demo';
$bannerCtaUrl = '#hrq';
require COMPONENTS_PATH . '/page-banner.php';
$features = json_decode((string) ($product['features_json'] ?? '{}'), true) ?: [];
$isSecureGate = ($product['slug'] ?? '') === 'securegate';
?>

<section class="section">
  <div class="container hero-grid">
    <div>
      <?php if ($isSecureGate): ?>
        <h2>Modern Gate Security &amp; Smart Community Operations</h2>
        <p>Manual visitor registers, missed delivery calls, and scattered maintenance spreadsheets leave societies vulnerable and residents frustrated.</p>
      <?php else: ?>
        <h2>Is Administrative Chaos Holding Your School Back?</h2>
        <p>Paper attendance logs, scattered fee receipts, and disconnected communication channels are things of the past.</p>
      <?php endif; ?>
      <p><strong>Meet <?= e($product['name'] ?? 'EduQuare') ?>.</strong> <?= e($product['description'] ?? '') ?></p>
      <div style="display:flex; flex-wrap:wrap; gap:12px; margin-top:20px;">
        <a class="btn btn-primary" href="#hrq">Request a Free Demo</a>
        <?php if (!empty($externalUrl)): ?>
          <a class="btn btn-outline" href="<?= e($externalUrl) ?>" target="_blank" rel="noopener noreferrer"><?= e($externalLabel ?? 'Learn More ↗') ?></a>
        <?php endif; ?>
      </div>
    </div>
    <div>
      <img src="<?= e(url($product['image'] ?? 'assets/images/eduquare-1024x559.webp')) ?>" alt="<?= e($product['name'] ?? 'Product') ?>" loading="lazy" style="border-radius:12px; box-shadow:var(--shadow-md); max-height:360px; margin:0 auto;">
    </div>
  </div>
</section>

<?php if ($features !== []): ?>
<section class="section section-soft">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Key Features</span>
      <h2>A 360° Solution for Every Stakeholder</h2>
    </div>
    <div class="grid-3">
      <?php
      $headingMap = [
          'administrators' => '🏛️ For Administrators',
          'teachers' => '👩‍🏫 For Teachers',
          'parents' => '👨‍👩‍👧 For Parents & Students',
          'society_admins' => '🏛️ For Society Admins',
          'guards' => '🛡️ For Security Guards',
          'residents' => '🏠 For Residents & Families',
      ];
      foreach ($features as $key => $items):
          $heading = $headingMap[$key] ?? ucwords(str_replace('_', ' ', (string) $key));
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
<?php endif; ?>

<section class="section">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">WHY CHOOSE <?= e(strtoupper((string) ($product['name'] ?? 'EDUQUARE'))) ?>?</span>
      <h2>Built for Security, Speed &amp; Reliability</h2>
    </div>
    <div class="grid-3">
      <article class="card"><h4>🔒 Bank-Grade Security</h4><p>Your data is encrypted and stored on secure cloud servers with daily backups.</p></article>
      <article class="card"><h4>🚀 99.9% Uptime</h4><p>Reliable access whenever you need it.</p></article>
      <article class="card"><h4>📱 Mobile-First Design</h4><p><?= $isSecureGate ? 'Native Kotlin Android app with lock-screen gate call alerts and Web Push PWA.' : 'Fully functional Android &amp; iOS experience for staff and parents.' ?></p></article>
      <article class="card"><h4>📊 Analytics &amp; Ledgers</h4><p><?= $isSecureGate ? 'Automated society billing, CSV ledger exports, and multi-gate audit logs.' : 'Data-driven insights to improve school performance and financial health.' ?></p></article>
      <article class="card"><h4>📞 24/7 Support</h4><p>Dedicated account manager and technical support team.</p></article>
    </div>
  </div>
</section>

<?php if (!empty($plans)): ?>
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
<?php endif; ?>
